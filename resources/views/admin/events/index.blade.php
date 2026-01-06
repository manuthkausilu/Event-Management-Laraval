<x-app-layout>

<div class="max-w-4xl mx-auto py-8">
    <a href="{{ route('admin.events.create') }}" class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded mb-6">Create New Event</a>

    @foreach ($events as $event)
        <div class="bg-white shadow rounded p-4 mb-4">
            <div class="flex items-start justify-between">
                <div>
                    <h5 class="text-lg font-semibold">{{ $event->title }}</h5>
                    <p class="mt-2">{{ $event->description }}</p>
                    <p class="text-sm text-gray-600">{{ $event->date->format('M d, Y') }} | {{ $event->location }}</p>
                </div>

                <div class="flex items-center gap-2">

                    <a href="{{ route('show', $event->id) }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-3 py-1 rounded text-sm">View</a>
                    <a href="{{ route('admin.events.edit', $event->id) }}" class="bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-1 rounded text-sm">Edit</a>

                    <form action="{{ route('admin.events.destroy', $event->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this event?')">
                        @csrf
                        @method('DELETE')
                        <button class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-sm">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    @endforeach

    {{ $events->links() }}
</div>

</x-app-layout>
