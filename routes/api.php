<?php

use Illuminate\Support\Facades\Route;

require __DIR__ . '/api_auth.php';

Route::middleware('auth:sanctum')->group(function () {
    require __DIR__ . '/api_etudiant.php';
    require __DIR__ . '/api_publication.php';
});