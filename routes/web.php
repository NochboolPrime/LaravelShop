<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\{
    HomeController, CatalogController, CartController, CheckoutController, PageController, BlogController
};

Route::get('/', [HomeController::class, 'index'])->name('home');

// Каталог + фильтры
Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/catalog/{product:slug}', [CatalogController::class, 'show'])->name('catalog.show');
Route::get('/category/{category:slug}', [CatalogController::class, 'byCategory'])->name('catalog.category');
Route::get('/brand/{brand:slug}', [CatalogController::class, 'byBrand'])->name('catalog.brand');

// Корзина
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
Route::patch('/cart/update/{item}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove/{item}', [CartController::class, 'remove'])->name('cart.remove');
Route::delete('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

// Оформление заказа
Route::middleware('auth')->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
});

// Страницы
Route::get('/pages/{page:slug}', [PageController::class, 'show'])->name('pages.show');

// Блог
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{post:slug}', [BlogController::class, 'show'])->name('blog.show');

require __DIR__.'/auth.php';
