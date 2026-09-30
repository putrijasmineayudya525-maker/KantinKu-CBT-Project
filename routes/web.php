<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\AuthController;

// Halaman Home Utama
Route::get('/', [MenuController::class, 'index'])->name('home');

// Halaman & Action Khusus Tamu (Belum Login)
Route::middleware('guest')->group(function () {
    Route::get('/login', function () { return view('login'); })->name('login');
    Route::get('/register', function () { return view('register'); })->name('register');

    Route::post('/login', [AuthController::class, 'loginProcess'])->name('login.process');
    Route::post('/register', [AuthController::class, 'registerProcess'])->name('register.process');
});

// Action Logout (Khusus yang sudah Login)
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');