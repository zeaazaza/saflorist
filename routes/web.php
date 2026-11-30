<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TesBayarController;
use App\Http\Controllers\PaymentNotificationController;

Route::get('/', function () {
    return view('welcome');
});

#anggota 5: pembayaran
Route::get('/tes-bayar', [TesBayarController::class, 'index']);
Route::post('/payment/notification', [PaymentNotificationController::class, 'handle']);