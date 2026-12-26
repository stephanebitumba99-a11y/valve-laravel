<?php
use App\Http\Controllers\EtudiantController;
use Illuminate\Support\Facades\Route;

Route::middleware('admin')->group(function () {
    Route::apiResource('etudiants', EtudiantController::class)->except('store');
});