<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HabitatController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\AuthController;

Route::get('/announcement', [AnnouncementController::class, 'getAllAnnouncement']);
Route::get('/users', [HabitatController::class, 'getHabCapStat']);
Route::prefix('/v1/auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
});
Route::middleware('auth.token')->group(function () {
    Route::delete('/announcement/{id}', [AnnouncementController::class, 'deleteAnnouncement']);
    Route::put('/announcement/{id}', [AnnouncementController::class, 'updateAnnouncement']);
    Route::post('/announcement', [AnnouncementController::class, 'createAnnouncement']);
});