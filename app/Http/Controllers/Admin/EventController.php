<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    // display all events
    public function index()
    {
        $events = Event::latest()->paginate(10);
        return view('admin.events.index', compact('events'));
    }

     public function show($eventId) {

        $event = Event::findOrFail($eventId);

        return view('events.show', compact('event'));
    }


    // form to create
    public function create()
    {
        return view('admin.events.create');
    }

    // store event
    public function store(Request $request)
    {
        $data = $request->validate([
            'title'    => 'required|string|max:255',
            'date'     => 'required|date',
            'location' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Event::create($data);

        return redirect()->route('admin.events.index')
                         ->with('success', 'Event Created Successfully');
    }

    // edit form
    public function edit(Event $event)
    {
        return view('admin.events.edit', compact('event'));
    }

    // update
    public function update(Request $request, Event $event)
    {
        $data = $request->validate([
            'title'    => 'required|string|max:255',
            'date'     => 'required|date',
            'location' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $event->update($data);

        return redirect()->route('admin.events.index')
                         ->with('success', 'Event Updated Successfully');
    }

    // delete
    public function destroy(Event $event)
    {
        $event->delete();

        return back()->with('success', 'Event Deleted Successfully');
    }
}

