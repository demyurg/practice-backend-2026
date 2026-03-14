<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\QuestionController;
use App\Http\Controllers\Api\QuestionOptionController;
use App\Http\Controllers\Api\SurveyAnalyticsController;
use App\Http\Controllers\Api\SurveyLifecycleController;
use App\Http\Controllers\Api\SurveyResponseController;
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

    Route::post('surveys/{survey}/questions', [QuestionController::class, 'store']);
    Route::put('questions/{question}', [QuestionController::class, 'update']);
    Route::delete('questions/{question}', [QuestionController::class, 'destroy']);

    Route::post('questions/{question}/options', [QuestionOptionController::class, 'store']);
    Route::put('options/{option}', [QuestionOptionController::class, 'update']);
    Route::delete('options/{option}', [QuestionOptionController::class, 'destroy']);

    Route::post('surveys/{survey}/publish', [SurveyLifecycleController::class, 'publish']);
    Route::post('surveys/{survey}/close', [SurveyLifecycleController::class, 'close']);

    Route::get('surveys/{survey}/take', [SurveyResponseController::class, 'take']);
    Route::post('surveys/{survey}/responses', [SurveyResponseController::class, 'store']);

    Route::get('surveys/{survey}/results', [SurveyAnalyticsController::class, 'results']);
    Route::get('surveys/{survey}/results/export', [SurveyAnalyticsController::class, 'export']);
});
