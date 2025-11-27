<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Manage Bikes') }}
            </h2>
            <a href="{{ route('admin.bikes.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Add New Bike
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white border border-gray-300">
                            <thead>
                                <tr class="bg-gray-50">
                                    <th class="px-4 py-2 border-b text-left">Image</th>
                                    <th class="px-4 py-2 border-b text-left">Name</th>
                                    <th class="px-4 py-2 border-b text-left">Brand</th>
                                    <th class="px-4 py-2 border-b text-left">Type</th>
                                    <th class="px-4 py-2 border-b text-left">Year</th>
                                    <th class="px-4 py-2 border-b text-left">Price</th>
                                    <th class="px-4 py-2 border-b text-left">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($bikes as $bike)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-2 border-b">
                                            @if($bike->image_path)
                                                <img src="{{ asset('storage/' . $bike->image_path) }}" alt="{{ $bike->name }}" class="w-16 h-16 object-cover rounded">
                                            @else
                                                <div class="w-16 h-16 bg-gray-200 rounded flex items-center justify-center">
                                                    <span class="text-gray-500 text-xs">No Image</span>
                                                </div>
                                            @endif
                                        </td>
                                        <td class="px-4 py-2 border-b">{{ $bike->name }}</td>
                                        <td class="px-4 py-2 border-b">{{ $bike->brand ?? 'N/A' }}</td>
                                        <td class="px-4 py-2 border-b">{{ $bike->type ?? 'N/A' }}</td>
                                        <td class="px-4 py-2 border-b">{{ $bike->year ?? 'N/A' }}</td>
                                        <td class="px-4 py-2 border-b">{{ $bike->price ? '$' . number_format($bike->price, 2) : 'N/A' }}</td>
                                        <td class="px-4 py-2 border-b">
                                            <a href="{{ route('admin.bikes.show', $bike) }}" class="text-blue-600 hover:text-blue-900 mr-2">View</a>
                                            <a href="{{ route('admin.bikes.edit', $bike) }}" class="text-green-600 hover:text-green-900 mr-2">Edit</a>
                                            <form method="POST" action="{{ route('admin.bikes.destroy', $bike) }}" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Are you sure you want to delete this bike?')">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-4 py-2 border-b text-center text-gray-500">No bikes found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $bikes->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
