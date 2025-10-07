<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\{
    DashboardController, CategoryController, BrandController, ProductController,
    OrderController, UserController, PageAdminController, BlogAdminController
};

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('categories', CategoryController::class);
    Route::resource('brands', BrandController::class);
    Route::resource('products', ProductController::class);
    Route::resource('pages', PageAdminController::class)->parameters(['pages' => 'page']);
    Route::resource('blog', BlogAdminController::class)->parameters(['blog' => 'post']);
    Route::resource('users', UserController::class)->only(['index','show','destroy']);

    Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::patch('orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');
});
