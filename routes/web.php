<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\InventoryController;

Route::prefix('inventory')->name('inventory.')->group(function() {
    Route::get('/', [InventoryController::class, 'index'])->name('index');
    Route::get('/stock-inout', [InventoryController::class, 'stockInOut'])->name('stock-inout');
    Route::get('/threshold', [InventoryController::class, 'threshold'])->name('threshold');
    Route::get('/history', [InventoryController::class, 'history'])->name('history');
    
    Route::post('/add-stock', [InventoryController::class, 'addStock'])->name('add-stock');
    Route::post('/use-stock', [InventoryController::class, 'useStock'])->name('use-stock');
    Route::post('/update-threshold', [InventoryController::class, 'updateThreshold'])->name('update-threshold');
    Route::get('/low-stock', [InventoryController::class, 'lowStock'])->name('low-stock');
    Route::post('/create-material', [InventoryController::class, 'createMaterial'])->name('create-material');
});