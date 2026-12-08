<?php

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TesBayarController;
use App\Http\Controllers\PaymentNotificationController;
use App\Http\Controllers\ProductOrderController;
use App\Http\Controllers\MidtransController;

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

#anggota 4 & CRUD Admin
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MaterialController;
use App\Http\Controllers\Admin\StockMovementController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\PackageController as AdminPackageController;
use App\Http\Controllers\Admin\CustomOptionController;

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

#tamu menekan "Beli": diarahkan login dulu, lalu kembali ke detail paket (url.intended)
Route::middleware('auth')->get('/paket/{package}/beli', function (\App\Models\Package $package) {
    return redirect()->route('packages.show', $package);
});

#anggota 4 & CRUD Admin (wajib admin)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('customers', [DashboardController::class, 'customers'])->name('customers.index');

    Route::get('reports', [DashboardController::class, 'reports'])->name('reports.index');
    Route::get('reports/excel', [DashboardController::class, 'exportSalesExcel'])->name('reports.excel');
    Route::get('reports/pdf', [DashboardController::class, 'exportSalesPdf'])->name('reports.pdf');

    Route::get('settings', [DashboardController::class, 'settings'])->name('settings.index');
    Route::put('settings', [DashboardController::class, 'updateSettings'])->name('settings.update');

    Route::resource('categories', CategoryController::class)->except('show');
    Route::resource('products', ProductController::class)->except('show');
    Route::resource('packages', AdminPackageController::class)->except('show');
    Route::resource('custom-options', CustomOptionController::class)->except('show');

    Route::get('materials/export', [MaterialController::class, 'export'])->name('materials.export');
    Route::get('materials/export-pdf', [MaterialController::class, 'exportPdf'])->name('materials.export-pdf');
    Route::resource('materials', MaterialController::class)->except('show');

    Route::get('stock', [StockMovementController::class, 'index'])->name('stock.index');
    Route::get('stock/create', [StockMovementController::class, 'create'])->name('stock.create');
    Route::post('stock', [StockMovementController::class, 'store'])->name('stock.store');
    Route::get('stock/export', [StockMovementController::class, 'export'])->name('stock.export');
    Route::get('stock/export-pdf', [StockMovementController::class, 'exportPdf'])->name('stock.export-pdf');
});

Route::get('/storage/{path}', function (string $path) {
    $base = realpath(storage_path('app/public'));
    $file = realpath($base.'/'.$path);

    abort_unless($file && str_starts_with($file, $base.DIRECTORY_SEPARATOR) && is_file($file), 404);

    return response()->file($file);
})->where('path', '.*');

#anggota 3: kode pesanan, tracking, admin pesanan
require __DIR__.'/orders.php';

#anggota 5: pembayaran
Route::middleware('auth')->get('/bayar/{order}', [TesBayarController::class, 'show'])->name('payment.show');
Route::middleware('auth')->post('/bayar/{order}/token', [TesBayarController::class, 'token'])->name('payment.token');
Route::middleware('auth')->post('/orders/{order}/batal', \App\Http\Controllers\OrderCancelController::class)->name('orders.cancel');
Route::post('/midtrans/notification', [MidtransController::class, 'notification'])
    ->withoutMiddleware([VerifyCsrfToken::class]);