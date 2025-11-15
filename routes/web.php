<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\JenisController;
use App\Http\Controllers\MenuUserController;
use App\Http\Controllers\PemesananController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ListController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Public routes (no auth required)
Route::get('/home', [BerandaController::class, 'index'])->name('beranda.index');

Route::get('/about', function () {
    return view('beranda.about'); // menampilkan view welcome.blade.php
});

// Menu user routes
Route::prefix('menuser')->controller(MenuUserController::class)->group(function () {
    Route::get('/', 'index')->name('menuser.index');
    Route::post('/filter', 'filterByCategory')->name('menuser.filter');
});

Route::get('/daftar-pesanan', [ListController::class, 'index'])->name('order.list');

// Pemesanan routes
Route::post('/pemesanan', [PemesananController::class, 'store'])->name('pemesanan.store');

Route::post('/verify-order/{id}', [PemesananController::class, 'verifyOrder']);
Route::get('/order-detail/{id}', [PemesananController::class, 'detailWithToken'])->name('order.detail');


// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::resource('/stok', \App\Http\Controllers\BarangController::class);
    Route::resource('/masuks', \App\Http\Controllers\MasukController::class);
    Route::resource('/keluars', \App\Http\Controllers\KeluarController::class);
    Route::resource('jenis', JenisController::class)->parameters([
        'jenis' => 'jenis'
    ]);
    Route::resource('/kategori', \App\Http\Controllers\KategoriController::class);
    Route::resource('/menu', \App\Http\Controllers\MenuController::class);
    Route::resource('/pemesanan', PemesananController::class)->except(['store']); // We already defined store above
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::patch('/pemesanan/{id}/status', [PemesananController::class, 'updateStatus'])->name('pemesanan.updateStatus');
    Route::patch('/pemesanan/{id}/status-masak', [PemesananController::class, 'updateStatusMasak'])->name('pemesanan.updateStatusMasak');
});

require __DIR__ . '/auth.php';