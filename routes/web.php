<?php

use App\Http\Controllers\InventoryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

// ROOT REDIRECT → Welcome/Index page
Route::get('/', function () {
    return redirect()->route('admin.index');
});

// ADMIN GROUP
Route::prefix('admin')->name('admin.')->group(function () {

    // INDEX (Welcome page - entry point)
    Route::get('/index', [DashboardController::class, 'welcome'])
        ->name('index');

    // DASHBOARD
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // PRODUCTS
    Route::get('/products', [ProductController::class, 'index'])
        ->name('products.index');

    Route::post('/products', [ProductController::class, 'store'])
        ->name('products.store');

    Route::put('/products/{id}', [ProductController::class, 'update'])
        ->name('products.update');

    Route::delete('/products/{id}', [ProductController::class, 'destroy'])
        ->name('products.destroy');

    // ORDERS
    Route::get('/orders', [OrderController::class, 'index'])
        ->name('orders.index');

    Route::post('/orders', [OrderController::class, 'store'])
        ->name('orders.store');

    Route::put('/orders/{id}/status', [OrderController::class, 'updateStatus'])
        ->name('orders.updateStatus');

    // INVENTORY
    Route::get('/inventory', [InventoryController::class, 'index'])
        ->name('inventory.index');

    Route::post('/inventory', [InventoryController::class, 'store'])
        ->name('inventory.store');

    Route::put('/inventory/{id}', [InventoryController::class, 'update'])
        ->name('inventory.update');

    Route::delete('/inventory/{id}', [InventoryController::class, 'destroy'])
        ->name('inventory.destroy');

});
