<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\HornbostelSachsController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function (): void {
    Route::post('/login', [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function (): void {
        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/logout', [AuthController::class, 'logout']);
    });
});

// Consulta pública da taxonomia Hornbostel-Sachs
Route::prefix('classification')->group(function (): void {
    Route::get('/levels', [HornbostelSachsController::class, 'index']);
    Route::get('/levels/{level}', [HornbostelSachsController::class, 'show']);
});

// Gestão administrativa exclusiva da Área Restrita
Route::prefix('admin/classification')
    ->middleware('auth:sanctum')
    ->group(function (): void {
        Route::get('/levels/next-code', [HornbostelSachsController::class, 'nextCode']);
        Route::post('/levels', [HornbostelSachsController::class, 'storeLevel']);
        Route::put('/levels/{level}', [HornbostelSachsController::class, 'updateLevel']);
        Route::delete('/levels/{level}', [HornbostelSachsController::class, 'destroyLevel']);

        Route::post('/suffixes', [HornbostelSachsController::class, 'storeSuffix']);
        Route::put('/suffixes/{suffix}', [HornbostelSachsController::class, 'updateSuffix']);
        Route::delete('/suffixes/{suffix}', [HornbostelSachsController::class, 'destroySuffix']);
    });
