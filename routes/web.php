<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PaketController;
use App\Http\Controllers\TransaksiController;

Route::get('/', fn() => redirect()->route('login'));

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

Route::middleware('auth')->group(function () {

    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->middleware('can:admin')->name('admin.dashboard');

    Route::get('/kasir/dashboard', function () {
        return view('kasir.dashboard');
    })->middleware('can:kasir')->name('kasir.dashboard');

    // Pelanggan dapat diakses Admin dan Kasir
    Route::resource('pelanggan', PelangganController::class);

    // Paket hanya Admin
    Route::resource('paket', PaketController::class)
        ->middleware('can:admin');

    // Transaksi dapat diakses Admin dan Kasir
    Route::resource('transaksi', TransaksiController::class);

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});
