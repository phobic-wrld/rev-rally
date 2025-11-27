<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rev&Rally - Ride Your Passion</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>

<body class="bg-gray-900 text-white font-sans">

    <!-- 🏁 Navbar -->
    <header class="flex justify-between items-center px-8 py-6 bg-gray-800 bg-opacity-80 sticky top-0 z-50">
        <h1 class="text-2xl font-bold text-pink-500">Rev&Rally</h1>
        <nav class="space-x-6">
            <a href="#bikes" class="hover:text-pink-400">Bikes</a>
            <a href="{{ url('/about') }}" class="hover:text-pink-400">About</a>
            <a href="{{ url('/contact') }}" class="hover:text-pink-400">Contact</a>
            <a href="{{ route('login') }}" class="ml-4 bg-pink-600 hover:bg-pink-700 text-white py-2 px-4 rounded-full font-semibold transition">Login</a>
            <a href="{{ route('register') }}" class="ml-2 border border-pink-500 text-pink-500 hover:bg-pink-600 hover:text-white py-2 px-4 rounded-full font-semibold transition">Register</a>
        </nav>
    </header>

    @if(session('error'))
        <div class="bg-red-600 text-white text-center py-2 px-4">
            {{ session('error') }}
        </div>
    @endif

    <!-- 🏍️ Hero Section -->
    <section class="relative h-screen flex items-center justify-center text-center bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1532298229144-0ec0c57515c7?auto=format&fit=crop&w=1920&q=80');">
        <div class="bg-black bg-opacity-60 p-10 rounded-2xl">
            <h2 class="text-4xl md:text-6xl font-extrabold mb-4 text-pink-500">Ride the Thrill</h2>
            <p class="text-lg md:text-xl mb-6 text-gray-200">Experience power, style, and freedom on two wheels.</p>
            <a href="#bikes" class="bg-pink-600 hover:bg-pink-700 text-white py-3 px-6 rounded-full font-semibold transition">Explore Bikes</a>
        </div>
    </section>

    <!-- 🏍️ Featured Bikes Section -->
    <section id="bikes" class="py-20 px-8 bg-gray-900">
        <h3 class="text-4xl font-bold text-center mb-12 text-pink-500">Featured SportBikes</h3>

         <div class="grid md:grid-cols-3 gap-10">
            <!-- Bike Cards from DB -->
            @foreach($bikes as $bike)
            <div class="bg-gray-800 p-6 rounded-2xl shadow-lg hover:shadow-pink-500/20 transition">
                <img src="{{ $bike->image_path ? asset('storage/'.$bike->image_path) : 'https://images.unsplash.com/photo-1623654449971-fd7fa3b2f735?auto=format&fit=crop&w=800&q=80' }}" alt="{{ $bike->name }}" class="rounded-lg mb-4 w-full h-48 object-cover">
                <h4 class="text-2xl font-semibold mb-2">{{ $bike->name }}</h4>
                <p class="text-gray-300 mb-4">{{ \Illuminate\Support\Str::limit($bike->description ?? ($bike->brand ?? 'No description'), 150) }}</p>
                <a href="{{ route('admin.bikes.show', $bike->id) }}" class="text-pink-500 hover:underline">More Details →</a>
            </div>
            @endforeach
        </div>
    </section>



    <!-- ⚙️ Footer -->
    <footer class="bg-gray-800 text-center py-6 text-gray-400">
        <p>&copy; {{ date('Y') }} SportBikes. Built with ❤️ in Laravel.</p>
    </footer>

</body>
</html>
