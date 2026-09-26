<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HabitatController;

Route::get('/users', [HabitatController::class, 'getHabCapStat']);