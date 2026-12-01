<?php

// use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\AuthController;
// use App\Http\Controllers\TesBayarController;
// use App\Http\Controllers\PaymentNotificationController;

// #anggota 2
// use App\Http\Controllers\CustomOrderController;
// use App\Http\Controllers\CheckoutController;
// use App\Http\Controllers\OrderHistoryController;
// use App\Http\Controllers\ProfileController;
// use App\Http\Controllers\PackageController;

#angggota 3
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\TrackingController;

// #anggota 4
// use App\Http\Controllers\Admin\DashboardController;
// use App\Http\Controllers\Admin\MaterialController;
// use App\Http\Controllers\Admin\StockMovementController;



// Route::get('/', function () {
//     return redirect()->route('packages.index');
// })->name('home');

// #anggota 1: login dan register (hanya untuk yang belum login)
// Route::middleware('guest')->group(function () {
//     Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
//     Route::post('/masuk', [AuthController::class, 'login'])->middleware('throttle:8,1');

//     Route::get('/daftar', [AuthController::class, 'showRegistrationForm'])->name('register');
//     Route::post('/daftar', [AuthController::class, 'register']);
// });

// #anggota 5: pembayaran
// Route::get('/tes-bayar', [TesBayarController::class, 'index']);
// Route::post('/payment/notification', [PaymentNotificationController::class, 'handle']);

// #anggota 2: request custom
// Route::get('/custom', [CustomOrderController::class, 'create'])->name('custom.create');
// Route::post('/custom', [CustomOrderController::class, 'store'])->name('custom.store');

// #anggota 2: checkout
// Route::get('/checkout/{order}', [CheckoutController::class, 'show'])->name('checkout.show');
// Route::post('/checkout/{order}', [CheckoutController::class, 'store'])->name('checkout.store');
// Route::get('/checkout/{order}/success', [CheckoutController::class, 'success'])->name('checkout.success');

// #anggota 2: riwayat & profil
// Route::get('/orders', [OrderHistoryController::class, 'index'])->name('orders.index');
// Route::get('/orders/{order}', [CustomOrderController::class, 'show'])->name('orders.show');
// Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
// Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
// #anggota 2: logout, request custom, checkout, riwayat, profil (wajib login)
// Route::middleware('auth')->group(function () {
//     Route::post('/keluar', [AuthController::class, 'logout'])->name('logout');

//     Route::get('/custom', [CustomOrderController::class, 'create'])->name('custom.create');
//     Route::post('/custom', [CustomOrderController::class, 'store'])->name('custom.store');

//     Route::get('/checkout/{order}', [CheckoutController::class, 'show'])->name('checkout.show');
//     Route::post('/checkout/{order}', [CheckoutController::class, 'store'])->name('checkout.store');
//     Route::get('/checkout/{order}/success', [CheckoutController::class, 'success'])->name('checkout.success');

//     Route::get('/orders', [OrderHistoryController::class, 'index'])->name('orders.index');
//     Route::get('/orders/{order}', [CustomOrderController::class, 'show'])->name('orders.show');
//     Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
//     Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
// });

// #anggota 4: stok bahan, mutasi stok, dashboard, ekspor
// Route::prefix('admin')->name('admin.')->group(function () {
//     Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

//     Route::get('materials/export', [MaterialController::class, 'export'])->name('materials.export');
//     Route::get('materials/export-pdf', [MaterialController::class, 'exportPdf'])->name('materials.export-pdf');
//     Route::resource('materials', MaterialController::class)->except('show');

//     Route::get('stock', [StockMovementController::class, 'index'])->name('stock.index');
//     Route::get('stock/create', [StockMovementController::class, 'create'])->name('stock.create');
//     Route::post('stock', [StockMovementController::class, 'store'])->name('stock.store');
//     Route::get('stock/export', [StockMovementController::class, 'export'])->name('stock.export');
//     Route::get('stock/export-pdf', [StockMovementController::class, 'exportPdf'])->name('stock.export-pdf');
// });

// #anggota 2: paket contoh (publik)
// Route::get('/paket', [PackageController::class, 'index'])->name('packages.index');
// Route::get('/paket/{package}', [PackageController::class, 'show'])->name('packages.show');

require __DIR__.'/orders.php';

// enter konflik