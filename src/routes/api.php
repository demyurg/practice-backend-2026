<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\ClassController;
use App\Http\Controllers\Api\DanceStyleController;
use App\Http\Controllers\Api\HallController;
use App\Http\Controllers\Api\ReviewController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/halls', [HallController::class, 'index']);
Route::get('/halls/{hall}', [HallController::class, 'show']);

Route::get('/dance-styles', [DanceStyleController::class, 'index']);
Route::get('/dance-styles/{danceStyle}', [DanceStyleController::class, 'show']);

Route::get('/classes/schedule/day', [ClassController::class, 'scheduleDay']);
Route::get('/classes/schedule/week', [ClassController::class, 'scheduleWeek']);
Route::get('/classes/search', [ClassController::class, 'search']);
Route::get('/classes', [ClassController::class, 'index']);
Route::get('/classes/{class}', [ClassController::class, 'show']);

Route::get('/classes/{class}/reviews', [ReviewController::class, 'index']);

Route::middleware(['auth:api'])->group(function () {
    Route::get('/me', [AuthController::class, 'me']);

    Route::post('/bookings', [BookingController::class, 'store'])->middleware('role:user,admin');
    Route::get('/bookings/my', [BookingController::class, 'my'])->middleware('role:user,admin');
    Route::delete('/bookings/{booking}', [BookingController::class, 'destroy'])->middleware('role:user,admin');
    Route::post('/classes/{class}/reviews', [ReviewController::class, 'store'])->middleware('role:user,admin');

    Route::middleware(['role:admin'])->group(function () {
        Route::post('/halls', [HallController::class, 'store']);
        Route::put('/halls/{hall}', [HallController::class, 'update']);
        Route::delete('/halls/{hall}', [HallController::class, 'destroy']);

        Route::post('/dance-styles', [DanceStyleController::class, 'store']);
        Route::put('/dance-styles/{danceStyle}', [DanceStyleController::class, 'update']);
        Route::delete('/dance-styles/{danceStyle}', [DanceStyleController::class, 'destroy']);

        Route::post('/classes', [ClassController::class, 'store']);
        Route::put('/classes/{class}', [ClassController::class, 'update']);
        Route::delete('/classes/{class}', [ClassController::class, 'destroy']);

        Route::get('/bookings', [BookingController::class, 'index']);
    });
});

