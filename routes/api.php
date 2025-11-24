<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User\AuthController;
use App\Http\Controllers\User\LocationController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Routes for user/device authentication and GPS location updates.
|
*/

// ----------------------------
// AUTHENTICATION ROUTES
// ----------------------------

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->post('/logout', [AuthController::class, 'logout']);


// ----------------------------
// LOCATION ROUTES
// ----------------------------

// update user location every second
Route::middleware('auth:sanctum')->group(function(){
    Route::post('/location/update',[LocationController::class,'update']);
    Route::get('/locations',[LocationController::class,'getAllLatestLocations']);
    Route::get('/location/{userId}',[LocationController::class,'getLatestLocation']);
});