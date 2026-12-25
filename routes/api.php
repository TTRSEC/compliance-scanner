<?php

use App\Http\Controllers\AuthTokenController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\ScanController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

Route::post('/auth/token', [AuthTokenController::class, 'store'])
    ->middleware('throttle:auth-token');

Route::middleware(['auth:sanctum', 'throttle:api-default'])->group(function () {
    Route::post('/sites', [SiteController::class, 'store']);
    Route::get('/sites', [SiteController::class, 'index']);

    Route::post('/scans/start', [ScanController::class, 'start'])
        ->middleware('throttle:scan-start');
    Route::get('/scans', [ScanController::class, 'index']);
    Route::get('/scans/{scan}', [ScanController::class, 'show']);
    Route::get('/scans/{scan}/findings', [ScanController::class, 'findings']);

    Route::post('/documents/generate', [DocumentController::class, 'generate']);
});
