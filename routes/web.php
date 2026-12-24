<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\BasketController;
use App\Http\Controllers\CooperativeController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CooperativeSetupController;
use App\Http\Controllers\Admin\CooperativeApprovalController;

// Homepage
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Products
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

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Cooperative Setup
Route::middleware(['auth', 'role:cooperative'])->group(function () {

    Route::get('/cooperative/setup', [CooperativeSetupController::class, 'create'])
        ->name('cooperative.setup');

    Route::post('/cooperative/setup', [CooperativeSetupController::class, 'store'])
        ->name('cooperative.setup.store');
});


// Cooperative Pending Approval
Route::get('/pending', function () {
    return view('auth.pending');
})
    ->middleware(['auth', 'role:cooperative'])
    ->name('pending');


// Authenticated Routes

Route::middleware('auth')->group(function () {
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');


    // Shopping Cart
    Route::get('/cart', [CartController::class, 'index'])
        ->name('cart.index');

    Route::post('/cart/products/{product}', [CartController::class, 'addProduct'])
        ->name('cart.products.add');

    Route::post('/cart/baskets/{basket}', [CartController::class, 'addBasket'])
        ->name('cart.baskets.add');

    Route::patch('/cart/{key}', [CartController::class, 'update'])
        ->name('cart.update');

    Route::delete('/cart/{key}', [CartController::class, 'remove'])
        ->name('cart.remove');

    Route::delete('/cart', [CartController::class, 'clear'])
        ->name('cart.clear');


    // Checkout
    Route::get('/checkout', [CheckoutController::class, 'show'])
        ->name('checkout.show');

    Route::post('/checkout/promo', [CheckoutController::class, 'applyPromo'])
        ->name('checkout.promo.apply');

    Route::delete('/checkout/promo', [CheckoutController::class, 'removePromo'])
        ->name('checkout.promo.remove');

    Route::post('/checkout', [CheckoutController::class, 'store'])
        ->name('checkout.store');

    Route::get('/checkout/success/{order}', [CheckoutController::class, 'success'])
        ->name('checkout.success');
});

// Admin - Cooperative Approvals
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/cooperatives', [CooperativeApprovalController::class, 'index'])
            ->name('cooperatives.index');

        Route::patch('/cooperatives/{cooperative}/approve', [CooperativeApprovalController::class, 'approve'])
            ->name('cooperatives.approve');
    });

// Authentication
require __DIR__ . '/auth.php';
