<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Luxury Cars') }}</title>

    <!-- Google Font Premium -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-black text-white font-[Poppins] antialiased">

<div class="min-h-screen bg-gradient-to-br from-black via-gray-900 to-black">

    <!-- NAVBAR -->
    <nav class="bg-white/5 backdrop-blur-lg border-b border-white/10 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex justify-between items-center h-16">

                <!-- LOGO / BRAND -->
                <div class="text-xl font-bold tracking-widest text-yellow-400">
                    🚗 LUXURY DRIVE
                </div>

                <!-- MENU -->
                <div class="flex items-center space-x-6 text-sm">

                    @auth
                        <a href="{{ route('dashboard') }}" 
                           class="text-gray-300 hover:text-yellow-400 transition">
                            Dashboard
                        </a>

                        <!-- Logout -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" 
                                class="bg-gradient-to-r from-yellow-500 to-yellow-600 text-black px-4 py-2 rounded-lg font-semibold hover:opacity-90 transition">
                                Logout
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" 
                           class="text-gray-300 hover:text-yellow-400 transition">
                            Login
                        </a>

                        <a href="{{ route('register') }}" 
                           class="bg-gradient-to-r from-yellow-500 to-yellow-600 text-black px-4 py-2 rounded-lg font-semibold hover:opacity-90 transition">
                            Register
                        </a>
                    @endauth

                </div>
            </div>
        </div>
    </nav>

    <!-- HEADER -->
    @isset($header)
        <header class="bg-white/5 backdrop-blur-lg border-b border-white/10">
            <div class="max-w-7xl mx-auto py-6 px-6 text-yellow-400 text-xl font-semibold">
                {{ $header }}
            </div>
        </header>
    @endisset

    <!-- CONTENT -->
    <main class="px-4">
        @yield('content')
    </main>

</div>

</body>
</html>