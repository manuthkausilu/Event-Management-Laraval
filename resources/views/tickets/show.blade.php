<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Ticket Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="border-b border-gray-200 dark:border-gray-700 pb-4 mb-4">
                        <h3 class="text-2xl font-bold mb-2">Ticket #{{ $ticket->id }}</h3>
                        <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full 
                            {{ $ticket->ticket_type === 'vip' ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800' }}">
                            {{ strtoupper($ticket->ticket_type) }}
                        </span>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <h4 class="text-lg font-semibold mb-2">Event Information</h4>
                            <div class="bg-gray-50 dark:bg-gray-900 p-4 rounded-lg">
                                <p class="mb-2"><strong>Event:</strong> {{ $ticket->event->title }}</p>
                                <p class="mb-2"><strong>Date:</strong> {{ $ticket->event->date }}</p>
                                <p class="mb-2"><strong>Location:</strong> {{ $ticket->event->location }}</p>
                                @if($ticket->event->description)
                                    <p class="mb-2"><strong>Description:</strong> {{ $ticket->event->description }}</p>
                                @endif
                            </div>
                        </div>

                        <div>
                            <h4 class="text-lg font-semibold mb-2">Ticket Information</h4>
                            <div class="bg-gray-50 dark:bg-gray-900 p-4 rounded-lg">
                                <p class="mb-2"><strong>Ticket Holder:</strong> {{ $ticket->user->name }}</p>
                                <p class="mb-2"><strong>Email:</strong> {{ $ticket->user->email }}</p>
                                <p class="mb-2"><strong>Ticket Type:</strong> {{ strtoupper($ticket->ticket_type) }}</p>
                                <p class="mb-2"><strong>Price:</strong> Rs. {{ number_format($ticket->price, 2) }}</p>
                                <p class="mb-2"><strong>Purchase Date:</strong> {{ $ticket->created_at->format('F d, Y H:i A') }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 flex gap-4">
                        <a href="{{ route('tickets.index') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                            Back to Tickets
                        </a>
                        <form action="{{ route('tickets.destroy', $ticket) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700" onclick="return confirm('Are you sure you want to cancel this ticket?')">
                                Cancel Ticket
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>