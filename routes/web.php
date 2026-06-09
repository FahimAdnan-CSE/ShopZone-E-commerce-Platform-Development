<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SubcategoryController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/category/{categorySlug}', [HomeController::class, 'byCategory'])->name('category.show');
Route::get('/subcategory/{subcategorySlug}', [HomeController::class, 'bySubcategory'])->name('subcategory.show');
Route::get('/product/{productSlug}', [HomeController::class, 'productDetail'])->name('product.show');

Route::get('/ajax/subcategories', [ProductController::class, 'getSubcategories'])->name('ajax.subcategories');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [HomeController::class, 'adminDashboard'])->name('dashboard');
    Route::resource('categories', CategoryController::class)->except(['show']);
    Route::resource('subcategories', SubcategoryController::class)->except(['show']);
    Route::resource('products', ProductController::class)->except(['show']);
});
