@extends('layouts.app')

@section('title', 'Proses Pengajuan Penjemputan')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <h4 class="text-lg font-bold mb-4">
                    Detail Pengajuan dari {{ $pickupRequest->user->name }}
                </h4>

                <div class="mb-4">
                    <strong>Alamat:</strong> {{ $pickupRequest->address }}
                </div>
                <div class="mb-4">
                    <strong>Status:</strong> {{ $pickupRequest->status }}
                </div>
                <div class="mb-6">
                    <strong>Tanggal Pengajuan:</strong> {{ $pickupRequest->created_at->format('d/m/Y H:i') }}
                </div>

                {{-- Form untuk mengubah status & item donasi --}}
                <form action="{{ route('admin.pickup-requests.update', $pickupRequest->id) }}" method="POST">
                    @csrf
                    @method('PATCH')

                    <div 
                        x-data="{
                            status: '{{ $pickupRequest->status }}',
                            wasteTypes: {{ json_encode($wasteTypes) }},
                            donationItems: []
                        }"
                    >

                        {{-- Dropdown Ubah Status --}}
                        <div class="mb-4">
                            <label for="status" class="block text-sm font-medium text-gray-700">Ubah Status</label>
                            <select x-model="status" name="status" id="status"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                <option value="pending">Pending</option>
                                <option value="accepted">Diterima</option>
                                <option value="completed">Selesai</option>
                                <option value="rejected">Ditolak</option>
                            </select>
                        </div>

                        {{-- Formulir item donasi --}}
                        <div x-show="status === 'completed'" class="border-t border-gray-200 mt-6 pt-6">
                            <h4 class="text-md font-bold mb-4">Detail Sampah yang Diterima</h4>

                            <template x-for="(item, index) in donationItems" :key="index">
                                <div class="flex items-end space-x-4 mb-4">
                                    <div class="flex-1">
                                        <label :for="'waste_type_' + index" class="block text-sm font-medium text-gray-700">
                                            Jenis Sampah
                                        </label>
                                        <select :name="'waste_types[' + index + '][waste_type_id]'" 
                                                :id="'waste_type_' + index" 
                                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                                            <option value="">Pilih Jenis Sampah</option>
                                            <template x-for="wasteType in wasteTypes" :key="wasteType.id">
                                                <option :value="wasteType.id" x-text="wasteType.name"></option>
                                            </template>
                                        </select>
                                    </div>
                                    <div class="flex-1">
                                        <label :for="'weight_' + index" class="block text-sm font-medium text-gray-700">
                                            Berat (Kg/Unit)
                                        </label>
                                        <input type="number" step="0.01"
                                               :name="'waste_types[' + index + '][weight]'"
                                               :id="'weight_' + index"
                                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                                               required min="0">
                                    </div>
                                    <div>
                                        <button type="button" 
                                                @click="donationItems.splice(index, 1)" 
                                                class="p-2 text-white bg-red-600 rounded-md hover:bg-red-700">
                                            Hapus
                                        </button>
                                    </div>
                                </div>
                            </template>

                            <button type="button" 
                                    @click="donationItems.push({})" 
                                    class="inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300">
                                Tambah Item
                            </button>
                        </div>

                        {{-- Tombol Submit --}}
                        <div class="mt-6">
                            <button type="submit"
                                    class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:outline-none focus:ring ring-indigo-300 transition ease-in-out duration-150">
                                Simpan Perubahan
                            </button>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
