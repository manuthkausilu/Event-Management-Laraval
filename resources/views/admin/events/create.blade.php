<x-app-layout>

<div class="max-w-3xl mx-auto py-8">
    <h2 class="text-2xl font-semibold mb-6">Create Event</h2>

    <form action="{{ route('admin.events.store') }}" method="POST" class="space-y-4">
        @csrf
        <input type="text" name="title" placeholder="Title" class="border rounded px-3 py-2 w-full mb-2" required>
        <input type="date" name="date" class="border rounded px-3 py-2 w-full mb-2" required>
        <input type="text" name="location" placeholder="Location" class="border rounded px-3 py-2 w-full mb-2" required>
        <textarea name="description" placeholder="Description" class="border rounded px-3 py-2 w-full h-32 mb-2" required></textarea>
        <button class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">Save</button>
    </form>
</div>

</x-app-layout>
