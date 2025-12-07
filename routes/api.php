<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\AppointmentController;

// ---------------------- AUTH ----------------------
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// ---------------------- PROTECTED ROUTES ----------------------
Route::middleware('auth:sanctum')->group(function(){

    // USER ROUTES
    Route::get('/users', [UserController::class, 'index']);        // admin only
    Route::get('/users/{id}', [UserController::class, 'show']);    // user info
    Route::delete('/users/{id}', [UserController::class, 'destroy']); // admin only

    // SERVICES ROUTES
    Route::get('/services', [ServiceController::class, 'index']);
    Route::post('/services', [ServiceController::class, 'store']); // admin only
    Route::delete('/services/{id}', [ServiceController::class, 'destroy']); // admin only

    // APPOINTMENTS ROUTES
    Route::get('/appointments', [AppointmentController::class, 'index']);
    Route::post('/appointments', [AppointmentController::class, 'store']);
    Route::delete('/appointments/{id}', [AppointmentController::class, 'destroy']);
});
