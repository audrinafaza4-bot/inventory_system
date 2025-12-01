<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InventoryController;

Route::middleware('api')->group(function () {
    Route::get('/products', [InventoryController::class, 'index']);
    Route::get('/products/{id}', [InventoryController::class, 'show']);
});