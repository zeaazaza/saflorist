<?php

use Illuminate\Support\Facades\Route;

#anggota 2: custom
use App\Http\Controllers\CustomOrderController;

Route::get('/', function () {
    return view('welcome');
});

#anggota2: request custom
Route::get('/custom', [CustomOrderController::class, 'create'])->name('custom.create');
Route::post('/custom', [CustomOrderController::class, 'store'])->name('custom.store');
Route::get('/orders/{order}', [CustomOrderController::class, 'show'])->name('orders.show');