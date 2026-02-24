<?php

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

// Route::get('/product', function () {
//     return view('product');
// });

Route::get('/product', [ProductController::class, 'index'])->name('product.list');
Route::get('/product/create', [ProductController::class, 'create'])->name('product.create');
Route::get('/product/edit/{id}', [ProductController::class, 'edit'])->name('product.edit');
Route::get('/customer', [CustomerController::class, 'customer'])->name('customer.list');    ;
Route::post('/product/store', [ProductController::class, 'store'])->name('product.store');
Route::get('/customer/create', [CustomerController::class, 'create'])->name('customer.create');
Route::post('/customer/store', [CustomerController::class, 'store'])->name('customer.store');

// Route::get('/product/create', function () {
//     return view('create');
// });
// Route::get('/product/edit', function () {
//     return view('edit');
// });
