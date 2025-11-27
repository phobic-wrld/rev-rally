<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Bike Details') }}
            </h2>
            <div>
                <a href="{{ route('admin.bikes.edit', $bike) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded mr-2">
                    Edit
                </a>
                <a href="{{ route('admin.bikes.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    Back to Bikes
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            @if($bike->image_path)
                                <img src="{{ asset('storage/' . $bike->image_path) }}" alt="{{ $bike->name }}" class="w-full h-64 object-cover rounded-lg">
                            @else
                                <div class="w-full h-64 bg-gray-200 rounded-lg flex items-center justify-center">
                                    <span class="text-gray-500 text-lg">No Image</span>
                                </div>
                            @endif
                        </div>

                        <div>
                            <h3 class="text-2xl font-bold mb-4">{{ $bike->name }}</h3>

                            <div class="space-y-2">
                                <p><strong>Brand:</strong> {{ $bike->brand ?? 'N/A' }}</p>
                                <p><strong>Type:</strong> {{ $bike->type ?? 'N/A' }}</p>
                                <p><strong>Year:</strong> {{ $bike->year ?? 'N/A' }}</p>
                                <p><strong>Price:</strong> {{ $bike->price ? '$' . number_format($bike->price, 2) : 'N/A' }}</p>
                                <p><strong>Description:</strong></p>
                                <p class="mt-2">{{ $bike->description ?? 'No description available.' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
