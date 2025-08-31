<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicProductController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;

Route::get('/', [PublicProductController::class, 'index'])->name('home');
Route::get('/p/{product}', [PublicProductController::class, 'show'])->name('products.show');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('products', AdminProductController::class)->except(['show']);
});
