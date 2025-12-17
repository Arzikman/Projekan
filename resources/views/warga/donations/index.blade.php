{{-- resources/views/warga/donations/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Riwayat Donasi Sampah')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight mb-6">
                    {{ __('Riwayat Donasi Sampah') }}
                </h2>

                @if ($donations->isEmpty())
                    <p class="text-center text-gray-500">Anda belum memiliki riwayat donasi sampah.</p>
                @else
                    @foreach ($donations as $donation)
                        <div class="border p-4 mb-4 rounded-md">
                            <div class="flex justify-between items-center mb-2">
                                <h3 class="font-bold">
                                    Donasi pada {{ $donation->created_at->format('d/m/Y H:i') }}
                                </h3>
                                <span class="text-lg font-bold text-green-600">
                                    Rp{{ number_format($donation->total_price, 0, ',', '.') }}
                                </span>
                            </div>
                            <ul class="list-disc list-inside">
                                @foreach ($donation->donationItems as $item)
                                    <li>
                                        {{ $item->wasteType->name }} 
                                        ({{ $item->weight }} {{ $item->wasteType->unit }}) 
                                        - Rp{{ number_format($item->subtotal_price, 0, ',', '.') }}
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
