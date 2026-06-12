<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MasterController; // <-- Tambah baris ini agar Laravel tahu lokasi MasterController
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Rute khusus user yang sudah login (Buku & Kategori ditaruh di sini agar aman)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Tambahan rute master buku dan kategori kamu:
    Route::get('/master/buku', [MasterController::class, 'buku'])->name('master.buku');
    Route::get('/master/kategori', [MasterController::class, 'kategori'])->name('master.kategori');
});

require __DIR__.'/auth.php';