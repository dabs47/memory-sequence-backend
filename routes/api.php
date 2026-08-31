<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ScoreController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/leaderboard', [ScoreController::class, 'leaderboard']);

Route::middleware('auth:sanctum')->post('/scores', [ScoreController::class, 'store']);