<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductController;

// Route Dashboard
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Route Inventory
Route::prefix('inventory')->group(function () {
    Route::get('/', [InventoryController::class, 'index'])->name('inventory.index');
    Route::get('/create', [InventoryController::class, 'create'])->name('inventory.create');
});

// Route Users
Route::get('/users', [UserController::class, 'index'])->name('users.index');

// Route Products
Route::resource('products', ProductController::class);

Route::post('/store', [InventoryController::class, 'store'])->name('inventory.store');

Route::get('/users', [UserController::class, 'index'])->name('users.index');


