<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerController;

Route::get('/', [CustomerController::class, 'index'])->name('menu');

Route::post('/cart/add/{menu}', [CustomerController::class, 'addToCart']);
Route::post('/cart/decrease/{menu}', [CustomerController::class, 'decreaseCart']);
Route::get('/cart', [CustomerController::class, 'cart']);

Route::post('/checkout', [CustomerController::class, 'checkout'])
    ->name('checkout');

Route::get('/receipt/{order}', [CustomerController::class, 'receipt'])
    ->name('receipt');