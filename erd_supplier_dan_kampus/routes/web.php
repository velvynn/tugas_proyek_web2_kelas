<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\MatakuliahController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\KrsController;
use App\Http\Controllers\KampusController;

// ============================================
// HALAMAN UTAMA
// ============================================
Route::get('/', function () {
    return view('welcome');
});

// ============================================
// ROUTE SUPPLIER & PRODUK (erd_supplier)
// ============================================
Route::resource('supplier', SupplierController::class);
Route::resource('produk', ProdukController::class);  

// ============================================
// ROUTE API KAMPUS (JSON)
// ============================================
Route::prefix('api/kampus')->group(function () {
    Route::get('/mahasiswa', [KampusController::class, 'mahasiswa']);
    Route::get('/dosen', [KampusController::class, 'dosen']);
    Route::get('/matakuliah', [KampusController::class, 'matakuliah']);
    Route::get('/jadwal', [KampusController::class, 'jadwal']);
    Route::get('/krs', [KampusController::class, 'krs']);
});

// ============================================
// ROUTE CRUD KAMPUS (kampus_db)
// ============================================
Route::prefix('kampus')->name('kampus.')->group(function () {
    Route::resource('mahasiswa', MahasiswaController::class);
    Route::resource('dosen', DosenController::class);
    Route::resource('matakuliah', MatakuliahController::class);
    Route::resource('jadwal', JadwalController::class);
    Route::resource('krs', KrsController::class);
});