<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HabitController;
use App\Http\Controllers\HabitCompletionController;

use App\Models\Habit;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'me']);

    Route::get('/habits', [HabitController::class, 'index']);
    Route::post('/habits', [HabitController::class, 'store']);
    Route::get('/habits/today', [HabitController::class, 'today']);
    Route::get('/habits/week', [HabitController::class, 'week']);

    // ✅ static route first
    Route::delete('/habits/all', [HabitController::class, 'destroyAll']);

    // ✅ dynamic routes after
    Route::get('/habits/{habit}', [HabitController::class, 'show']);
    Route::put('/habits/{habit}', [HabitController::class, 'update']);
    Route::delete('/habits/{habit}', [HabitController::class, 'destroy']);

    Route::post('/habits/{habit}/complete', [HabitCompletionController::class, 'complete']);
    Route::post('/habits/{habit}/uncomplete', [HabitCompletionController::class, 'uncomplete']);
    Route::get('/habits/{habit}/completions', [HabitCompletionController::class, 'index']);
});

