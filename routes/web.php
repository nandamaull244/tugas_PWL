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


// Route untuk database erd_supplier
Route::resource('supplier', SupplierController::class);
Route::get('/produk', [ProdukController::class, 'index']);

Route::prefix('api/kampus')->group(function () {
    Route::get('/mahasiswa', [KampusController::class, 'mahasiswa']);
    Route::get('/dosen', [KampusController::class, 'dosen']);
    Route::get('/matakuliah', [KampusController::class, 'matakuliah']);
    Route::get('/jadwal', [KampusController::class, 'jadwal']);
    Route::get('/krs', [KampusController::class, 'krs']);
});

// Route untuk CRUD database kampus_db (dengan nama route yang benar)
Route::prefix('kampus')->name('kampus.')->group(function () {
    // Mahasiswa CRUD
    Route::resource('mahasiswa', MahasiswaController::class);
    
    // Dosen CRUD
    Route::resource('dosen', DosenController::class);
    
    // Matakuliah CRUD
    Route::resource('matakuliah', MatakuliahController::class);
    
    // Jadwal CRUD
    Route::resource('jadwal', JadwalController::class);
    
    // KRS CRUD
    Route::resource('krs', KrsController::class);
});