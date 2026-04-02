<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\TanggapanController; 
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Dashboard Utama (Bisa diakses semua yang sudah login)
Route::get('/dashboard', [PengaduanController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Route yang butuh Login (Auth)
Route::middleware('auth')->group(function () {
    
    // 1. Fitur Profil (Bawaan Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // 2. Fitur Khusus Masyarakat (Kirim Pengaduan)
    // Hanya user dengan level 'masyarakat' yang bisa lapor
    Route::middleware('role:masyarakat')->group(function () {
        Route::post('/pengaduan/store', [PengaduanController::class, 'store'])->name('pengaduan.store');
    });

    // 3. Fitur Khusus Petugas & Admin (Verifikasi & Tanggapan)
    // PENTING: Tambahkan 'admin' setelah koma agar akun Admin kamu bisa akses
    Route::middleware('role:petugas,admin')->group(function () {
        Route::get('/tanggapan', [TanggapanController::class, 'index'])->name('tanggapan.index');
        Route::get('/tanggapan/{id}', [TanggapanController::class, 'show'])->name('tanggapan.show');
        Route::post('/tanggapan/store', [TanggapanController::class, 'store'])->name('tanggapan.store');
        
        // Opsional: Jika ingin pakai Resource (lebih ringkas)
        // Route::resource('tanggapan', TanggapanController::class);
    });

    // 4. Fitur Eksklusif Admin (Contoh: Cetak Laporan / Kelola User)
    Route::middleware('role:admin')->group(function () {
        // Route::get('/laporan/cetak', [LaporanController::class, 'cetak'])->name('laporan.cetak');
    });
});

require __DIR__.'/auth.php';