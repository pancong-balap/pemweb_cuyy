<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/barang/form', function () {
    return view('barang-form');
});

Route::get('/barang/table', function () {
    return view('barang-table');
});

use App\Http\Controllers\BarangController;

Route::get('/', [BarangController::class, 'index']);      // Halaman awal
Route::get('/barang', [BarangController::class, 'index']); 
Route::get('/barang/form', [BarangController::class, 'form']);
Route::post('/barang/store', [BarangController::class, 'store']);
