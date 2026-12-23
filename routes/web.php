<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\BasketController;
use App\Http\Controllers\CooperativeController;
use Illuminate\Support\Facades\Route;

// Homepage
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Shop - Products
Route::get('/products', [ProductController::class, 'index'])
    ->name('products.index');

Route::get('/products/{product}', [ProductController::class, 'show'])
    ->name('products.show');

// Gift Baskets
Route::get('/baskets', [BasketController::class, 'index'])
    ->name('baskets.index');

// Cooperatives
Route::get('/cooperatives', [CooperativeController::class, 'index'])
    ->name('cooperatives.index');

Route::get('/cooperatives/{cooperative}', [CooperativeController::class, 'show'])
    ->name('cooperatives.show');

// Customer Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Cooperative Pending Approval
Route::get('/pending', function () {
    return view('auth.pending');
})->middleware('auth')->name('pending');

// Profile
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__.'/auth.php';
