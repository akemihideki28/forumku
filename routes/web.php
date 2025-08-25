<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {
    // Route dashboard asli
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    
    // Route forum baru yang kita buat
    Route::get('/forum', function () {
        return view('forums.index');
    })->name('forum');

    // Route profil (bawaan Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Kategori
Route::get('/categories', function () {
    return view('categories.index');
})->name('categories.index');

// Notifikasi
Route::get('/notifications', function () {
    return view('notifications.index');
})->name('notifications.index');


require __DIR__.'/auth.php';