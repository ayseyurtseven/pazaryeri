<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\CatalogController;
use App\Http\Middleware\AuthenticateApiToken;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('api.v1.')->middleware('throttle:api')->group(function () {
    Route::get('/products', [CatalogController::class, 'products'])->name('products.index');
    Route::get('/products/{slug}', [CatalogController::class, 'product'])->name('products.show');
    Route::get('/categories', [CatalogController::class, 'categories'])->name('categories.index');
    Route::post('/auth/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login');

    Route::middleware(AuthenticateApiToken::class)->group(function () {
        Route::get('/auth/me', [AuthController::class, 'me'])->name('me');
        Route::post('/auth/logout', [AuthController::class, 'logout'])->name('logout');

        Route::get('/cart', [CartController::class, 'show'])->name('cart.show');
        Route::post('/cart', [CartController::class, 'add'])->name('cart.add');
        Route::patch('/cart/{item}', [CartController::class, 'update'])->name('cart.update');
        Route::delete('/cart/{item}', [CartController::class, 'remove'])->name('cart.remove');

        Route::get('/orders', [CartController::class, 'orders'])->name('orders.index');
        Route::get('/orders/{order}', [CartController::class, 'order'])->name('orders.show');
    });
});
