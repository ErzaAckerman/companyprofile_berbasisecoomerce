<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use Illuminate\Support\Facades\Route;
// 💳 Checkout
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PaymentCallbackController;

// 🏠 Halaman utama (user)
Route::get('/', [ProductController::class, 'index'])->name('products.index');
Route::get('/produk/{id}', [ProductController::class, 'show'])->name('produk.show');

// 🛒 Keranjang
Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/update/{id}', [CartController::class, 'updateQty'])->name('cart.update');



Route::post('/payment/callback', [PaymentCallbackController::class, 'handle']);

// 💳 Checkout
Route::middleware('auth')->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.page');
    Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');
    Route::get('/checkout/success/{order}', [CheckoutController::class, 'success'])->name('checkout.success');
});



// 👤 Profil user
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// 🧱 Dashboard user (redirect ke halaman produk)
Route::get('/dashboard', function () {
    return redirect()->route('products.index');
})->name('dashboard');

// 🛠️ ROUTE ADMIN (Hanya admin yang bisa akses)
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
        Route::get('/pesanan', [AdminController::class, 'pesanan'])->name('pesanan');
        Route::resource('products', AdminProductController::class);
    });

// 🔐 Auth (login/register/logout)
require __DIR__ . '/auth.php';
