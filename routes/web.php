<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ProductController;  // <-- ProductController import

// Public Route – Homepage
Route::get('/', function () {
    return view('home');
})->name('home');

// ✅ Login Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);

// ✅ Registration Routes
Route::get('/register', [LoginController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [LoginController::class, 'register']);

// Routes that require login
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Reports
    Route::get('/reports', function () {
        return view('reports');
    })->name('reports');

    // Inventory (renamed to match frontend)
    Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');

    // Inventory API Routes (fetch, store, update, delete)
    Route::get('/inventories', [InventoryController::class, 'getAll'])->name('inventories.all'); // for fetchInventory()
    Route::post('/inventories', [InventoryController::class, 'store'])->name('inventories.store');
    Route::put('/inventories/{inventory}', [InventoryController::class, 'update'])->name('inventories.update');
    Route::delete('/inventories/{inventory}', [InventoryController::class, 'destroy'])->name('inventories.destroy');

    // Products Page (Blade view)
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');

    // Products API route to return JSON list
    Route::get('/api/products', [ProductController::class, 'list'])->name('products.list');

    // Settings
    Route::get('/settings', function () {
        return view('settings');
    })->name('settings');

    // Profile
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'show'])->name('notifications.show');

    // Logout
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});
