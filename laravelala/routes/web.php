<?php

use Illuminate\Support\Facades\Route;

// Controller
use App\Http\Controllers\HomepageController;
use App\Http\Controllers\HabitatController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\LoginController;
// Call the controller

Route::prefix('/')->group(function () {
    Route::get('/', [HomepageController::class, 'index']);
    Route::get('/habitat', [HabitatController::class, 'index']);
    Route::get('/announcement', [AnnouncementController::class, 'index']);
    Route::get('/login', [LoginController::class, 'index']);
});