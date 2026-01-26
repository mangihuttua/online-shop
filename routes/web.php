<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\HomeController;

Route::get('/', [ProductController::class, 'listproducts']);

Route::get('/product/create', [ProductController::class, 'create'])
            ->name('product.create');
Route::post('/product/store', [ProductController::class, 'store'])
            ->name('product.store');
Route::get('/product/edit/{id}', [ProductController::class, 'edit'])
        ->name('product.edit');
Route::post('/product/update/{id}', [ProductController::class, 'update'])
            ->name('product.update');
Route::get('/product/delete/{id}', [ProductController::class, 'delete'])
            ->name('product.delete');
Route::get('/product', [ProductController::class, 'listproducts']);
Route::get('/product/{id}', [ProductController::class, 'detailproduct']); 


Auth::routes();
Route::get('/home', [HomeController::class, 'index'])
            ->name('home');
Route::post('/logout', [HomeController::class, 'logout'])
            ->name('logout');
