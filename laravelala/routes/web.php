<?php

use Illuminate\Support\Facades\Route;

// Controller
use App\Http\Controllers\HomepageController;
use App\Http\Controllers\HabitatController;
// Call the controller

Route::prefix('/')->group(function () {
    Route::get('/', [HomepageController::class, 'index']);
    Route::get('/habitat', [HabitatController::class, 'index']);
    // Define the endpoint
});