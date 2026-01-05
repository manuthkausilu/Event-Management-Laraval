<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("Welcome to your dashboard!") }}
                </div>
            </div>
        </div>
        @foreach ($events as $event)
            <div class="bg-white shadow rounded p-4 mb-4 max-w-4xl mx-auto mt-6">
                <div class="flex items-start justify-between">
                    <div>
                        <h5 class="text-lg font-semibold">{{ $event->title }}</h5>
                        <p class="mt-2">{{ $event->description }}</p>
                        <p class="text-sm text-gray-600">{{ $event->date->format('M d, Y') }} | {{ $event->location }}</p>
                    </div>

                    <div class="ml-4">
                        <a href="{{ route('show', $event->id) }}" class="inline-block bg-indigo-600 hover:bg-indigo-700 text-white px-3 py-1 rounded text-sm">
                            View
                        </a>
                    </div>
                </div>
            </div>
        @endforeach

        {{-- pagination --}}
        <div class="max-w-4xl mx-auto mt-4">
            {{ $events->links() }}
        </div>
    </div>
</x-app-layout>
