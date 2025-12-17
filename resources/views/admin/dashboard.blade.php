@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="flex min-h-screen bg-gray-100">

    {{-- Sidebar --}}
    <aside class="w-64 bg-white shadow-lg hidden md:block">
        <div class="p-6 border-b">
            <h2 class="text-xl font-bold text-gray-800">Admin Panel</h2>
        </div>
        <nav class="p-4 space-y-2">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center p-2 rounded-lg text-gray-700 hover:bg-gray-200 {{ request()->routeIs('admin.dashboard') ? 'bg-gray-200 font-semibold' : '' }}">
                <i class="fas fa-tachometer-alt mr-2"></i> Dashboard
            </a>
            <a href="{{ route('admin.pickup-requests.index') }}" class="flex items-center p-2 rounded-lg text-gray-700 hover:bg-gray-200 {{ request()->routeIs('admin.pickup-requests.*') ? 'bg-gray-200 font-semibold' : '' }}">
                <i class="fas fa-clipboard-list mr-2"></i> Pengajuan
            </a>
            <a href="{{ route('admin.waste-types.index') }}" class="flex items-center p-2 rounded-lg text-gray-700 hover:bg-gray-200 {{ request()->routeIs('admin.waste-types.*') ? 'bg-gray-200 font-semibold' : '' }}">
                <i class="fas fa-recycle mr-2"></i> Jenis Sampah
            </a>
            <a href="{{ route('admin.donations.index') }}" class="flex items-center p-2 rounded-lg text-gray-700 hover:bg-gray-200 {{ request()->routeIs('admin.donations.*') ? 'bg-gray-200 font-semibold' : '' }}">
                <i class="fas fa-hand-holding-usd mr-2"></i> Donasi
            </a>
            <a href="{{ route('admin.users.index') }}" class="flex items-center p-2 rounded-lg text-gray-700 hover:bg-gray-200 {{ request()->routeIs('admin.users.*') ? 'bg-gray-200 font-semibold' : '' }}">
                <i class="fas fa-users mr-2"></i> Warga
            </a>
        </nav>
    </aside>

    {{-- Konten Utama --}}
    <main class="flex-1 p-6 space-y-6">
        {{-- Statistik Ringkas --}}
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="bg-blue-100 p-4 rounded-lg shadow text-center">
                <p class="text-sm font-medium text-gray-700">Total Warga</p>
                <h2 class="text-2xl font-bold text-blue-700">{{ $totalWarga }}</h2>
            </div>
            <div class="bg-green-100 p-4 rounded-lg shadow text-center">
                <p class="text-sm font-medium text-gray-700">Total Pengajuan</p>
                <h2 class="text-2xl font-bold text-green-700">{{ $totalPengajuan }}</h2>
            </div>
            <div class="bg-yellow-100 p-4 rounded-lg shadow text-center">
                <p class="text-sm font-medium text-gray-700">Total Donasi</p>
                <h2 class="text-2xl font-bold text-yellow-700">{{ $totalDonasi }}</h2>
            </div>
            <div class="bg-red-100 p-4 rounded-lg shadow text-center">
                <p class="text-sm font-medium text-gray-700">Saldo Donasi</p>
                <h2 class="text-2xl font-bold text-red-700">Rp{{ number_format($saldoDonasi,0,',','.') }}</h2>
            </div>
        </div>

        {{-- Grafik --}}
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-lg font-semibold text-gray-700 mb-4">Grafik Donasi Per Bulan</h3>
            <canvas id="donasiChart"></canvas>
        </div>
    </main>
</div>
@endsection
