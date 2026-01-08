<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\MenuItemController;
use App\Http\Controllers\Admin\OrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Routes for serving uploaded images
Route::get('/storage/menu-items/{filename}', function ($filename) {
    // Validate filename to prevent path traversal
    if (!preg_match('/^[a-zA-Z0-9_\-\.]+$/', $filename)) {
        abort(404, 'Invalid filename');
    }

    $path = storage_path('app/public/menu-items/' . $filename);

    if (!file_exists($path) || !is_file($path)) {
        abort(404, 'File not found');
    }

    // Get file mime type
    $mimeType = mime_content_type($path);

    return response()->file($path, [
        'Content-Type' => $mimeType,
        'Cache-Control' => 'public, max-age=31536000'
    ]);
})->name('storage.menu-items');

Route::get('/storage/categories/{filename}', function ($filename) {
    // Validate filename to prevent path traversal
    if (!preg_match('/^[a-zA-Z0-9_\-\.]+$/', $filename)) {
        abort(404, 'Invalid filename');
    }

    $path = storage_path('app/public/categories/' . $filename);

    if (!file_exists($path) || !is_file($path)) {
        abort(404, 'File not found');
    }

    // Get file mime type
    $mimeType = mime_content_type($path);

    return response()->file($path, [
        'Content-Type' => $mimeType,
        'Cache-Control' => 'public, max-age=31536000'
    ]);
})->name('storage.categories');

// Admin Routes
Route::prefix('admin')->name('admin.')->group(function () {
    // Authentication
    Route::get('/login', [AdminController::class, 'login'])->name('login');
    Route::post('/login', [AdminController::class, 'login']);
    Route::post('/logout', [AdminController::class, 'logout'])->name('logout');

    // Protected Admin Routes
    Route::middleware('auth')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

        // Resource Routes
        Route::resource('categories', CategoryController::class);
        Route::resource('menu-items', MenuItemController::class);
        Route::resource('orders', OrderController::class)->except(['create', 'store']);
    });
});
