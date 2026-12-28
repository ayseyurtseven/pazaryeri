<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SellerProductController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\SellerDashboardController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/urun/{slug}', [ProductController::class, 'show'])->name('products.show');

Route::middleware('auth')->group(function () {
    Route::get('/sepet', [CartController::class, 'index'])->name('cart.index');
    Route::post('/sepet/ekle/{product}', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/sepet/guncelle/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/sepet/sil/{id}', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/favori/{product}', [CartController::class, 'toggleFavorite'])->name('favorites.toggle');
    Route::get('/favorilerim', [CartController::class, 'favorites'])->name('favorites.index');

    Route::get('/odeme', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/odeme', [CheckoutController::class, 'place'])->name('checkout.place');
    Route::get('/siparislerim', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/siparislerim/{id}', [OrderController::class, 'show'])->name('orders.show');

    Route::get('/dashboard', function () {
        return match (auth()->user()->role) {
            'admin' => redirect()->route('admin.index'),
            'seller' => redirect()->route('seller.dashboard'),
            default => redirect()->route('orders.index'),
        };
    })->name('dashboard');

    Route::prefix('seller')->name('seller.')->group(function () {
        Route::get('/', [SellerDashboardController::class, 'index'])->name('dashboard');
        Route::get('/products/create', [SellerProductController::class, 'create'])->name('products.create');
        Route::post('/products', [SellerProductController::class, 'store'])->name('products.store');
    });

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('index');
        Route::post('/products/{id}/approve', [AdminController::class, 'approve'])->name('products.approve');
        Route::post('/products/{id}/reject', [AdminController::class, 'reject'])->name('products.reject');
    });
});

require __DIR__.'/settings.php';
