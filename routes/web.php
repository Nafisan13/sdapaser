<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LaporController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;

// =======================
// AKSI LAPORAN
// =======================
Route::get('/laporan/{bidang}/terima/{id}', [LaporController::class, 'terima'])
    ->where('bidang', 'pertambangan|pertanian|energi')
    ->name('laporan.terima');

Route::get('/laporan/{bidang}/hapus/{id}', [LaporController::class, 'hapus'])
    ->where('bidang', 'pertambangan|pertanian|energi')
    ->name('laporan.hapus');

// =======================
// HALAMAN UTAMA & FORM LAPORAN
// =======================
Route::get('/', fn() => view('welcome'));
Route::get('/lapor', fn() => view('lapor'));
Route::post('/lapor/store', [LaporController::class, 'store'])->name('store');

// =======================
// LOGIN
// =======================
Route::get('/login/{bidang}', [AuthController::class, 'showLogin'])
    ->where('bidang', 'pertambangan|pertanian|energi')
    ->name('login.show');

Route::post('/login/{bidang}', [AuthController::class, 'login'])
    ->where('bidang', 'pertambangan|pertanian|energi')
    ->name('login.process');

// =======================
// DASHBOARD
// =======================
Route::get('/dashboard/pertambangan', [DashboardController::class, 'dashboardPertambangan'])->name('dashboard.pertambangan');
Route::get('/dashboard/pertanian', [DashboardController::class, 'dashboardPertanian'])->name('dashboard.pertanian');
Route::get('/dashboard/energi', [DashboardController::class, 'dashboardEnergi'])->name('dashboard.energi');

// =======================
// LOGOUT
// =======================
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
