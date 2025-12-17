<?php namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\PickupRequest;
use App\Models\Donation; 

class DashboardController extends Controller 
{
    public function index() 
    { // Statistik ringkas sesuai dengan blade 
        $totalWarga = User::where('role', 'warga')->count();
    // khusus warga
    $totalPengajuan = PickupRequest::count();
    $totalDonasi = Donation::count();
    $saldoDonasi = Donation::sum('total_price'); // jika butuh total nominal donasi 
    // Data grafik donasi per bulan (tahun berjalan)
    $months = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
    $donationData = []; foreach (range(1, 12) as $m) { $donationData[] = (float)
        Donation::whereYear('created_at', now()->year) ->whereMonth('created_at', $m) ->sum('total_price'); }
        return view('admin.dashboard', compact( 
            'totalWarga', 
            'totalPengajuan', 
            'totalDonasi', 
            'saldoDonasi',
            'months',
            'donationData' )); } }
    