@extends('layouts.app')

@section('title', 'Dashboard Warga')

@section('content')
    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                
                {{-- Greeting --}}
                <h2 class="font-semibold text-xl text-gray-800 leading-tight mb-2">
                    {{ __('Dashboard Warga') }}
                </h2>
                <h3 class="text-lg font-semibold mb-6">
                    Selamat datang, {{ Auth::user()->name }} 👋
                </h3>

                {{-- Statistik --}}
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                    {{-- Total Pengajuan --}}
                    <div class="flex items-center bg-indigo-100 p-6 rounded-lg shadow">
                        <svg class="h-10 w-10 text-indigo-600 mr-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2h6v2m2 4H7a2 2 0 01-2-2V7a2 2 0 012-2h10a2 2 0 012 2v12a2 2 0 01-2 2z"/>
                        </svg>
                        <div>
                            <p class="text-sm font-semibold text-indigo-600">Total Pengajuan Anda</p>
                            <p class="text-3xl font-bold mt-2">{{ $totalPickupRequests ?? 0 }}</p>
                        </div>
                    </div>

                    {{-- Total Donasi --}}
                    <div class="flex items-center bg-green-100 p-6 rounded-lg shadow">
                        <svg class="h-10 w-10 text-green-600 mr-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-2.21 0-4 .895-4 2s1.79 2 4 2 4 .895 4 2-1.79 2-4 2m0-8V4m0 16v-4"/>
                        </svg>
                        <div>
                            <p class="text-sm font-semibold text-green-600">Total Saldo Donasi Anda</p>
                            <p class="text-3xl font-bold mt-2">
                                Rp{{ number_format($totalDonationPrice ?? 0, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>

                    {{-- Status Akun --}}
                    <div class="flex items-center bg-yellow-100 p-6 rounded-lg shadow">
                        <svg class="h-10 w-10 text-yellow-600 mr-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <div>
                            <p class="text-sm font-semibold text-yellow-600">Status Akun</p>
                            <p class="text-3xl font-bold mt-2">Aktif</p>
                        </div>
                    </div>
                </div>

                {{-- Progress Section --}}
                <div class="mb-8">
                    {{-- Progress Donasi --}}
                    <h4 class="font-semibold text-gray-800 mb-2">Progress Donasi</h4>
                    @php
                        $targetDonasi = 1000000; // target contoh Rp1.000.000
                        $donasiSekarang = $totalDonationPrice ?? 0;
                        $progressDonasi = $targetDonasi > 0 ? min(100, round(($donasiSekarang / $targetDonasi) * 100)) : 0;
                    @endphp
                    <div class="w-full bg-gray-200 rounded-full h-4 overflow-hidden">
                        <div class="bg-green-500 h-4 text-xs text-white text-center" style="width: {{ $progressDonasi }}%">
                            {{ $progressDonasi }}%
                        </div>
                    </div>
                    <p class="text-sm text-gray-600 mt-1">
                        Target: Rp{{ number_format($targetDonasi, 0, ',', '.') }}
                    </p>

                    {{-- Progress Penjemputan --}}
                    <h4 class="font-semibold text-gray-800 mt-6 mb-2">Progress Penjemputan</h4>
                    @php
                        $pickupSelesai = $pickupCompleted ?? 0;
                        $totalPickup = $totalPickupRequests ?? 0;
                        $progressPickup = $totalPickup > 0 ? min(100, round(($pickupSelesai / $totalPickup) * 100)) : 0;
                    @endphp
                    <div class="w-full bg-gray-200 rounded-full h-4 overflow-hidden">
                        <div class="bg-indigo-500 h-4 text-xs text-white text-center" style="width: {{ $progressPickup }}%">
                            {{ $progressPickup }}%
                        </div>
                    </div>
                    <p class="text-sm text-gray-600 mt-1">
                        Selesai: {{ $pickupSelesai }} dari {{ $totalPickup }}
                    </p>
                </div>

                {{-- Aksi --}}
                <p class="mb-4 text-gray-700">Kelola sedekah sampah Anda dengan mudah di sini:</p>
                <div class="space-x-2">
                    {{-- Ajukan Penjemputan --}}
                    <a href="{{ route('warga.pickup-requests.create') }}" 
                       class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition">
                        <svg class="h-5 w-5 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Ajukan Penjemputan
                    </a>

                    {{-- Riwayat Penjemputan --}}
                    <a href="{{ route('warga.pickup-requests.index') }}" 
                       class="inline-flex items-center px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 transition">
                        <svg class="h-5 w-5 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2h6v2m2 4H7a2 2 0 01-2-2V7a2 2 0 012-2h10a2 2 0 012 2v12a2 2 0 01-2 2z"/>
                        </svg>
                        Riwayat Penjemputan
                    </a>

                    {{-- Riwayat Donasi --}}
                    <a href="{{ route('warga.donations.index') }}" 
                       class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 transition">
                        <svg class="h-5 w-5 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-2.21 0-4 .895-4 2s1.79 2 4 2 4 .895 4 2-1.79 2-4 2m0-8V4m0 16v-4"/>
                        </svg>
                        Riwayat Donasi
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
