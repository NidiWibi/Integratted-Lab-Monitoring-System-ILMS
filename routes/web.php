<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\LaporanKerusakanController;
use Illuminate\Support\Facades\Route;

// Public routes (Mahasiswa / Pelapor)
Route::get('/', [LaporanKerusakanController::class, 'index'])->name('home');
Route::get('/denah', [LaporanKerusakanController::class, 'denah'])->name('laporan.denah');
Route::get('/laporan', [LaporanKerusakanController::class, 'index'])->name('laporan.index');
Route::get('/laporan/create', [LaporanKerusakanController::class, 'create'])->name('laporan.create');
Route::post('/laporan', [LaporanKerusakanController::class, 'store'])->name('laporan.store');

// Authentication routes for Admin / Teknisi
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

// Protected routes (Admin / Teknisi only)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/laporan/cetak', [LaporanKerusakanController::class, 'print'])->name('laporan.print');
    Route::patch('/laporan/{laporan}/status', [LaporanKerusakanController::class, 'updateStatus'])->name('laporan.updateStatus');
    Route::get('/laporan/{laporan}/edit', [LaporanKerusakanController::class, 'edit'])->name('laporan.edit');
    Route::put('/laporan/{laporan}', [LaporanKerusakanController::class, 'update'])->name('laporan.update');
    Route::patch('/laporan/{laporan}', [LaporanKerusakanController::class, 'update']);
    Route::delete('/laporan/{laporan}', [LaporanKerusakanController::class, 'destroy'])->name('laporan.destroy');
});

// Public detail view (placed after /laporan/create and /laporan/cetak)
Route::get('/laporan/{laporan}', [LaporanKerusakanController::class, 'show'])->name('laporan.show');
