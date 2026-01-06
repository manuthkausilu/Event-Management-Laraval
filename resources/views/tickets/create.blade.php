<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Purchase Ticket') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            @if(session('error'))
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-2xl font-bold mb-4">{{ $event->title }}</h3>
                    <div class="mb-6 text-gray-600 dark:text-gray-400">
                        <p><strong>Date:</strong> {{ $event->date }}</p>
                        <p><strong>Location:</strong> {{ $event->location }}</p>
                        <p><strong>VIP Capacity:</strong> {{ $event->vip_capacity }} available</p>
                        <p><strong>Normal Capacity:</strong> {{ $event->normal_capacity }} available</p>
                    </div>

                    <form action="{{ route('tickets.store') }}" method="POST" class="space-y-6">
                        @csrf
                        <input type="hidden" name="event_id" value="{{ $event->id }}">

                        <div>
                            <label for="ticket_type" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Ticket Type</label>
                            <select name="ticket_type" id="ticket_type" required
                                class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">Select ticket type</option>
                                <option value="vip" {{ $event->vip_capacity <= 0 ? 'disabled' : '' }}>
                                    VIP - Rs. 2000 {{ $event->vip_capacity <= 0 ? '(Sold Out)' : '' }}
                                </option>
                                <option value="normal" {{ $event->normal_capacity <= 0 ? 'disabled' : '' }}>
                                    Normal - Rs. 1000 {{ $event->normal_capacity <= 0 ? '(Sold Out)' : '' }}
                                </option>
                            </select>
                            @error('ticket_type')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="price" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Price (Rs.)</label>
                            <input type="number" name="price" id="price" step="0.01" required readonly
                                class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            @error('price')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center gap-4">
                            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                Purchase Ticket
                            </button>
                            <a href="{{ route('dashboard') }}" class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('ticket_type').addEventListener('change', function() {
            const priceInput = document.getElementById('price');
            if (this.value === 'vip') {
                priceInput.value = 2000;
            } else if (this.value === 'normal') {
                priceInput.value = 1000;
            } else {
                priceInput.value = '';
            }
        });
    </script>
</x-app-layout>