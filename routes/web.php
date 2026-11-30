<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TesBayarController;
use App\Http\Controllers\PaymentNotificationController;

#anggota 2: custom
use App\Http\Controllers\CustomOrderController;
use App\Http\Controllers\CheckoutController;

Route::get('/', function () {
    return view('welcome');
});

#anggota 5: pembayaran
Route::get('/tes-bayar', [TesBayarController::class, 'index']);
Route::post('/payment/notification', [PaymentNotificationController::class, 'handle']);
#anggota2: request custom
Route::get('/custom', [CustomOrderController::class, 'create'])->name('custom.create');
Route::post('/custom', [CustomOrderController::class, 'store'])->name('custom.store');
Route::get('/orders/{order}', [CustomOrderController::class, 'show'])->name('orders.show');
#anggota2: checkout
Route::get('/checkout/{order}', [CheckoutController::class, 'show'])->name('checkout.show');
Route::post('/checkout/{order}', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/checkout/{order}/success', [CheckoutController::class, 'success'])->name('checkout.success');
