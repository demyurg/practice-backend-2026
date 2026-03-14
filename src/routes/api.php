<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\SurveyController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function (): void {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);

    Route::middleware('jwt.auth')->group(function (): void {
        Route::get('me', [AuthController::class, 'me']);
    });
});

Route::middleware('jwt.auth')->group(function (): void {
    Route::get('surveys', [SurveyController::class, 'index']);
    Route::post('surveys', [SurveyController::class, 'store']);
    Route::get('surveys/{survey}', [SurveyController::class, 'show']);
    Route::put('surveys/{survey}', [SurveyController::class, 'update']);
    Route::delete('surveys/{survey}', [SurveyController::class, 'destroy']);
});
