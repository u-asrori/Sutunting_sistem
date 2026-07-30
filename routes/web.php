<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PengukuranController;
use Illuminate\Support\Facades\Route;
use App\Models\Anak;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('landing');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

use App\Http\Controllers\AnakController;
use App\Http\Controllers\Riwayat\RiwayatController;

Route::middleware('auth')->group(function () {
    

    // =========================
    // DATA ANAK
    // =========================
    Route::resource('anaks', AnakController::class);

    // =========================
    // RIWAYAT
    // =========================
     Route::get('/riwayat', [RiwayatController::class, 'semuaRiwayat'])
        ->name('riwayat.semua');

    Route::get('/anaks/{id}/riwayat', [RiwayatController::class, 'index'])
        ->name('riwayat.index');

     // =========================
    // PANDUAN
    // =========================
    Route::view('/panduan', 'panduan.panduan')
    ->name('panduan');

    // =========================
    // PROFILE
    // =========================
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // =========================
    // PENGUKURAN
    // =========================

    Route::get('/pengukuran/create', [PengukuranController::class, 'create'])
        ->name('pengukurans.create');


    Route::post('/pengukuran', [PengukuranController::class, 'store'])
        ->name('pengukurans.store');

        // =========================
        // EXPORT EXCEL
        // =========================
    Route::get('/pengukurans/export/excel', [PengukuranController::class, 'exportExcel'])
        ->name('pengukurans.export');

        
    Route::get('/pengukurans/{id}', [PengukuranController::class, 'show'])
        ->name('pengukurans.show');

});


require __DIR__.'/auth.php';
