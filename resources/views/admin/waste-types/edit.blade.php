{{-- resources/views/admin/waste-types/edit.blade.php --}}
@extends('layouts.app')

@section('title', 'Edit Jenis Sampah')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">

                <h2 class="font-semibold text-xl text-gray-800 leading-tight mb-6">
                    {{ __('Edit Jenis Sampah') }}
                </h2>

                <form method="POST" action="{{ route('admin.waste-types.update', $wasteType->id) }}">
                    @csrf
                    @method('PATCH')

                    <div class="mb-4">
                        <label for="name" class="block text-sm font-medium text-gray-700">
                            Nama Jenis Sampah
                        </label>
                        <input 
                            type="text" 
                            name="name" 
                            id="name" 
                            value="{{ old('name', $wasteType->name) }}" 
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm 
                                   focus:border-indigo-500 focus:ring-indigo-500" 
                            required>
                    </div>

                    <div class="mb-4">
                        <label for="unit" class="block text-sm font-medium text-gray-700">
                            Unit (cth: Kg, Buah)
                        </label>
                        <input 
                            type="text" 
                            name="unit" 
                            id="unit" 
                            value="{{ old('unit', $wasteType->unit) }}" 
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm 
                                   focus:border-indigo-500 focus:ring-indigo-500" 
                            required>
                    </div>

                    <div class="mb-4">
                        <label for="price_per_unit" class="block text-sm font-medium text-gray-700">
                            Harga per Unit (Rp)
                        </label>
                        <input 
                            type="number" 
                            name="price_per_unit" 
                            id="price_per_unit" 
                            value="{{ old('price_per_unit', $wasteType->price_per_unit) }}" 
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm 
                                   focus:border-indigo-500 focus:ring-indigo-500" 
                            required min="0">
                    </div>

                    <button 
                        type="submit" 
                        class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent 
                               rounded-md font-semibold text-xs text-white uppercase tracking-widest 
                               hover:bg-indigo-700 focus:outline-none focus:border-indigo-700 focus:ring 
                               ring-indigo-300 disabled:opacity-25 transition ease-in-out duration-150">
                        Perbarui
                    </button>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection
