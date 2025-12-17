<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PickupRequestController extends Controller
{
    // List semua pengajuan milik user yang login
    public function index(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = $request->user(); // aman karena rute pakai middleware auth + role:warga

        $pickupRequests = $user->pickupRequests()
            ->latest() // default by created_at
            ->get();

        return view('warga.pickup-requests.index', compact('pickupRequests'));
    }

    // Form create
    public function create()
    {
        return view('warga.pickup-requests.create');
    }

    // Simpan pengajuan baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'address' => 'required|string|max:255',
        ]);

        /** @var \App\Models\User $user */
        $user = $request->user();

        $user->pickupRequests()->create([
            'address' => $validated['address'],
            'status'  => 'pending',
        ]);

        // Lebih natural kembali ke daftar request warga
        return to_route('warga.pickup-requests.index')
            ->with('success', 'Pengajuan penjemputan berhasil dikirim!');
    }
}
