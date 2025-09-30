<?php

use App\Http\Controllers\Api\V1\CarAvailableController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('api.v1.')->group(function () {
    Route::get('/cars/available', [CarAvailableController::class, 'index'])->name('cars.available');
});
