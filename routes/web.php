<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\VoucherController as AdminVoucherController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Buyer\AddressController;
use App\Http\Controllers\Buyer\CartController;
use App\Http\Controllers\Buyer\CheckoutController;
use App\Http\Controllers\Buyer\OrderController as BuyerOrderController;
use App\Http\Controllers\Buyer\WalletController;
use App\Http\Controllers\Driver\DeliveryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RoleSelectController;
use App\Http\Controllers\Seller\ProductController as SellerProductController;
use App\Http\Controllers\Seller\StoreController;
use App\Http\Controllers\Seller\OrderController as SellerOrderController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public routes (tidak perlu login) — Landing page, katalog, detail produk
|--------------------------------------------------------------------------
*/
Route::get('/', [ProductController::class, 'landing'])->name('landing');
Route::get('/produk', [ProductController::class, 'index'])->name('products.index');
Route::get('/produk/{product:slug}', [ProductController::class, 'show'])->name('products.show');

require __DIR__ . '/auth.php'; // dari Breeze (login, register, dsb)

/*
|--------------------------------------------------------------------------
| Setelah login: wajib pilih role aktif dulu jika akun multi-role
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/pilih-role', [RoleSelectController::class, 'index'])->name('role.select');
    Route::post('/pilih-role', [RoleSelectController::class, 'store'])->name('role.set');
});

/*
|--------------------------------------------------------------------------
| BUYER
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:buyer'])->prefix('buyer')->name('buyer.')->group(function () {
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/{product}', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/cart/{cartItem}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{cartItem}', [CartController::class, 'destroy'])->name('cart.destroy');

    Route::resource('addresses', AddressController::class)->except(['show']);

    Route::get('/wallet', [WalletController::class, 'index'])->name('wallet.index');
    Route::post('/wallet/topup', [WalletController::class, 'topup'])->name('wallet.topup');

    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout/apply-voucher', [CheckoutController::class, 'applyVoucher'])->name('checkout.applyVoucher');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    Route::get('/orders', [BuyerOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [BuyerOrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/review', [BuyerOrderController::class, 'review'])->name('orders.review');
});

/*
|--------------------------------------------------------------------------
| SELLER
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:seller'])->prefix('seller')->name('seller.')->group(function () {
    Route::get('/store', [StoreController::class, 'edit'])->name('store.edit');
    Route::post('/store', [StoreController::class, 'update'])->name('store.update');

    Route::resource('products', SellerProductController::class);

    Route::get('/orders', [SellerOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [SellerOrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}/process', [SellerOrderController::class, 'markProcessing'])->name('orders.process');
});

/*
|--------------------------------------------------------------------------
| DRIVER
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:driver'])->prefix('driver')->name('driver.')->group(function () {
    Route::get('/jobs', [DeliveryController::class, 'available'])->name('jobs.available');
    Route::post('/jobs/{delivery}/take', [DeliveryController::class, 'take'])->name('jobs.take');
    Route::get('/jobs/active', [DeliveryController::class, 'active'])->name('jobs.active');
    Route::post('/jobs/{delivery}/complete', [DeliveryController::class, 'complete'])->name('jobs.complete');
    Route::get('/history', [DeliveryController::class, 'history'])->name('history');
});

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/users', [AdminDashboardController::class, 'users'])->name('users');
    Route::get('/products', [AdminDashboardController::class, 'products'])->name('products');

    Route::resource('vouchers', AdminVoucherController::class);

    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/overdue', [AdminOrderController::class, 'overdue'])->name('orders.overdue');
    Route::post('/orders/{order}/handle-overdue', [AdminOrderController::class, 'handleOverdue'])->name('orders.handleOverdue');
});

/*
|--------------------------------------------------------------------------
| Route bawaan Breeze (dashboard default & profile) — WAJIB ADA
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
