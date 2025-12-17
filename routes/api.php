<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ChatController;
use App\Http\Controllers\Api\PillarController;
use App\Http\Controllers\Api\SearchController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:web')->group(function () {
    // Chat routes
    Route::post('/chat', [ChatController::class, 'chat']);
    Route::get('/chat/history', [ChatController::class, 'history']);

    // Pillar routes
    Route::get('/pillars', [PillarController::class, 'index']);
    Route::get('/pillars/{pillar}/frames', [PillarController::class, 'show']);

    // Search routes
    Route::post('/search', [SearchController::class, 'search']);
});
