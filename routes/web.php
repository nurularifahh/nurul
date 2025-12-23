<?php

use Illuminate\Support\Facades\Route;

Route::get('/', [\App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/produk/{id}', [
    \App\Http\Controllers\ProdukController::class,
    'detail'
])->name('produk.detail');

// Cart routes
Route::get('/cart', [\App\Http\Controllers\CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [\App\Http\Controllers\CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update', [\App\Http\Controllers\CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove', [\App\Http\Controllers\CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/clear', [\App\Http\Controllers\CartController::class, 'clear'])->name('cart.clear');

// Order routes
Route::get('/checkout', [
    \App\Http\Controllers\OrderController::class,
    'checkout'
])
    ->name('order.checkout');

Route::post(
    '/order',
    [
        \App\Http\Controllers\OrderController::class,
        'store'
    ]
)->name('order.store');
Route::get('/order/success/{id}', [
    \App\Http\Controllers\OrderController::class,
    'success'
])->name('order.success');