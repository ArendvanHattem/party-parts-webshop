<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

// Homepagina laat producten zien
Route::get('/', [ProductController::class, 'index']);

// Product routes
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');