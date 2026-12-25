<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Buyer;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Farmer;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;

$role = fn (string $roles) => ['auth', RoleMiddleware::class . ':' . $roles];

// Halaman publik
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tentang-kami', [HomeController::class, 'about'])->name('about');
Route::get('/produk', [ProductController::class, 'index'])->name('products.index');
Route::get('/produk/{product:slug}', [ProductController::class, 'show'])->name('products.show');

// Autentikasi
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Semua pengguna yang sudah login
Route::middleware($role('admin,petani,pembeli'))->group(function () {
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/pesanan/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/pesanan/{order}/bukti', [OrderController::class, 'showProof'])->name('orders.proof.show');
});

// Pembeli
Route::middleware($role('pembeli'))->group(function () {
    Route::get('/pembeli', [Buyer\DashboardController::class, 'index'])->name('pembeli.dashboard');
    Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
    Route::post('/keranjang/{product}', [CartController::class, 'store'])->name('cart.store');
    Route::patch('/keranjang/item/{item}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/keranjang/item/{item}', [CartController::class, 'destroy'])->name('cart.destroy');
    Route::get('/checkout', [CheckoutController::class, 'create'])->name('checkout.create');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/pesanan', [OrderController::class, 'index'])->name('orders.index');
    Route::post('/pesanan/{order}/bukti', [OrderController::class, 'uploadProof'])->name('orders.proof');
    Route::patch('/pesanan/{order}/batal', [OrderController::class, 'cancel'])->name('orders.cancel');
    Route::patch('/pesanan/{order}/terima', [OrderController::class, 'complete'])->name('orders.complete');
});

// Petani
Route::middleware($role('petani'))->prefix('petani')->name('petani.')->group(function () {
    Route::get('/', [Farmer\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('produk', Farmer\ProductController::class)->except('show')
        ->parameters(['produk' => 'product'])->names('products');
    Route::get('/pesanan', [Farmer\OrderController::class, 'index'])->name('orders.index');
    Route::patch('/pesanan/{order}', [Farmer\OrderController::class, 'update'])->name('orders.update');
    Route::get('/riwayat', [Farmer\DashboardController::class, 'history'])->name('history');
});

// Admin
Route::middleware($role('admin'))->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('pengguna', Admin\UserController::class)->except('show')
        ->parameters(['pengguna' => 'user'])->names('users');
    Route::resource('kategori', Admin\CategoryController::class)->except('show')
        ->parameters(['kategori' => 'category'])->names('categories');
    Route::resource('produk', Admin\ProductController::class)->only('index', 'edit', 'update', 'destroy')
        ->parameters(['produk' => 'product'])->names('products');
    Route::get('/pesanan', [Admin\OrderController::class, 'index'])->name('orders.index');
    Route::patch('/pesanan/{order}', [Admin\OrderController::class, 'update'])->name('orders.update');
    Route::patch('/pesanan/{order}/verifikasi', [Admin\OrderController::class, 'verifyPayment'])->name('orders.verify');
    Route::get('/laporan', [Admin\ReportController::class, 'index'])->name('report');
    Route::get('/pengaturan', [Admin\SettingController::class, 'edit'])->name('settings.edit');
    Route::put('/pengaturan', [Admin\SettingController::class, 'update'])->name('settings.update');
});
