<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;

// Admin Controllers
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\PickupRequestController as AdminPickupRequestController;
use App\Http\Controllers\Admin\WasteTypeController;
use App\Http\Controllers\Admin\DonationController as AdminDonationController;
use App\Http\Controllers\Admin\UserController;

// Warga Controllers
use App\Http\Controllers\Warga\DashboardController as WargaDashboard;
use App\Http\Controllers\Warga\PickupRequestController as WargaPickupRequestController;
use App\Http\Controllers\Warga\DonationController as WargaDonationController;

Route::get('/', function () {
    return view('welcome');
});

// Redirect sesuai role
Route::get('/dashboard', function () {
    $user = auth()->user();

    return match (true) {
        $user->hasRole('admin') => redirect()->route('admin.dashboard'),
        $user->hasRole('warga') => redirect()->route('warga.dashboard'),
        default => view('dashboard'),
    };
})->middleware(['auth', 'verified'])->name('dashboard');

// Profile user
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');

        Route::resource('pickup-requests', AdminPickupRequestController::class)
            ->only(['index', 'show', 'update']);

        Route::resource('waste-types', WasteTypeController::class);

        Route::resource('donations', AdminDonationController::class)
            ->only(['index', 'create', 'store']);

        Route::resource('users', UserController::class);
    });

// Warga
Route::middleware(['auth', 'role:warga'])
    ->prefix('warga')
    ->name('warga.')
    ->group(function () {
        Route::get('/dashboard', [WargaDashboard::class, 'index'])->name('dashboard');

        Route::resource('pickup-requests', WargaPickupRequestController::class)
            ->only(['index', 'create', 'store']);

        Route::resource('donations', WargaDonationController::class)
            ->only(['index', 'create', 'store']);
    });

require __DIR__.'/auth.php';
