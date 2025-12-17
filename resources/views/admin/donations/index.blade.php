@extends('layouts.app')

@section('title', 'Laporan Donasi')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                @if ($donations->isEmpty())
                    <p class="text-center text-gray-500">Belum ada donasi yang tercatat.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full leading-normal">
                            <thead>
                                <tr>
                                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 
                                               text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                        ID
                                    </th>
                                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 
                                               text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                        Warga
                                    </th>
                                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 
                                               text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                        Tanggal
                                    </th>
                                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 
                                               text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                        Total Saldo
                                    </th>
                                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 
                                               text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                        Detail Sampah
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($donations as $donation)
                                    <tr>
                                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                            {{ $donation->id }}
                                        </td>
                                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                            {{ $donation->user->name }}
                                        </td>
                                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                            {{ $donation->created_at->format('d/m/Y H:i') }}
                                        </td>
                                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                            Rp{{ number_format($donation->total_price, 0, ',', '.') }}
                                        </td>
                                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                            <ul class="list-disc list-inside">
                                                @foreach ($donation->donationItems as $item)
                                                    <li>
                                                        {{ $item->wasteType->name }}
                                                        ({{ $item->weight }} {{ $item->wasteType->unit }})
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
