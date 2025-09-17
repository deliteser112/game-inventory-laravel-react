<?php

use App\Http\Controllers\Api\HealthController;
use App\Http\Controllers\Api\ItemController;
use App\Http\Controllers\Api\MetricsController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::get('items', [ItemController::class, 'index'])->name('items.index');
    Route::post('items', [ItemController::class, 'store'])->name('items.store');
    Route::patch('items/{item}/quantity', [ItemController::class, 'updateQuantity'])->name('items.updateQuantity');
    Route::delete('items/{item}', [ItemController::class, 'destroy'])->name('items.destroy');
});

Route::get('health', HealthController::class)->name('health');
Route::get('metrics', MetricsController::class)->name('metrics');
