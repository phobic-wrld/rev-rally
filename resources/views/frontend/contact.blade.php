<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Rev&Rally</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>

<body class="bg-gray-900 text-white font-sans">

    <!-- 🏁 Navbar -->
    <header class="flex justify-between items-center px-8 py-6 bg-gray-800 bg-opacity-80 sticky top-0 z-50">
        <h1 class="text-2xl font-bold text-pink-500">Rev&Rally</h1>
        <nav class="space-x-6">
            <a href="{{ url('/') }}" class="hover:text-pink-400">Home</a>
            <a href="{{ url('/about') }}" class="hover:text-pink-400">About</a>
            <a href="{{ url('/contact') }}" class="hover:text-pink-400">Contact</a>
            <a href="{{ route('login') }}" class="ml-4 bg-pink-600 hover:bg-pink-700 text-white py-2 px-4 rounded-full font-semibold transition">Login</a>
            <a href="{{ route('register') }}" class="ml-2 border border-pink-500 text-pink-500 hover:bg-pink-600 hover:text-white py-2 px-4 rounded-full font-semibold transition">Register</a>
        </nav>
    </header>

    <!-- 📞 Contact Section -->
    <section class="py-20 px-8 bg-gray-900">
        <div class="max-w-4xl mx-auto">
            <h2 class="text-4xl font-bold text-center mb-12 text-pink-500">Get in Touch</h2>

            <!-- Contact Form -->
            <div class="bg-gray-800 p-8 rounded-2xl shadow-lg mb-12">
                <h3 class="text-2xl font-semibold mb-6 text-center">Send us a Message</h3>
                <form action="#" method="POST" class="space-y-6">
                    @csrf
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-300 mb-2">Name</label>
                            <input type="text" id="name" name="name" required class="w-full px-4 py-3 bg-gray-700 border border-gray-600 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-transparent text-white">
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-300 mb-2">Email</label>
                            <input type="email" id="email" name="email" required class="w-full px-4 py-3 bg-gray-700 border border-gray-600 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-transparent text-white">
                        </div>
                    </div>
                    <div>
                        <label for="message" class="block text-sm font-medium text-gray-300 mb-2">Message</label>
                        <textarea id="message" name="message" rows="5" required class="w-full px-4 py-3 bg-gray-700 border border-gray-600 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-transparent text-white"></textarea>
                    </div>
                    <button type="submit" class="w-full bg-pink-600 hover:bg-pink-700 text-white py-3 px-6 rounded-lg font-semibold transition">Send Message</button>
                </form>
            </div>

            <!-- Contact Info -->
            <div class="text-center">
                <h3 class="text-2xl font-semibold mb-6">Other Ways to Reach Us</h3>
                <div class="flex justify-center space-x-8">
                    <!-- WhatsApp -->
                    <a href="https://wa.me/0774145868" target="_blank" class="flex items-center space-x-2 text-green-400 hover:text-green-300 transition">
                        <i class="fab fa-whatsapp text-3xl"></i>
                        <span>WhatsApp</span>
                    </a>
                    <!-- Instagram -->
                    <a href="https://instagram.com/gee_xo._" target="_blank" class="flex items-center space-x-2 text-pink-400 hover:text-pink-300 transition">
                        <i class="fab fa-instagram text-3xl"></i>
                        <span>Instagram</span>
                    </a>
                    <!-- Email -->
                    <a href="mailto:blackbearmode1@gmail.com" class="flex items-center space-x-2 text-blue-400 hover:text-blue-300 transition">
                        <i class="fas fa-envelope text-3xl"></i>
                        <span>Email</span>
                    </a>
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
