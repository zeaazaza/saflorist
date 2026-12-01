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

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MaterialController;
use App\Http\Controllers\Admin\StockMovementController;
#anggota 2: paket contoh
use App\Http\Controllers\PackageController;

Route::get('/', function () {
    return view('welcome');
});

#anggota 5: pembayaran
Route::get('/tes-bayar', [TesBayarController::class, 'index']);
Route::post('/payment/notification', [PaymentNotificationController::class, 'handle']);

#anggota2: request custom
Route::get('/custom', [CustomOrderController::class, 'create'])->name('custom.create');
Route::post('/custom', [CustomOrderController::class, 'store'])->name('custom.store');

#anggota2: checkout
Route::get('/checkout/{order}', [CheckoutController::class, 'show'])->name('checkout.show');
Route::post('/checkout/{order}', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/checkout/{order}/success', [CheckoutController::class, 'success'])->name('checkout.success');

#anggota2: riwayat & profil
Route::get('/orders', [OrderHistoryController::class, 'index'])->name('orders.index');
Route::get('/orders/{order}', [CustomOrderController::class, 'show'])->name('orders.show');
Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
feature/route-admin-stok
Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');


#anggota 4: stok bahan, mutasi stok, dashboard, ekspor
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('materials/export', [MaterialController::class, 'export'])->name('materials.export');
    Route::get('materials/export-pdf', [MaterialController::class, 'exportPdf'])->name('materials.export-pdf');
    Route::resource('materials', MaterialController::class)->except('show');

    Route::get('stock', [StockMovementController::class, 'index'])->name('stock.index');
    Route::get('stock/create', [StockMovementController::class, 'create'])->name('stock.create');
    Route::post('stock', [StockMovementController::class, 'store'])->name('stock.store');
    Route::get('stock/export', [StockMovementController::class, 'export'])->name('stock.export');
    Route::get('stock/export-pdf', [StockMovementController::class, 'exportPdf'])->name('stock.export-pdf');
});

#anggota2: paket contoh
Route::get('/paket', [PackageController::class, 'index'])->name('packages.index');
Route::get('/paket/{package}', [PackageController::class, 'show'])->name('packages.show');
 main
