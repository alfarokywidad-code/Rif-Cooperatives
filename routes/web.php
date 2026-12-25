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
use App\Http\Controllers\Cooperative\ProductManagementController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Cooperative\OrderManagementController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\LabelController;
use App\Http\Controllers\Cooperative\CooperativeProfileController;
use App\Http\Controllers\Cooperative\BasketManagementController;
use App\Http\Controllers\ReviewController;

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

// Cooperative Product Management
Route::middleware(['auth', 'role:cooperative', 'cooperative.approved'])
    ->prefix('cooperative')
    ->name('cooperative.')
    ->group(function () {

        // Cooperative Profile
        Route::get('/profile', [CooperativeProfileController::class, 'edit'])
            ->name('profile.edit');

        Route::put('/profile', [CooperativeProfileController::class, 'update'])
            ->name('profile.update');

        Route::get('/products', [ProductManagementController::class, 'index'])
            ->name('products.index');

        Route::get('/products/create', [ProductManagementController::class, 'create'])
            ->name('products.create');

        Route::post('/products', [ProductManagementController::class, 'store'])
            ->name('products.store');

        Route::get('/products/{product}/edit', [ProductManagementController::class, 'edit'])
            ->name('products.edit');

        Route::put('/products/{product}', [ProductManagementController::class, 'update'])
            ->name('products.update');

        Route::delete('/products/{product}', [ProductManagementController::class, 'destroy'])
            ->name('products.destroy');

        // Gift Basket Management
        Route::get('/baskets', [BasketManagementController::class, 'index'])
            ->name('baskets.index');

        Route::get('/baskets/create', [BasketManagementController::class, 'create'])
            ->name('baskets.create');

        Route::post('/baskets', [BasketManagementController::class, 'store'])
            ->name('baskets.store');

        Route::get('/baskets/{basket}/edit', [BasketManagementController::class, 'edit'])
            ->name('baskets.edit');

        Route::put('/baskets/{basket}', [BasketManagementController::class, 'update'])
            ->name('baskets.update');

        Route::delete('/baskets/{basket}', [BasketManagementController::class, 'destroy'])
            ->name('baskets.destroy');
        Route::get('/orders', [OrderManagementController::class, 'index'])
            ->name('orders.index');

        Route::get('/orders/{order}', [OrderManagementController::class, 'show'])
            ->name('orders.show');

        Route::patch('/orders/{order}/status', [OrderManagementController::class, 'updateStatus'])
            ->name('orders.updateStatus');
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

    // Customer orders
    Route::get('/orders', [OrderController::class, 'index'])
        ->name('orders.index');

    Route::get('/orders/{order}', [OrderController::class, 'show'])
        ->name('orders.show');

    Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])
        ->name('orders.cancel');
        
    // Customer Reviews
    Route::post('/orders/{order}/reviews', [ReviewController::class, 'store'])
        ->name('orders.reviews.store');
});

// Admin - Cooperative Approvals
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Cooperative approvals
        Route::get('/cooperatives', [CooperativeApprovalController::class, 'index'])
            ->name('cooperatives.index');

        Route::patch('/cooperatives/{cooperative}/approve', [CooperativeApprovalController::class, 'approve'])
            ->name('cooperatives.approve');

        // Category management
        Route::resource('categories', CategoryController::class)
            ->except(['show']);
        Route::resource('labels', LabelController::class)->except(['show']);
    });

// Authentication
require __DIR__ . '/auth.php';
