@extends('layouts.app')

@section('title', 'Daftar Pengajuan Penjemputan')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight mb-4">
                    Daftar Pengajuan Penjemputan
                </h2>

                <div class="overflow-x-auto">
                    <table class="min-w-full leading-normal">
                        <thead>
                            <tr>
                                <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 
                                           text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    Nama Warga
                                </th>
                                <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 
                                           text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    Alamat
                                </th>
                                <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 
                                           text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    Status
                                </th>
                                <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 
                                           text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    Tanggal Pengajuan
                                </th>
                                <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 
                                           text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pickupRequests as $request)
                            <tr>
                                <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                    <p class="text-gray-900 whitespace-no-wrap">
                                        {{ $request->user->name }}
                                    </p>
                                </td>
                                <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                    <p class="text-gray-900 whitespace-no-wrap">
                                        {{ $request->address }}
                                    </p>
                                </td>
                                <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                    <span class="relative inline-block px-3 py-1 font-semibold text-green-900 leading-tight">
                                        <span aria-hidden="true" class="absolute inset-0 bg-green-200 opacity-50 rounded-full"></span>
                                        <span class="relative">{{ $request->status }}</span>
                                    </span>
                                </td>
                                <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                    <p class="text-gray-900 whitespace-no-wrap">
                                        {{ $request->created_at->format('d/m/Y H:i') }}
                                    </p>
                                </td>
                                <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                    <a href="{{ route('admin.pickup-requests.show', $request->id) }}" 
                                       class="text-indigo-600 hover:text-indigo-900">
                                        Proses
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
