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
    <body class="font-sans text-gray-900 antialiased bg-gradient-to-br from-blue-50 to-gray-100">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
            
            {{-- Logo / Judul Aplikasi --}}
            <div class="mb-4 text-center">
                <a href="/">
                    <x-application-logo class="w-20 h-20 fill-current text-blue-600 mx-auto" />
                </a>
                <h1 class="text-2xl font-bold text-gray-700 mt-2">{{ config('app.name', 'Laravel Herd') }}</h1>
            </div>

            {{-- Card Form --}}
            <div class="w-full sm:max-w-md mt-6 px-6 py-6 bg-white shadow-lg overflow-hidden rounded-2xl">
                {{ $slot }}
            </div>

            {{-- Footer --}}
            <div class="mt-6 text-sm text-gray-500 text-center">
                &copy; {{ date('Y') }} Laravel Herd Tailwind. All rights reserved.
            </div>
        </div>
    </body>
</html>
