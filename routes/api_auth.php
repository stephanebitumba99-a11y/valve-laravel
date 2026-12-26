<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EtudiantController;
use Illuminate\Support\Facades\Route;

// Publiques
Route::post('register', [EtudiantController::class, 'store']);
Route::post('login', [AuthController::class, 'login']);

// Protégées
Route::middleware('auth:sanctum')->group(function () {
    Route::get('me', [AuthController::class, 'me']);
    Route::post('logout', [AuthController::class, 'logout']);
});