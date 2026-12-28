<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AddressController;
use App\Http\Controllers\Admin;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\Seller;
use App\Http\Middleware\EnsureAdmin;
use App\Http\Middleware\EnsureApprovedSeller;
use Illuminate\Support\Facades\Route;

// Vitrin (herkese açık)
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/urunler', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/kategori/{category:slug}', [CatalogController::class, 'category'])->name('categories.show');
Route::get('/magaza/{slug}', [CatalogController::class, 'store'])->name('stores.show');
Route::get('/urun/{slug}', [ProductController::class, 'show'])->name('products.show');

// Sepet (misafir de kullanabilir)
Route::get('/sepet', [CartController::class, 'index'])->name('cart.index');
Route::patch('/sepet/{item}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/sepet/{item}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/sepet-kupon', [CartController::class, 'applyCoupon'])->middleware('throttle:20,1')->name('cart.coupon.apply');
Route::delete('/sepet-kupon', [CartController::class, 'removeCoupon'])->name('cart.coupon.remove');

// Müşteri
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AccountController::class, 'dashboard'])->name('dashboard');
    Route::get('/hesabim', [AccountController::class, 'index'])->name('account.index');
    Route::get('/bildirimler', [AccountController::class, 'notifications'])->name('notifications.index');

    Route::get('/favorilerim', [FavoriteController::class, 'index'])->name('favorites.index');
    Route::post('/favori/{product}', [FavoriteController::class, 'toggle'])->name('favorites.toggle');

    Route::get('/adreslerim', [AddressController::class, 'index'])->name('addresses.index');
    Route::post('/adreslerim', [AddressController::class, 'store'])->name('addresses.store');
    Route::patch('/adreslerim/{address}', [AddressController::class, 'update'])->name('addresses.update');
    Route::delete('/adreslerim/{address}', [AddressController::class, 'destroy'])->name('addresses.destroy');

    Route::get('/odeme', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/odeme', [CheckoutController::class, 'place'])->middleware('throttle:20,1')->name('checkout.place');
    Route::get('/odeme/basarisiz', [CheckoutController::class, 'failed'])->name('checkout.failed');

    Route::get('/siparislerim', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/siparislerim/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/siparis-iptal/{subOrder}', [OrderController::class, 'cancel'])->name('orders.cancel');
    Route::post('/iade/{item}', [OrderController::class, 'requestReturn'])->name('returns.store');
    Route::post('/yorum/{item}', [OrderController::class, 'review'])->name('reviews.store');

    Route::get('/satici/basvuru', [Seller\ApplicationController::class, 'create'])->name('seller.apply');
    Route::post('/satici/basvuru', [Seller\ApplicationController::class, 'store'])->name('seller.apply.store');
});

// Satıcı paneli (yalnızca onaylı satıcı)
Route::middleware(['auth', EnsureApprovedSeller::class])->prefix('satici')->name('seller.')->group(function () {
    Route::get('/', [Seller\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/magaza', [Seller\DashboardController::class, 'editStore'])->name('store.edit');
    Route::patch('/magaza', [Seller\DashboardController::class, 'updateStore'])->name('store.update');
    Route::resource('urunler', Seller\ProductController::class)->parameters(['urunler' => 'product'])->except('show')->names('products');
    Route::post('/urunler/{product}/durum', [Seller\ProductController::class, 'toggle'])->name('products.toggle');
    Route::get('/siparisler', [Seller\OrderController::class, 'index'])->name('orders.index');
    Route::patch('/siparisler/{subOrder}', [Seller\OrderController::class, 'update'])->name('orders.update');
    Route::get('/iadeler', [Seller\OrderController::class, 'returns'])->name('returns.index');
    Route::patch('/iadeler/{return}', [Seller\OrderController::class, 'resolveReturn'])->name('returns.update');
});

// Yönetim paneli (yalnızca admin)
Route::middleware(['auth', EnsureAdmin::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('index');
    Route::get('/siparisler', [Admin\DashboardController::class, 'orders'])->name('orders');
    Route::get('/siparisler/csv', [Admin\DashboardController::class, 'exportOrders'])->name('orders.export');
    Route::get('/kullanicilar', [Admin\DashboardController::class, 'users'])->name('users');
    Route::get('/hakedisler', [Admin\DashboardController::class, 'payouts'])->name('payouts');
    Route::post('/hakedisler', [Admin\DashboardController::class, 'generatePayouts'])->name('payouts.generate');
    Route::patch('/hakedisler/{payout}', [Admin\DashboardController::class, 'payPayout'])->name('payouts.pay');

    Route::get('/saticilar', [Admin\ApprovalController::class, 'sellers'])->name('sellers');
    Route::patch('/saticilar/{seller}', [Admin\ApprovalController::class, 'decideSeller'])->name('sellers.decide');
    Route::get('/urunler', [Admin\ApprovalController::class, 'products'])->name('products');
    Route::patch('/urunler/{product}', [Admin\ApprovalController::class, 'decideProduct'])->name('products.decide');
    Route::get('/yorumlar', [Admin\ApprovalController::class, 'reviews'])->name('reviews');
    Route::patch('/yorumlar/{review}', [Admin\ApprovalController::class, 'decideReview'])->name('reviews.decide');

    $crud = ['index', 'store', 'update', 'destroy'];
    Route::resource('kategoriler', Admin\CategoryController::class)->parameters(['kategoriler' => 'category'])->only($crud)->names('categories');
    Route::resource('markalar', Admin\BrandController::class)->parameters(['markalar' => 'brand'])->only($crud)->names('brands');
    Route::resource('kuponlar', Admin\CouponController::class)->parameters(['kuponlar' => 'coupon'])->only($crud)->names('coupons');
    Route::resource('bannerlar', Admin\BannerController::class)->parameters(['bannerlar' => 'banner'])->only($crud)->names('banners');
});

// Eski adresler
Route::redirect('/seller', '/satici');

require __DIR__.'/settings.php';
