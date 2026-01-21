<?php

use App\Http\Controllers\ItemController;
use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

/**
 * Public Routes
 * Accessible without authentication
 */

// Application landing page with framework version information
Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

/**
 * Protected Routes
 * Require authentication and email verification
 */
Route::middleware(['auth', 'verified'])->group(function () {

    // Display inventory dashboard with search functionality
    Route::get('/dashboard', [ItemController::class, 'index'])->name('dashboard');

    // Create single inventory item
    Route::post('/items', [ItemController::class, 'store'])->name('items.store');

    // Create multiple inventory items simultaneously (Assignment Requirement 1)
    Route::post('/items/bulk', [ItemController::class, 'bulkStore'])->name('items.bulk.store');

    // Update stock level for single item
    Route::post('/items/{item}/stock', [ItemController::class, 'updateStock'])->name('items.stock');

    // Update stock levels for multiple items (Assignment Requirement 3)
    Route::post('/items/bulk/stock', [ItemController::class, 'bulkUpdateStock'])->name('items.bulk.stock');

    // Display transaction history for specific item (Assignment Requirement 4)
    Route::get('/items/{item}/history', [ItemController::class, 'history'])->name('items.history');

    // User profile management endpoints
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/**
 * Authentication Routes
 * Provided by Laravel Breeze starter kit
 */
require __DIR__ . '/auth.php';
