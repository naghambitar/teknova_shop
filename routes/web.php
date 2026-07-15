<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ResourceController;
Route::get('/', function () {
    return view('welcome');
});

Route::get('/create', [ProductControll::class,'create'] );
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
Route::post('/products', [ProductController::class, 'store'])->name('products.store');
Route::get('/products/{id}', [ProductController::class, 'edit'])->name('products.edit');
Route::put('/products/{id}', [ProductController::class, 'update'])->name('products.update');