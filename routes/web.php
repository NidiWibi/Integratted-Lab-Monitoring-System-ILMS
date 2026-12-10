<?php

use App\Http\Controllers\LaporanKerusakanController;
use Illuminate\Support\Facades\Route;

// Public routes (Mahasiswa / Pelapor)
Route::get('/', [LaporanKerusakanController::class, 'index'])->name('home');
Route::get('/laporan', [LaporanKerusakanController::class, 'index'])->name('laporan.index');
Route::get('/laporan/create', [LaporanKerusakanController::class, 'create'])->name('laporan.create');
Route::post('/laporan', [LaporanKerusakanController::class, 'store'])->name('laporan.store');

// Laporan management routes
Route::get('/laporan/cetak', [LaporanKerusakanController::class, 'print'])->name('laporan.print');
Route::get('/laporan/{laporan}/edit', [LaporanKerusakanController::class, 'edit'])->name('laporan.edit');
Route::put('/laporan/{laporan}', [LaporanKerusakanController::class, 'update'])->name('laporan.update');
Route::patch('/laporan/{laporan}', [LaporanKerusakanController::class, 'update']);
Route::delete('/laporan/{laporan}', [LaporanKerusakanController::class, 'destroy'])->name('laporan.destroy');

// Public detail view (placed after /laporan/create and /laporan/cetak)
Route::get('/laporan/{laporan}', [LaporanKerusakanController::class, 'show'])->name('laporan.show');
