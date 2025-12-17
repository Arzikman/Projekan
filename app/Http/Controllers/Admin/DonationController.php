<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Donation;

class DonationController extends Controller
{
    public function index()
    {
        $donations = Donation::with(['user', 'donationItems.wasteType'])->latest()->get();
        return view('admin.donations.index', compact('donations'));
    }
}
