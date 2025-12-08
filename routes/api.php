<?php

use App\Http\Controllers\Api\Auth\AuthController;
use App\Http\Controllers\Api\Task\TaskController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
});

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    // Auth
    Route::post('auth/logout', [AuthController::class, 'logout']);
    Route::get('auth/me', [AuthController::class, 'me']);
    Route::get('auth/users', [AuthController::class, 'users']);
    Route::get('auth/users/{user}', [AuthController::class, 'show']);
    Route::put('auth/users/{user}', [AuthController::class, 'update']);
    Route::delete('auth/users/{user}', [AuthController::class, 'destroy']);

    // Tasks
    Route::apiResource('tasks', TaskController::class);
});
