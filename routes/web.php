<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VinylController;
use App\Http\Controllers\CartController; 
use App\Http\Controllers\OrderController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\ReviewController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// --- Rute Publik untuk Pengunjung ---
Route::get('/', [VinylController::class, 'index'])->name('home');
Route::get('/vinyl/{id}', [VinylController::class, 'show'])->name('vinyl.show');
Route::get('/search', [SearchController::class, 'handle'])->name('search');

// --- Rute untuk Pengguna yang Sudah Login ya ini!---
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/my-orders', [ProfileController::class, 'orderHistory'])->name('profile.orders');
// Route buat Keranjang 
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{vinyl}', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/cart/update/{cartItem}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/remove/{cartItem}', [CartController::class, 'remove'])->name('cart.remove');
// --- Rute untuk Checkout dan Invoice ---
    Route::post('/checkout', [OrderController::class, 'store'])->name('checkout.store');
    Route::get('/invoice/{order}', [OrderController::class, 'show'])->name('invoice.show');
    Route::post('/reviews/{vinyl}', [ReviewController::class, 'store'])->name('reviews.store');
});

// --- Rute Otentikasi Bawaan Laravel ---
require __DIR__.'/auth.php';