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
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\AddressController;
use App\Http\Controllers\SellerOrderController;
use App\Http\Controllers\AfterSalesController;
use App\Http\Controllers\Api\V1Controller;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/urunler', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/magaza/{slug}', [CatalogController::class, 'store'])->name('stores.show');
Route::get('/urun/{slug}', [ProductController::class, 'show'])->name('products.show');

Route::prefix('api/v1')->name('api.v1.')->group(function () {
    Route::get('/products', [V1Controller::class, 'products']);
    Route::get('/categories', [V1Controller::class, 'categories']);
    Route::post('/auth/login', [V1Controller::class, 'login'])->middleware('throttle:10,1');
    Route::middleware(\App\Http\Middleware\AuthenticateApiToken::class)->group(function () {
        Route::get('/auth/me', [V1Controller::class, 'me']);
        Route::get('/orders', [V1Controller::class, 'orders']);
    });
});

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
    Route::get('/adreslerim', [AddressController::class, 'index'])->name('addresses.index');
    Route::post('/adreslerim', [AddressController::class, 'store'])->name('addresses.store');
    Route::patch('/adreslerim/{address}', [AddressController::class, 'update'])->name('addresses.update');
    Route::delete('/adreslerim/{address}', [AddressController::class, 'destroy'])->name('addresses.destroy');
    Route::post('/iade/{itemId}', [AfterSalesController::class, 'returnRequest'])->name('returns.store');
    Route::post('/yorum/{itemId}', [AfterSalesController::class, 'review'])->name('reviews.store');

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
        Route::get('/orders', [SellerOrderController::class, 'index'])->name('orders.index');
        Route::patch('/orders/{id}', [SellerOrderController::class, 'update'])->name('orders.update');
    });

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('index');
        Route::post('/products/{id}/approve', [AdminController::class, 'approve'])->name('products.approve');
        Route::post('/products/{id}/reject', [AdminController::class, 'reject'])->name('products.reject');
        Route::get('/reports', [AdminController::class, 'reports'])->name('reports');
        Route::get('/orders/export', [AdminController::class, 'exportOrders'])->name('orders.export');
        Route::post('/reviews/{id}/approve', [AdminController::class, 'approveReview'])->name('reviews.approve');
    });
});

require __DIR__.'/settings.php';
