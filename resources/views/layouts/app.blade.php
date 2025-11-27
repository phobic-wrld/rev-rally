<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-900 text-gray-100">
    <div class="min-h-screen flex flex-col">

        {{-- Navbar --}}
        @include('layouts.navigation')

        {{-- Page Heading --}}
        @if (isset($header))
            <header class="bg-gray-800 border-b border-gray-700 shadow-md">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 flex items-center justify-between">
                    <div>
                        {{ $header }}
                    </div>
                    {{-- Optional: Logout or profile button --}}
                    <a href="{{ route('profile.edit') }}" 
                       class="text-sm bg-gray-700 hover:bg-gray-600 text-gray-200 px-3 py-1.5 rounded-lg transition">
                        Profile
                    </a>
                </div>
            </header>
        @endif

        {{-- Page Content --}}
        <main class="flex-grow bg-gray-900">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 py-8">
                {{ $slot }}
            </div>
        </main>

        {{-- Footer --}}
        <footer class="bg-gray-800 border-t border-gray-700 text-center py-4 text-sm text-gray-400">
            © {{ date('Y') }} {{ config('app.name', 'Laravel') }}. All rights reserved.
        </footer>
    </div>
</body>
</html>
