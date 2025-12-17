@extends('layouts.app')

@section('title', 'Kelola Jenis Sampah')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight mb-6">
                    Kelola Jenis Sampah
                </h2>

                <div class="mb-4 flex justify-end">
                    <a href="{{ route('admin.waste-types.create') }}" 
                       class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent 
                              rounded-md font-semibold text-xs text-white uppercase tracking-widest 
                              hover:bg-green-700">
                        Tambah Jenis Sampah
                    </a>
                </div>

                <table class="min-w-full leading-normal">
                    <thead>
                        <tr>
                            <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left 
                                       text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                Nama
                            </th>
                            <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left 
                                       text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                Unit
                            </th>
                            <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left 
                                       text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                Harga per Unit
                            </th>
                            <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left 
                                       text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($wasteTypes as $wasteType)
                        <tr>
                            <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                <p class="text-gray-900 whitespace-no-wrap">{{ $wasteType->name }}</p>
                            </td>
                            <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                <p class="text-gray-900 whitespace-no-wrap">{{ $wasteType->unit }}</p>
                            </td>
                            <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                <p class="text-gray-900 whitespace-no-wrap">
                                    Rp{{ number_format($wasteType->price_per_unit, 0, ',', '.') }}
                                </p>
                            </td>
                            <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm flex items-center">
                                <a href="{{ route('admin.waste-types.edit', $wasteType->id) }}" 
                                   class="text-indigo-600 hover:text-indigo-900">Edit</a>

                                <form action="{{ route('admin.waste-types.destroy', $wasteType->id) }}" 
                                      method="POST" 
                                      class="inline-block ml-2"
                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus jenis sampah ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                
            </div>
        </div>
    </div>
</div>
@endsection
