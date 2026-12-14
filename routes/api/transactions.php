<?php

use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum', 'throttle:api', 'subscription.not_suspended'])->group(function (): void {
    Route::get('/transactions', [TransactionController::class, 'index']);
    Route::get('/transactions/export', [TransactionController::class, 'export']);
    Route::get('/transactions/{transaction}', [TransactionController::class, 'show']);
});

Route::middleware(['auth:sanctum', 'throttle:api', 'subscription.not_suspended', 'subscription.valid'])->group(function (): void {
    Route::post('/transactions', [TransactionController::class, 'store']);
    Route::patch('/transactions/{transaction}', [TransactionController::class, 'update']);
    Route::post('/transactions/{transaction}/cancel', [TransactionController::class, 'cancel']);
});
