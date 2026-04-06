<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;

// Public routes
Route::get('/', [ProductController::class, 'index'])->name('home');
Route::get('/product/{slug}', [ProductController::class, 'show'])->name('product.show');
Route::get('/search', [ProductController::class, 'search'])->name('search');

// Category route
Route::get('/category/{slug}', [ProductController::class, 'category'])->name('category');

// Shortcut routes for main categories
Route::get('/men', [ProductController::class, 'category'])->defaults('slug', 'men')->name('men');
Route::get('/women', [ProductController::class, 'category'])->defaults('slug', 'women')->name('women');
Route::get('/kids', [ProductController::class, 'category'])->defaults('slug', 'kids')->name('kids');
Route::get('/sale', [ProductController::class, 'category'])->defaults('slug', 'sale')->name('sale');

// Cart routes (auth required)
Route::middleware('auth')->group(function () {
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/cart/update/{item}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/remove/{item}', [CartController::class, 'remove'])->name('cart.remove');

    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/order-confirmation/{order}', [CheckoutController::class, 'confirmation'])->name('checkout.confirmation');
});

// Breeze default routes (login, register, dashboard)
require __DIR__.'/auth.php';
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('products', App\Http\Controllers\Admin\ProductController::class);
    Route::get('orders', [App\Http\Controllers\Admin\OrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [App\Http\Controllers\Admin\OrderController::class, 'show'])->name('orders.show');
});
Route::get('/test-admin', function () {
    return auth()->user() ? 'Logged in as ' . auth()->user()->name : 'Not logged in';
})->middleware('auth');

Route::get('/test-admin-middleware', function () {
    return 'You are admin';
})->middleware(['auth', 'admin']);
Route::post('/favourite/toggle/{product}', [FavouriteController::class, 'toggle'])->name('favourite.toggle');
Route::get('/test-auth', function () {
    return response()->json(['user' => auth()->user() ? auth()->user()->name : 'guest']);
})->middleware('auth');
Route::post('/favourite/toggle/{product}', [FavouriteController::class, 'toggle'])->name('favourite.toggle');
Route::get('/test-fav', function () {
    return '<form method="POST" action="/favourite/toggle/1">' . csrf_field() . '<button type="submit">Test Fav</button></form>';
});
Route::post('/favourite/toggle/{product}', [FavouriteController::class, 'toggle'])->name('favourite.toggle');