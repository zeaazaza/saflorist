<?php

use Illuminate\Support\Facades\Route;

#anggota 2: custom
use App\Http\Controllers\CustomOrderController;
use App\Http\Controllers\CheckoutController;

Route::get('/', function () {
    return view('welcome');
});

#anggota2: request custom
Route::get('/custom', [CustomOrderController::class, 'create'])->name('custom.create');
Route::post('/custom', [CustomOrderController::class, 'store'])->name('custom.store');
Route::get('/orders/{order}', [CustomOrderController::class, 'show'])->name('orders.show');
#anggota2: checkout
Route::get('/checkout/{order}', [CheckoutController::class, 'show'])->name('checkout.show');
Route::post('/checkout/{order}', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/checkout/{order}/success', [CheckoutController::class, 'success'])->name('checkout.success');