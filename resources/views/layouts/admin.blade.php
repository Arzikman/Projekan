<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100">
    <div class="flex">
        <!-- Sidebar -->
        <aside class="w-64 bg-white shadow h-screen">
            <div class="p-4 border-b">
                <h2 class="text-lg font-bold">Panel Admin</h2>
            </div>
            <nav class="p-4 space-y-2">
                <a href="{{ route('admin.dashboard') }}"
                   class="block px-3 py-2 rounded {{ request()->routeIs('admin.dashboard') ? 'bg-gray-200 font-semibold' : 'hover:bg-gray-100' }}">
                   Dasbor
                </a>
                <a href="{{ route('admin.pickup_requests.index') }}"
                   class="block px-3 py-2 rounded {{ request()->routeIs('admin.pickup-requests.*') ? 'bg-gray-200 font-semibold' : 'hover:bg-gray-100' }}">
                   Pengajuan
                </a>
                <a href="{{ route('admin.waste_types.index') }}"
                   class="block px-3 py-2 rounded {{ request()->routeIs('admin.waste-types.*') ? 'bg-gray-200 font-semibold' : 'hover:bg-gray-100' }}">
                   Jenis Sampah
                </a>
                <a href="{{ route('admin.donations.index') }}"
                   class="block px-3 py-2 rounded {{ request()->routeIs('admin.donations.*') ? 'bg-gray-200 font-semibold' : 'hover:bg-gray-100' }}">
                   Donasi
                </a>
                <a href="{{ route('admin.users.index') }}"
                   class="block px-3 py-2 rounded {{ request()->routeIs('admin.users.*') ? 'bg-gray-200 font-semibold' : 'hover:bg-gray-100' }}">
                   Warga
                </a>
            </nav>
        </aside>

        <!-- Konten utama -->
        <main class="flex-1 p-6">
            @yield('content')
        </main>
    </div>
</body>
</html>
