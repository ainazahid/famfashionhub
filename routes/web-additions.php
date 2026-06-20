<?php
// ─────────────────────────────────────────────────────────────────────────────
// ADD THESE ROUTES to your existing routes/web.php
// Place inside the admin middleware group
// ─────────────────────────────────────────────────────────────────────────────

/*
|--------------------------------------------------------------------------
| ADMIN PAYOUT ROUTES — add inside your existing admin middleware group
|--------------------------------------------------------------------------
| Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
|     // ... existing routes ...
|
|     Route::get('/payouts',                [AdminController::class, 'payouts'])         ->name('payouts');
|     Route::post('/payouts/{id}/release',  [AdminController::class, 'releasePayout'])   ->name('payouts.release');
|     Route::post('/payouts/release-all',   [AdminController::class, 'releaseAllPayouts'])->name('payouts.release-all');
|
| });
|--------------------------------------------------------------------------
*/

// ─────────────────────────────────────────────────────────────────────────────
// STRIPE WEBHOOK (outside auth middleware — Stripe sends unauthenticated)
// ─────────────────────────────────────────────────────────────────────────────
/*
Route::post('/stripe/webhook', [App\Http\Controllers\StripeWebhookController::class, 'handle'])
    ->name('stripe.webhook');
*/

// ─────────────────────────────────────────────────────────────────────────────
// FULL EXAMPLE – complete admin block showing where to add payout routes:
// ─────────────────────────────────────────────────────────────────────────────

use App\Http\Controllers\AdminController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

// Admin routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard',                 [AdminController::class, 'dashboard'])        ->name('dashboard');

    // Users
    Route::get('/users',                     [AdminController::class, 'users'])            ->name('users');
    Route::get('/users/{id}/edit',           [AdminController::class, 'userEdit'])         ->name('users.edit');
    Route::put('/users/{id}',                [AdminController::class, 'userUpdate'])       ->name('users.update');
    Route::delete('/users/{id}',             [AdminController::class, 'userDelete'])       ->name('users.delete');

    // Vendors
    Route::get('/vendors',                   [AdminController::class, 'vendors'])          ->name('vendors');
    Route::post('/vendors/{id}/approve',     [AdminController::class, 'vendorApprove'])    ->name('vendors.approve');
    Route::post('/vendors/{id}/reject',      [AdminController::class, 'vendorReject'])     ->name('vendors.reject');

    // Products
    Route::get('/products',                  [AdminController::class, 'products'])         ->name('products');
    Route::post('/products/{id}/approve',    [AdminController::class, 'productApprove'])   ->name('products.approve');
    Route::delete('/products/{id}',          [AdminController::class, 'productDelete'])    ->name('products.delete');

    // Categories
    Route::get('/categories',                [AdminController::class, 'categories'])       ->name('categories');
    Route::post('/categories',               [AdminController::class, 'categoryStore'])    ->name('categories.store');
    Route::put('/categories/{id}',           [AdminController::class, 'categoryUpdate'])   ->name('categories.update');
    Route::delete('/categories/{id}',        [AdminController::class, 'categoryDelete'])   ->name('categories.delete');

    // Orders
    Route::get('/orders',                    [AdminController::class, 'orders'])           ->name('orders');
    Route::post('/orders/{id}/status',       [AdminController::class, 'orderUpdateStatus'])->name('orders.status');

    // ── NEW: PAYOUTS ──────────────────────────────────────────────────────────
    Route::get('/payouts',                   [AdminController::class, 'payouts'])          ->name('payouts');
    Route::post('/payouts/{id}/release',     [AdminController::class, 'releasePayout'])    ->name('payouts.release');
    Route::post('/payouts/release-all',      [AdminController::class, 'releaseAllPayouts'])->name('payouts.release-all');

    // Reports
    Route::get('/reports',                   [AdminController::class, 'reports'])          ->name('reports');
});

// Order routes
Route::middleware('auth')->group(function () {
    Route::get('/orders/{id}/track',         [OrderController::class, 'track'])            ->name('orders.track');
    Route::get('/orders/history',            [OrderController::class, 'history'])          ->name('orders.history');
    Route::post('/orders/{id}/cancel',       [OrderController::class, 'cancel'])           ->name('orders.cancel');
    Route::post('/orders/{id}/reorder',      [OrderController::class, 'reorder'])          ->name('orders.reorder');
});

// Checkout (no auth required — guest checkout supported)
Route::get('/checkout',                      [App\Http\Controllers\CheckoutController::class, 'index'])->name('checkout');
Route::post('/orders/place',                 [OrderController::class, 'place'])            ->name('orders.place');

// Stripe webhook (no CSRF — add to VerifyCsrfToken $except array too)
Route::post('/stripe/webhook',               [App\Http\Controllers\StripeWebhookController::class, 'handle'])->name('stripe.webhook');
