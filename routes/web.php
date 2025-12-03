<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Paw1462300184controllerController;

Route::get('/', function () {
    return view('welcome');
});

// --- Halaman Tampilan Admin (View) ---
Route::get('/admin', [Paw1462300184controllerController::class, 'adminIndex']);
Route::get('/admin/add', [Paw1462300184controllerController::class, 'adminAdd']); // Menampilkan Form Tambah
Route::get('/admin/edit/{id}', [Paw1462300184controllerController::class, 'adminEdit']); // Menampilkan Form Edit

// --- Halaman Tampilan Public (View) ---
Route::get('/home', [Paw1462300184controllerController::class, 'adminHome']);
Route::get('/destination', [Paw1462300184controllerController::class, 'adminDestination']);
Route::get('/about', [Paw1462300184controllerController::class, 'adminAbout']);

// --- Proses Eksekusi Data (Action) ---

// PENTING: Ubah GET jadi POST karena form menggunakan upload file (gambar)
Route::post('/add', [Paw1462300184controllerController::class, 'AddAdmin']); 

// PENTING: Ubah GET jadi POST untuk proses update data
Route::post('/edit', [Paw1462300184controllerController::class, 'EditAdmin']); 

// Delete tetap GET (karena dipanggil via link <a>)
Route::get('/delete/{id}', [Paw1462300184controllerController::class, 'DeleteAdmin']);