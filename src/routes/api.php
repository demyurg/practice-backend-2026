<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Auth routes
Route::prefix('auth')->group(function () {
    Route::post('/register', [\App\Http\Controllers\Api\AuthController::class, 'register']);
    Route::post('/login', [\App\Http\Controllers\Api\AuthController::class, 'login']);
});

// Public resource routes
Route::get('/resources', [\App\Http\Controllers\Api\ResourceController::class, 'index']);
Route::get('/resources/{resource}', [\App\Http\Controllers\Api\ResourceController::class, 'show']);
Route::get('/resources/{resource}/schedule', [\App\Http\Controllers\Api\ResourceController::class, 'schedule']);

// Search available resources
Route::get('/search/available', [\App\Http\Controllers\Api\SearchController::class, 'available']);

// Protected routes
Route::middleware('auth.jwt')->group(function () {
    // Auth
    Route::prefix('auth')->group(function () {
        Route::post('/logout', [\App\Http\Controllers\Api\AuthController::class, 'logout']);
        Route::get('/me', [\App\Http\Controllers\Api\AuthController::class, 'me']);
    });
    
    // Bookings
    Route::apiResource('bookings', \App\Http\Controllers\Api\BookingController::class)->except(['update']);
    
    // Reviews
    Route::post('/reviews', [\App\Http\Controllers\Api\ReviewController::class, 'store']);
    
    // Admin routes
    Route::middleware('admin')->prefix('admin')->group(function () {
        Route::apiResource('resources', \App\Http\Controllers\Api\Admin\ResourceController::class);
    });
});