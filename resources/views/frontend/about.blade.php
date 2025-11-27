<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Rev&Rally</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>

<body class="bg-gray-900 text-white font-sans">

    <!-- 🏁 Navbar -->
    <header class="flex justify-between items-center px-8 py-6 bg-gray-800 bg-opacity-80 sticky top-0 z-50">
        <h1 class="text-2xl font-bold text-pink-500">Rev&Rally</h1>
        <nav class="space-x-6">
            <a href="{{ url('/') }}" class="hover:text-pink-400">Home</a>
            <a href="{{ route('about') }}" class="hover:text-pink-400">About</a>
            <a href="{{ route('contact') }}" class="hover:text-pink-400">Contact</a>
            <a href="{{ route('login') }}" class="ml-4 bg-pink-600 hover:bg-pink-700 text-white py-2 px-4 rounded-full font-semibold transition">Login</a>
            <a href="{{ route('register') }}" class="ml-2 border border-pink-500 text-pink-500 hover:bg-pink-600 hover:text-white py-2 px-4 rounded-full font-semibold transition">Register</a>
        </nav>
    </header>

    <!-- 💬 About Section -->
    <section class="py-20 px-8 bg-gray-800">
        <div class="max-w-4xl mx-auto">
            <h2 class="text-4xl font-bold text-center mb-12 text-pink-500">About Rev&Rally</h2>

            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div>
                    <h3 class="text-2xl font-semibold mb-6 text-pink-400">Our Passion for Bikes</h3>
                    <p class="text-gray-300 leading-relaxed mb-6">
                        At Rev&Rally, we're more than just a platform for sportbikes – we're a community of riders who live for the thrill of the open road.
                        Founded by passionate motorcyclists, we understand the adrenaline rush that comes with every twist of the throttle.
                    </p>
                    <p class="text-gray-300 leading-relaxed mb-6">
                        Whether you're a seasoned rider looking for your next adventure or a newcomer eager to experience the freedom of two wheels,
                        we provide the information, resources, and connections you need to make the most of your riding journey.
                    </p>
                    <p class="text-gray-300 leading-relaxed">
                        From track-ready superbikes to versatile touring machines, we celebrate the engineering, design, and pure excitement that makes motorcycling unforgettable.
                        Join us in embracing the lifestyle that defines true freedom.
                    </p>
                </div>
                <div>
                    <img src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=800&q=80" alt="Sportbike" class="rounded-lg shadow-lg">
                </div>
            </div>

            <div class="mt-16 text-center">
                <h3 class="text-2xl font-semibold mb-6 text-pink-400">What Drives Us</h3>
                <div class="grid md:grid-cols-3 gap-8">
                    <div class="bg-gray-700 p-6 rounded-lg">
                        <h4 class="text-xl font-semibold mb-4 text-pink-500">Performance</h4>
                        <p class="text-gray-300">We showcase the pinnacle of motorcycle engineering, from high-performance engines to cutting-edge technology.</p>
                    </div>
                    <div class="bg-gray-700 p-6 rounded-lg">
                        <h4 class="text-xl font-semibold mb-4 text-pink-500">Community</h4>
                        <p class="text-gray-300">Building connections between riders, sharing experiences, and fostering a supportive motorcycle community.</p>
                    </div>
                    <div class="bg-gray-700 p-6 rounded-lg">
                        <h4 class="text-xl font-semibold mb-4 text-pink-500">Adventure</h4>
                        <p class="text-gray-300">Inspiring riders to explore new horizons, push boundaries, and create unforgettable memories on two wheels.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ⚙️ Footer -->
    <footer class="bg-gray-800 text-center py-6 text-gray-400">
        <p>&copy; {{ date('Y') }} Rev&Rally. Built with ❤️ in Laravel.</p>
    </footer>

</body>
</html>
