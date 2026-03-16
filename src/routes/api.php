<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\SurveyController;
use App\Http\Controllers\Api\AnalyticsController;

// Публичные маршруты
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/surveys', [SurveyController::class, 'index']);
Route::get('/surveys/{id}', [SurveyController::class, 'show']);
Route::get('/surveys/{id}/results', [SurveyController::class, 'results']);

Route::get('/analytics/popular', [AnalyticsController::class, 'popular']);

// Защищенные маршруты (требуется JWT токен)
Route::middleware('auth:api')->group(function () {
    // Auth
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    
    // Surveys
    Route::post('/surveys', [SurveyController::class, 'store']);
    Route::put('/surveys/{id}', [SurveyController::class, 'update']);
    Route::delete('/surveys/{id}', [SurveyController::class, 'destroy']);
    Route::post('/surveys/{id}/vote', [SurveyController::class, 'vote']);
    
    // Analytics
    Route::get('/analytics/user-activity', [AnalyticsController::class, 'userActivity']);
});