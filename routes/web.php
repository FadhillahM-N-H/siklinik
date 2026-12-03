<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\DokterController;
use App\Http\Controllers\KunjunganController;

Route::get('/', fn() => redirect('/dashboard'));

// ================= BAGIAN ANGGOTA 1 =================
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan');

// ================= BAGIAN ANGGOTA 2 =================
Route::get('/pasien', [PasienController::class, 'index'])->name('pasien.index');
Route::post('/pasien', [PasienController::class, 'store'])->name('pasien.store');
Route::get('/pasien/{id}', [PasienController::class, 'show'])->name('pasien.show');
Route::put('/pasien/{id}', [PasienController::class, 'update'])->name('pasien.update');
Route::delete('/pasien/{id}', [PasienController::class, 'destroy'])->name('pasien.destroy');

// ================= BAGIAN ANGGOTA 3 =================
Route::get('/dokter', [DokterController::class, 'index'])->name('dokter.index');
Route::post('/dokter', [DokterController::class, 'store'])->name('dokter.store');
Route::put('/dokter/{id}', [DokterController::class, 'update'])->name('dokter.update');
Route::delete('/dokter/{id}', [DokterController::class, 'destroy'])->name('dokter.destroy');

Route::get('/kunjungan', [KunjunganController::class, 'index'])->name('kunjungan.index');
Route::get('/kunjungan/create', [KunjunganController::class, 'create'])->name('kunjungan.create');
Route::post('/kunjungan', [KunjunganController::class, 'store'])->name('kunjungan.store');
Route::get('/kunjungan/{id}/edit', [KunjunganController::class, 'edit'])->name('kunjungan.edit');
Route::put('/kunjungan/{id}', [KunjunganController::class, 'update'])->name('kunjungan.update');
Route::get('/kunjungan/{id}/cetak', [KunjunganController::class, 'cetak'])->name('kunjungan.cetak');