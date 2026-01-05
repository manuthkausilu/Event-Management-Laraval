<x-app-layout>
	<div class="max-w-3xl mx-auto py-12">
		<div class="bg-white shadow rounded p-6">
			<h1 class="text-2xl font-bold mb-4">{{ $event->title }}</h1>
			<p class="text-gray-700 mb-4">{{ $event->description }}</p>
			<p class="text-sm text-gray-600 mb-2">Date: {{ $event->date->format('M d, Y') }}</p>
			<p class="text-sm text-gray-600 mb-4">Location: {{ $event->location }}</p>

			<div class="flex gap-2">
				<a href="{{ url()->previous() }}" class="bg-gray-200 hover:bg-gray-300 px-4 py-2 rounded">Back</a>
				{{-- optionally add more actions here --}}
			</div>
		</div>
	</div>
</x-app-layout>
