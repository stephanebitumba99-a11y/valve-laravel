<?php
use App\Http\Controllers\EtudiantController;

Route::apiResource('etudiants', EtudiantController::class)->except('store');