<x-app-layout>

<div class="max-w-3xl mx-auto py-8">
    <h2 class="text-2xl font-semibold mb-6">Edit Event</h2>

    <form action="{{ route('admin.events.update', $event->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <input type="text" name="title" value="{{ $event->title }}" class="border rounded px-3 py-2 w-full mb-2">
        <input type="date" name="date" value="{{ $event->date->format('Y-m-d') }}" class="border rounded px-3 py-2 w-full mb-2">
        <input type="text" name="location" value="{{ $event->location }}" class="border rounded px-3 py-2 w-full mb-2">
        <textarea name="description" class="border rounded px-3 py-2 w-full h-32 mb-2">{{ $event->description }}</textarea>

        <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Update</button>
    </form>
</div>

</x-app-layout>
