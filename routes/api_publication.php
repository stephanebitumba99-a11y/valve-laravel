<?php
use App\Http\Controllers\PublicationController;
use Illuminate\Support\Facades\Route;

Route::apiResource('publications', PublicationController::class)->only(['index', 'show']);

Route::middleware('admin')->group(function () {
    Route::apiResource('publications', PublicationController::class)->only(['store', 'update', 'destroy']);
});