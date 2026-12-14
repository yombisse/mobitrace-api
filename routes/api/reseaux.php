<?php

use App\Http\Controllers\ReseauController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum', 'throttle:api', 'subscription.not_suspended'])->group(function (): void {
    Route::get('/reseaux', [ReseauController::class, 'index']);
});

Route::middleware(['auth:sanctum', 'throttle:api', 'subscription.not_suspended', 'subscription.valid'])->group(function (): void {
    Route::post('/reseaux', [ReseauController::class, 'store']);
    Route::patch('/reseaux/{reseau}', [ReseauController::class, 'update']);
    Route::delete('/reseaux/{reseau}', [ReseauController::class, 'destroy']);
});
