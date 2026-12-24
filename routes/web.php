<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

Route::middleware('guest')->group(function () {
    Route::view('/daftar', 'auth.register')->name('register');
    Route::view('/masuk', 'auth.login')->name('login');

    // Batas per IP, untuk percobaan yang berganti-ganti email.
    Route::middleware('throttle:20,1')->group(function () {
        Route::post('/daftar', [AuthController::class, 'register']);
        Route::post('/masuk', [AuthController::class, 'login']);
    });
});

Route::post('/keluar', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'can:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::view('/', 'admin.dashboard')->name('dashboard');
});
