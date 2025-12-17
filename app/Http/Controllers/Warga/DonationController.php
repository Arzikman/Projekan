<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Donation;

class DonationController extends Controller
{
    public function index()
    {
        $donations = Donation::where('user_id', auth()->id())->get();
        return view('warga.donations.index', compact('donations'));
    }
}
