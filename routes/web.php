<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TesBayarController;
use App\Http\Controllers\PaymentNotificationController;
use App\Http\Controllers\ProductOrderController;

#anggota 2
use App\Http\Controllers\CustomOrderController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderHistoryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\ShopController;

#anggota 3
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\TrackingController;

#anggota 4
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MaterialController;
use App\Http\Controllers\Admin\StockMovementController;

#halaman awal: tamu ke login, admin ke dashboard, pelanggan ke katalog
Route::get('/', function () {
    if (Auth::check()) {
        return Auth::user()->role === 'admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('shop.catalog');
    }
    return redirect()->route('login');
});

#tujuan setelah login (dipakai AuthController lewat route('home')): admin ke dashboard, pelanggan ke katalog
Route::get('/beranda', function () {
    return Auth::check() && Auth::user()->role === 'admin'
        ? redirect()->route('admin.dashboard')
        : redirect()->route('shop.catalog');
})->name('home');

#katalog produk per kategori (ShopController)
Route::get('/catalog', [ShopController::class, 'catalog'])->name('shop.catalog');

#anggota 1: login dan register (hanya untuk yang belum login)
Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login'])->middleware('throttle:8,1');

    Route::get('/daftar', [AuthController::class, 'showRegistrationForm'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register']);
});

#anggota 5: pembayaran
Route::get('/tes-bayar', [TesBayarController::class, 'index']);
Route::post('/payment/notification', [PaymentNotificationController::class, 'handle']);

#anggota 2: logout, request custom, checkout, riwayat, profil (wajib login)
Route::middleware('auth')->group(function () {
    Route::post('/keluar', [AuthController::class, 'logout'])->name('logout');
    Route::post('/paket/{package}/beli', [PackageController::class, 'buy'])->name('packages.buy');

    Route::get('/custom', [CustomOrderController::class, 'create'])->name('custom.create');
    Route::post('/custom', [CustomOrderController::class, 'store'])->name('custom.store');

    Route::get('/catalog/{product:slug}/pesan', [ProductOrderController::class, 'create'])->name('shop.order.create');
    Route::post('/catalog/{product:slug}/pesan', [ProductOrderController::class, 'store'])->name('shop.order.store');

    Route::get('/checkout/{order}', [CheckoutController::class, 'show'])->name('checkout.show');
    Route::post('/checkout/{order}', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/checkout/{order}/success', [CheckoutController::class, 'success'])->name('checkout.success');

    Route::get('/orders', [OrderHistoryController::class, 'index'])->name('history.index');
    Route::get('/orders/{order}', [CustomOrderController::class, 'show'])->name('orders.show');
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

#anggota 2: paket contoh (publik)
Route::get('/paket', [PackageController::class, 'index'])->name('packages.index');
Route::get('/paket/{package}', [PackageController::class, 'show'])->name('packages.show');

#anggota 4: stok bahan, mutasi stok, dashboard, ekspor (wajib admin)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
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

#anggota 3: kode pesanan, tracking, admin pesanan
require __DIR__.'/orders.php';