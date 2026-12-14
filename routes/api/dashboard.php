<?php

use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum', 'throttle:api', 'subscription.not_suspended'])->group(function (): void {
    Route::get('/dashboard', [DashboardController::class, 'show']);
});
