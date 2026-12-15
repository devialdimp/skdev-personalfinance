<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Master\PeminjamController;
use App\Http\Controllers\HutangPiutang\HutangController;
use App\Http\Controllers\HutangPiutang\PiutangController;
use App\Http\Controllers\Transaksi\TransaksiController;
use App\Http\Controllers\MonitoringLaporan\MonLapController;
use App\Http\Controllers\Login\LoginController;
use App\Http\Controllers\Profile\ProfileController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'index'])->name('login');
    Route::post('/login', [LoginController::class, 'authenticate'])->name('login.process');
});

Route::middleware('auth')->group(function () {

    // Rute Logout
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::resource('dashboard', DashboardController::class);

    Route::resource('peminjam', PeminjamController::class);

    Route::resource('transaksi', TransaksiController::class);
    Route::resource('hutang', HutangController::class);

    Route::get('/piutang/{id}/cetak-perjanjian', [PiutangController::class, 'cetakPerjanjian'])->name('piutang.cetak_perjanjian');
    Route::resource('piutang', PiutangController::class);

    Route::get('/monlap/cetak', [MonLapController::class, 'cetak'])->name('monlap.cetak');
    Route::resource('monlap', MonLapController::class);

    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile/{id}', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/verify-password', [ProfileController::class, 'verifyPassword'])
        ->name('profile.verifyPassword');
});

// JIKA URL TIDAK TERDAFTAR DI ROUTE(404 Notfound)
Route::fallback(function () {
    return redirect(url()->previous() ?? '/')
        ->with('error', 'Oops! Halaman yang Anda tuju tidak ditemukan.');
});
