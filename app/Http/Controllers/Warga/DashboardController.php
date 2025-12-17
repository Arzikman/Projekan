<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\PickupRequest;
use App\Models\Donation;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Hitung pengajuan pickup sampah milik user ini
        $totalPickupRequests = PickupRequest::where('user_id', $user->id)->count();

        // Hitung jumlah donasi yang pernah dia lakukan
        $totalDonations = Donation::where('user_id', $user->id)->count();

        // Hitung total nominal donasi miliknya
        $totalDonationPrice = Donation::where('user_id', $user->id)->sum('total_price'); 
        // kalau kolom di db kamu namanya 'price' ganti jadi ->sum('price')

        return view('warga.dashboard', compact(
            'totalPickupRequests',
            'totalDonations',
            'totalDonationPrice'
        ));
    }
}
