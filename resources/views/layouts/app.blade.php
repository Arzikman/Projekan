<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Jameela')</title>

    {{-- Token untuk AJAX request --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Include Tailwind + JS via Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">

    {{-- Header / Navbar --}}
    <header class="p-4 bg-blue-600 text-white shadow-md">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-xl font-bold">Sedekah Sampah</h1>
            
            <nav class="space-x-6 flex items-center">
                @auth
                    {{-- Tampilkan dashboard sesuai role --}}
                    @if(auth()->user()->hasRole('admin'))
                        <a href="{{ route('admin.dashboard') }}" class="hover:text-gray-200">Dashboard Admin</a>
                    @elseif(auth()->user()->hasRole('warga'))
                        <a href="{{ route('warga.dashboard') }}" class="hover:text-gray-200">Dashboard Warga</a>
                    @endif

                    <a href="{{ route('profile.edit') }}" class="hover:text-gray-200">Profil</a>

                    {{-- Logout --}}
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="hover:text-gray-200">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="hover:text-gray-200">Login</a>
                    <a href="{{ route('register') }}" class="hover:text-gray-200">Register</a>
                @endauth
            </nav>
        </div>
    </header>

    {{-- Konten Utama --}}
    <main class="flex-grow container mx-auto p-6">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="p-4 bg-gray-200 text-center text-sm text-gray-600 mt-6 border-t">
        <div class="container mx-auto">
            &copy; {{ date('Y') }} Jameela - Sedekah Sampah. All rights reserved.
        </div>
    </footer>
</body>
</html>
