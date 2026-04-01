<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Auth;

// 1. Sistem Login & Register
Auth::routes();

// 2. Kunci semua halaman inventaris
Route::middleware(['auth'])->group(function () {
    
    // Dashboard Utama
    Route::get('/', [ProductController::class, 'index'])->name('home');
    
    // Fitur Produk
    Route::get('/add', [ProductController::class, 'create']);
    Route::post('/store', [ProductController::class, 'store']);
    Route::get('/edit/{id}', [ProductController::class, 'edit']);
    Route::put('/update/{id}', [ProductController::class, 'update']);
    Route::delete('/product/{id}', [ProductController::class, 'destroy']);
    
    // Fitur Penjualan & Laporan
    Route::get('/sell/{id}', [ProductController::class, 'sell']);
    Route::post('/sell/{id}', [ProductController::class, 'storeSell']);
    Route::get('/laporan', [ProductController::class, 'laporan']);
});

// Tambahan: Redirect jika user mencoba akses /home bawaan Laravel UI
Route::get('/home', function() {
    return redirect('/');
});
