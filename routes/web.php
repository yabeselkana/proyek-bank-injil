<?php

use App\Http\Controllers\PortalController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\SiteController;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Support\Facades\Route;

Route::get('/merchandise', [ShopController::class, 'index'])->name('shop.index');
Route::get('/merchandise/{slug}', [ShopController::class, 'product'])->name('shop.product');
Route::get('/keranjang', [ShopController::class, 'cart'])->name('shop.cart');
Route::post('/keranjang', [ShopController::class, 'add'])->middleware('throttle:60,1')->name('shop.cart.add');
Route::patch('/keranjang/{variant}', [ShopController::class, 'update'])->name('shop.cart.update');
Route::delete('/keranjang/{variant}', [ShopController::class, 'remove'])->name('shop.cart.remove');
Route::get('/checkout', [ShopController::class, 'checkout'])->name('shop.checkout');
Route::post('/checkout', [ShopController::class, 'place'])->middleware('throttle:10,1')->block(10, 10)->name('shop.place');
Route::get('/pesanan/{token}', [ShopController::class, 'order'])->where('token', '[A-Za-z0-9]{64}')->name('shop.order');
Route::post('/pesanan/{token}/konfirmasi', [ShopController::class, 'confirmTransfer'])->middleware('throttle:5,1')->name('shop.confirm-transfer');
Route::post('/pesanan/{token}/bayar', [ShopController::class, 'pay'])->middleware('throttle:5,1')->name('shop.pay');
Route::post('/pesanan/{token}/periksa', [ShopController::class, 'sync'])->middleware('throttle:10,1')->name('shop.sync');
Route::post('/pembayaran/midtrans/notifikasi', [ShopController::class, 'notification'])
    ->withoutMiddleware([PreventRequestForgery::class])->middleware('throttle:120,1')->name('shop.webhook');

Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/blog', [SiteController::class, 'blog'])->name('blog');
Route::get('/blog/{slug}', [SiteController::class, 'article'])->name('article');
Route::get('/jadwal', [SiteController::class, 'schedule'])->name('schedule');
Route::post('/hubungi', [SiteController::class, 'submit'])->middleware('throttle:5,1')->name('contact.submit');
Route::middleware('guest')->group(function () {
    Route::get('/masuk', [PortalController::class, 'login'])->name('login');
    Route::post('/masuk', [PortalController::class, 'authenticate'])->middleware('throttle:6,1');
});
Route::middleware('auth')->group(function () {
    Route::get('/peserta', [PortalController::class, 'index'])->name('portal');
    Route::get('/peserta/materi/{lesson}', [PortalController::class, 'lesson'])->name('portal.lesson');
    Route::get('/peserta/materi/{lesson}/unduh', [PortalController::class, 'download'])->name('portal.download');
    Route::post('/keluar', [PortalController::class, 'logout'])->name('logout');
});
Route::get('/{slug}', [SiteController::class, 'page'])->where('slug', '(?!admin$|storage$|build$|livewire$|up$)[a-z0-9]+(?:-[a-z0-9]+)*')->name('page');
