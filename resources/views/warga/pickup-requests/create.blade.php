{{-- resources/views/warga/pickup_requests/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Ajukan Penjemputan Sampah')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight mb-6">
                    {{ __('Ajukan Penjemputan Sampah') }}
                </h2>

                <form action="{{ route('warga.pickup-requests.store') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label for="address" class="block text-sm font-medium text-gray-700">
                            Alamat Penjemputan
                        </label>
                        <textarea 
                            name="address" 
                            id="address" 
                            rows="3" 
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                        >{{ old('address') }}</textarea>
                        @error('address')
                            <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <button 
                        type="submit" 
                        class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:outline-none focus:border-indigo-700 focus:ring ring-indigo-300 disabled:opacity-25 transition ease-in-out duration-150"
                    >
                        Ajukan Penjemputan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
