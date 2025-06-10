<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VinylController; // Pastikan ini di-import

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Rute untuk Halaman Utama (Landing Page)
Route::get('/', [VinylController::class, 'index'])->name('home');

// Rute untuk Halaman Detail Produk - INI YANG HILANG
Route::get('/vinyl/{id}', [VinylController::class, 'show'])->name('vinyl.show');

// Rute Bawaan Laravel Breeze untuk Pengguna yang Login
Route::middleware('auth')->group(function () {
    // Anda bisa membuat rute dashboard di sini jika perlu, contoh:
    // Route::get('/dashboard', function () {
    //     return view('dashboard');
    // })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';