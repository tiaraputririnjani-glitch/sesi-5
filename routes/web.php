<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InfoController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\BukuController; // <--- SELESAI: Tambahkan titik koma di sini

Route::get('/halo', [InfoController::class, 'halo']);
Route::get('/ikmi', [InfoController::class, 'kampus']);
Route::get('/dosen', [InfoController::class, 'dosen']);

// Rute dengan 2 parameter sesuai Tugas Eksperimen 5c [cite: 194, 195]
Route::get('/mahasiswa/{nama}/{nim}', [InfoController::class, 'detailMahasiswa']);

// Resource Route untuk Modul 5d dan Quiz [cite: 219, 257]
Route::resource('produk', ProdukController::class);
Route::resource('kategori', KategoriController::class);
Route::resource('koleksi', BukuController::class);