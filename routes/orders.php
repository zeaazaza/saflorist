<?php
// Tambahkan di routes/web.php:  require __DIR__.'/orders.php';
// Model Order butuh: user(), items(), logs() (hasMany OrderStatusLog, urut terbaru). User butuh: orders().
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\TrackingController;
use Illuminate\Support\Facades\Route;

Route::get('/lacak', [TrackingController::class, 'home'])->name('track.form');
Route::get('/lacak/{code}', [TrackingController::class, 'show'])->name('track.show');

Route::middleware('auth')->group(function () {
    Route::get('/pesanan', [TrackingController::class, 'home'])->name('orders.index');
    Route::patch('/pesanan/{order}/substitusi', [TrackingController::class, 'answerSubstitute'])->name('orders.substitute');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('pesanan', [OrderController::class, 'index'])->name('orders.index');
    Route::get('pesanan/buat', [OrderController::class, 'create'])->name('orders.create');
    Route::post('pesanan', [OrderController::class, 'store'])->name('orders.store');
    Route::get('pesanan/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::patch('pesanan/{order}/status', [OrderController::class, 'status'])->name('orders.status');
    Route::patch('pesanan/{order}/harga', [OrderController::class, 'price'])->name('orders.price');
    Route::post('pesanan/{order}/bayar', [OrderController::class, 'pay'])->name('orders.pay');
    Route::patch('pesanan/{order}/substitusi', [OrderController::class, 'substitute'])->name('orders.suggest');
});
