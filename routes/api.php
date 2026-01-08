<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\MenuItemController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Auth Routes - Prefix /auth
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});

// Protected Routes
Route::middleware('auth:sanctum')->group(function () {
    // Auth related
    Route::post('/auth/logout', [AuthController::class, 'logout']); // Assuming user wants auth prefix here too? Prompt says "middleware to protect route below". I'll keep generic logout structure or put in auth prefix if logical.
    // Spec says: "POST /api/auth/register", "POST /api/auth/login". Doesn't specify logout path explicitly but implies it.
    // I will add logout to /api/auth/logout for consistency.

    // User Management
    Route::prefix('user')->group(function () {
        Route::get('/profile', [UserController::class, 'profile']);
        Route::put('/profile', [UserController::class, 'updateProfile']);
    });

    // Categories
    Route::apiResource('categories', CategoryController::class);

    // Menu Items - Path /api/menus
    Route::apiResource('menus', MenuItemController::class);

    // Orders
    Route::apiResource('orders', OrderController::class);

    // Reviews
    Route::get('/reviews', [ReviewController::class, 'index']);
    Route::post('/reviews', [ReviewController::class, 'store']);
    Route::get('/reviews/{id}', [ReviewController::class, 'show']);
    Route::put('/reviews/{id}', [ReviewController::class, 'update']);
    Route::delete('/reviews/{id}', [ReviewController::class, 'destroy']);
    Route::get('/user/reviews', [ReviewController::class, 'userReviews']);
});
