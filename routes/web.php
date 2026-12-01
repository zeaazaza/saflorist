<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    // PERBAIKAN: Gunakan method 'showLogin' (pastikan ini ada di AuthController)
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login'])->middleware('throttle:8,1');
    
    // PERBAIKAN: Gunakan method 'showRegistrationForm' (sesuai AuthController Anda)
    Route::get('/daftar', [AuthController::class, 'showRegistrationForm'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register']);
});
