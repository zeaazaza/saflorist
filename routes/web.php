<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TesBayarController;
use App\Http\Controllers\PaymentNotificationController;

#anggota 2: custom
use App\Http\Controllers\CustomOrderController;
#anggota 2: checkout
use App\Http\Controllers\CheckoutController;
#anggota 2: riwayat dan profile
use App\Http\Controllers\OrderHistoryController;
use App\Http\Controllers\ProfileController;

#anggota 2: custom
use App\Http\Controllers\CustomOrderController;
#anggota 2: checkout
use App\Http\Controllers\CheckoutController;
#anggota 2: riwayat dan profile
use App\Http\Controllers\OrderHistoryController;
use App\Http\Controllers\ProfileController;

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
#anggota2: riwayat & profil
Route::get('/orders', [OrderHistoryController::class, 'index'])->name('orders.index');
Route::get('/orders/{order}', [CustomOrderController::class, 'show'])->name('orders.show');
Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
