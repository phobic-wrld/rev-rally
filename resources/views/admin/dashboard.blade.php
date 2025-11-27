<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="text-2xl font-extrabold text-gray-100 tracking-tight flex items-center gap-2">
                <span class="text-pink-500 text-3xl">🏍️</span> Admin Dashboard
            </h2>
            <a href="{{ route('admin.bikes.create') }}"
               class="bg-pink-600 hover:bg-pink-700 text-white font-medium px-5 py-2.5 rounded-lg shadow-md hover:shadow-lg transition">
                + Add Bike
            </a>
        </div>
    </x-slot>

    <div class="py-10 min-h-screen bg-[url('/images/bike-bg.jpg')] bg-cover bg-center bg-fixed bg-no-repeat bg-black/80 bg-blend-darken">

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- 🌟 Overview Cards --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
                <div class="bg-gradient-to-br from-pink-600 to-rose-700 text-white p-6 rounded-xl shadow-lg hover:shadow-pink-900/30 transform hover:scale-[1.02] transition">
                    <h4 class="text-sm uppercase font-semibold text-pink-100/90">Total Bikes</h4>
                    <p class="text-4xl font-extrabold mt-2">{{ $bikesCount }}</p>
                </div>

                <div class="bg-gradient-to-br from-emerald-500 to-green-700 text-white p-6 rounded-xl shadow-lg hover:shadow-emerald-900/30 transform hover:scale-[1.02] transition">
                    <h4 class="text-sm uppercase font-semibold text-emerald-100/90">Total Users</h4>
                    <p class="text-4xl font-extrabold mt-2">{{ $usersCount }}</p>
                </div>

                <div class="bg-gradient-to-br from-blue-500 to-indigo-700 text-white p-6 rounded-xl shadow-lg hover:shadow-indigo-900/30 transform hover:scale-[1.02] transition">
                    <h4 class="text-sm uppercase font-semibold text-indigo-100/90">Recent Bikes</h4>
                    <p class="text-4xl font-extrabold mt-2">{{ $recentBikes->count() }}</p>
                </div>
            </div>

            {{-- 🏁 Recent Bikes Table --}}
            <div class="bg-gray-800 rounded-xl shadow-xl p-6 border border-gray-700/50">
                <div class="flex justify-between items-center mb-4">
                    <h4 class="text-xl font-bold text-gray-100">Recent Bikes</h4>
                    <a href="{{ route('admin.bikes.index') }}" 
                       class="text-sm text-pink-400 hover:text-pink-300 transition font-medium">
                        View All →
                    </a>
                </div>
                <div class="overflow-x-auto rounded-lg">
                    <table class="min-w-full text-sm text-left text-gray-300">
                        <thead class="bg-gray-700/60 text-gray-200 uppercase tracking-wide text-xs">
                            <tr>
                                <th class="px-5 py-3">Name</th>
                                <th class="px-5 py-3">Brand</th>
                                <th class="px-5 py-3">Type</th>
                                <th class="px-5 py-3">Year</th>
                                <th class="px-5 py-3">Price</th>
                                <th class="px-5 py-3 text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-700/60">
                            @forelse($recentBikes as $bike)
                                <tr class="hover:bg-gray-700/50 transition">
                                    <td class="px-5 py-3 font-semibold text-gray-100">{{ $bike->name }}</td>
                                    <td class="px-5 py-3">{{ $bike->brand ?? '—' }}</td>
                                    <td class="px-5 py-3">{{ $bike->type ?? '—' }}</td>
                                    <td class="px-5 py-3">{{ $bike->year ?? '—' }}</td>
                                    <td class="px-5 py-3 font-semibold text-pink-400">
                                        {{ $bike->price ? '$' . number_format($bike->price, 2) : '—' }}
                                    </td>
                                    <td class="px-5 py-3 text-center">
                                        <div class="flex justify-center gap-3">
                                            <a href="{{ route('admin.bikes.show', $bike) }}"
                                               class="text-blue-400 hover:text-blue-300 font-medium">View</a>
                                            <a href="{{ route('admin.bikes.edit', $bike) }}"
                                               class="text-yellow-400 hover:text-yellow-300 font-medium">Edit</a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-5 py-6 text-center text-gray-500">No bikes found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- ⚙️ Actions --}}
            <div class="mt-10 flex flex-wrap gap-4">
                <a href="{{ route('admin.bikes.index') }}" 
                   class="bg-pink-600 hover:bg-pink-700 text-white font-medium py-2.5 px-6 rounded-lg shadow-md hover:shadow-pink-800/40 transition">
                    Manage Bikes
                </a>
                <a href="{{ route('admin.users.index') }}" 
                   class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2.5 px-6 rounded-lg shadow-md hover:shadow-indigo-800/40 transition">
                    Manage Users
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
