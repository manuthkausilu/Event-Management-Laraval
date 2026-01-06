<?php

namespace App\Http\Controllers\Ticket;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Ticket;
use App\Models\Event;
use Illuminate\Support\Facades\Config;

class TicketController extends Controller
{
    public function index()
    {
        $tickets = Ticket::with(['event', 'user'])->latest()->paginate(10);
        return view('tickets.index', compact('tickets'));
    }

    public function create($eventId)
    {
        $event = Event::findOrFail($eventId);
        return view('tickets.create', compact('event'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'event_id' => 'required|exists:events,id',
            'ticket_type' => 'required|string|config("ticket.types")',
            'price' => 'required|numeric|min:0',
        ]);

        $event = Event::findOrFail($request->event_id);

        // Check capacity and decrement 
        if ($request->ticket_type === 'vip') {
            if ($event->vip_capacity <= 0) {
                return back()->with('error', 'VIP tickets are sold out!');
            }
            $event->decrement('vip_capacity');
        } elseif ($request->ticket_type === 'normal') {
            if ($event->normal_capacity <= 0) {
                return back()->with('error', 'Normal tickets are sold out!');
            }
            $event->decrement('normal_capacity');
        }

        Ticket::create([
            'user_id' => auth()->id(),
            'event_id' => $request->event_id,
            'ticket_type' => $request->ticket_type,
            'price' => $request->price,
        ]);

        return redirect()->route('tickets.index')->with('success', 'Ticket purchased successfully!');
    }

    public function show(Ticket $ticket)
    {
        $ticket->load(['event', 'user']);
        return view('tickets.show', compact('ticket'));
    }

    public function destroy(Ticket $ticket)
    {
        $event = Event::find($ticket->event_id);
        
        // Increment capacity back when ticket is cancelled
        if ($event) {
            if ($ticket->ticket_type === 'vip') {
                $event->increment('vip_capacity');
            } elseif ($ticket->ticket_type === 'normal') {
                $event->increment('normal_capacity');
            }
        }

        $ticket->delete();
        return redirect()->route('tickets.index')->with('success', 'Ticket cancelled successfully!');
    }
}
