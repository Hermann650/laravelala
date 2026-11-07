<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HabitatController;
use App\Http\Controllers\AnnouncementController;

Route::delete('/announcement/{id}', [AnnouncementController::class, 'deleteAnnouncement']);
Route::put('/announcement/{id}', [AnnouncementController::class, 'updateAnnouncement']);
Route::get('/announcement', [AnnouncementController::class, 'getAllAnnouncement']);
Route::post('/announcement', [AnnouncementController::class, 'createAnnouncement']);
Route::get('/users', [HabitatController::class, 'getHabCapStat']);