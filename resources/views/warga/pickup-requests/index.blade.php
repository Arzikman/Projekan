{{-- resources/views/warga/pickup_requests/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Riwayat Pengajuan Penjemputan')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight mb-6">
                    {{ __('Riwayat Pengajuan Penjemputan') }}
                </h2>

                @if($pickupRequests->isEmpty())
                    <p class="text-center text-gray-500">Belum ada pengajuan penjemputan.</p>
                @else
                    <table class="min-w-full leading-normal border border-gray-200 rounded-lg overflow-hidden">
                        <thead>
                            <tr>
                                <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    Alamat
                                </th>
                                <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    Status
                                </th>
                                <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    Tanggal Pengajuan
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pickupRequests as $request)
                                <tr>
                                    <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                        <p class="text-gray-900 whitespace-no-wrap">
                                            {{ $request->address }}
                                        </p>
                                    </td>
                                    <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                        <span class="relative inline-block px-3 py-1 font-semibold leading-tight
                                            {{ $request->status === 'selesai' ? 'text-green-900' : 'text-yellow-900' }}">
                                            <span aria-hidden="true" class="absolute inset-0 rounded-full
                                                {{ $request->status === 'selesai' ? 'bg-green-200' : 'bg-yellow-200' }}
                                                opacity-50"></span>
                                            <span class="relative">
                                                {{ ucfirst($request->status) }}
                                            </span>
                                        </span>
                                    </td>
                                    <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                        <p class="text-gray-900 whitespace-no-wrap">
                                            {{ $request->created_at->format('d/m/Y H:i') }}
                                        </p>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
