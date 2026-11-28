<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;


Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/shop', [HomeController::class, 'shop'])->name('shop');
Route::get('/shop/{id}', [HomeController::class, 'detail'])->name('shop.detail');
Route::get('/promo', function () {
    return view('user.promo');
})->name('promo');

Route::get('/privacy', function () {
    return view('user.privacy');
})->name('privacy');

// Fitur Cart menggunakan Session (Bisa diakses tanpa login)
Route::post('/cart/add/{id}', [CartController::class, 'addToCart'])->name('cart.add');
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');

// Auth Routes (Login & Sign In sesuai wireframe)
Route::get('/login', [AuthController::class, 'loginPage'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/signin', [AuthController::class, 'signinPage'])->name('signin');
Route::post('/signin', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');



Route::middleware(['auth'])->group(function () {
    Route::get('/checkout', [CartController::class, 'checkout'])->name('checkout');
    Route::post('/payment', [CartController::class, 'processPayment'])->name('payment.process');
});



// Catatan: Middleware ['auth', 'is_admin'] dihapus dulu agar kamu bisa langsung tembak URL di browser
Route::prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('admin.index');
    Route::get('/create', [AdminController::class, 'create'])->name('admin.create');
    Route::post('/store', [AdminController::class, 'store'])->name('admin.store');
    Route::get('/edit/{id}', [AdminController::class, 'edit'])->name('admin.edit');
    Route::put('/update/{id}', [AdminController::class, 'update'])->name('admin.update');
    Route::delete('/delete/{id}', [AdminController::class, 'destroy'])->name('admin.delete'); // Diubah jadi admin.delete biar sinkron dengan HTML-mu
});
