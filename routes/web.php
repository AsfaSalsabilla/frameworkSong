<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SongController;

Route::get('/', function () {
    return view('index');
});

Route::resource('songs', SongController::class);

Route::get('/index', [SongController::class, 'index']); 

// Menampilkan form tambah buku (pakai method create di BukuController)
Route::get('/add_song', [SongController::class, 'create']); 

// Menyimpan data buku dari form ke database (pakai method store di BukuController)
Route::post('/save_song', [SongController::class, 'store']);

// Edit buku
Route::get('/song/{id}/edit', [SongController::class, 'edit']);

// Update buku
Route::put('/song/{id}', [SongController::class, 'update']);

// Hapus buku
Route::delete('/song/{id}', [SongController::class, 'destroy']);
