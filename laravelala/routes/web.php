<?php

use Illuminate\Support\Facades\Route;

// Controller
use App\Http\Controllers\HomepageController;
// Call the controller

Route::prefix('/')->group(function () {
    Route::get('/', [HomepageController::class, 'index']);

    // Define the endpoint
});