<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('buku', \App\Http\Controllers\BukuController::class);
    Route::resource('anggota', \App\Http\Controllers\AnggotaController::class);
    Route::resource('peminjaman', \App\Http\Controllers\PeminjamanController::class)->only(['index', 'create', 'store']);
    Route::get('/riwayat-transaksi', [\App\Http\Controllers\PeminjamanController::class, 'riwayat'])->name('peminjaman.riwayat');
    Route::resource('pengembalian', \App\Http\Controllers\PengembalianController::class)->only(['index', 'store']);

    // Route khusus Admin
    Route::middleware(['role:admin'])->group(function () {
        Route::get('/laporan', [\App\Http\Controllers\LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/cetak-buku', [\App\Http\Controllers\LaporanController::class, 'cetakBuku'])->name('laporan.cetak_buku');
        Route::get('/laporan/cetak-peminjaman', [\App\Http\Controllers\LaporanController::class, 'cetakPeminjaman'])->name('laporan.cetak_peminjaman');
        Route::get('/laporan/cetak-denda', [\App\Http\Controllers\LaporanController::class, 'cetakDenda'])->name('laporan.cetak_denda');
    });

    // Route khusus simulasi telat
    Route::post('/peminjaman/simulasi-telat/{peminjaman}', [\App\Http\Controllers\PeminjamanController::class, 'simulasiTelat'])->name('peminjaman.simulasi_telat');
});
