<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Authentication Routes
Route::prefix('auth')->group(function () {
    Route::post('/login', [App\Http\Controllers\Api\AuthController::class, 'login']);
    Route::post('/logout', [App\Http\Controllers\Api\AuthController::class, 'logout'])->middleware('auth:sanctum');
    Route::get('/user', [App\Http\Controllers\Api\AuthController::class, 'user'])->middleware('auth:sanctum');
});

// Protected API Routes
Route::middleware('auth:sanctum')->group(function () {
    
    // Categories Management
    Route::apiResource('categories', App\Http\Controllers\Api\CategoryController::class);
    
    // Products Management
    Route::apiResource('products', App\Http\Controllers\Api\ProductController::class);
    Route::get('products/barcode/{barcode}', [App\Http\Controllers\Api\ProductController::class, 'findByBarcode']);
    Route::get('products/low-stock', [App\Http\Controllers\Api\ProductController::class, 'lowStock']);
    
    // Transactions (Sales)
    Route::apiResource('transactions', App\Http\Controllers\Api\TransactionController::class);
    Route::post('transactions/{transaction}/complete', [App\Http\Controllers\Api\TransactionController::class, 'complete']);
    Route::post('transactions/{transaction}/cancel', [App\Http\Controllers\Api\TransactionController::class, 'cancel']);
    
    // Payment Methods
    Route::apiResource('payment-methods', App\Http\Controllers\Api\PaymentMethodController::class);
    
    // Reports
    Route::prefix('reports')->group(function () {
        Route::get('/daily-sales', [App\Http\Controllers\Api\ReportController::class, 'dailySales']);
        Route::get('/top-products', [App\Http\Controllers\Api\ReportController::class, 'topProducts']);
        Route::get('/category-sales', [App\Http\Controllers\Api\ReportController::class, 'categorySales']);
    });
    
    // User Management (Manager/Developer only)
    Route::middleware('role:manager,developer')->group(function () {
        Route::apiResource('users', App\Http\Controllers\Api\UserController::class);
    });
});