<?php

use App\Http\Controllers\Api\ExpenseController;
use App\Http\Controllers\McpController;
use App\Http\Middleware\EnsureFeatureEnabled;
use Illuminate\Support\Facades\Route;

// All API routes authenticate with OAuth tokens (Passport), so they only
// exist once the OAuth server is set up (OAUTH_SERVER_ENABLED).
Route::middleware(EnsureFeatureEnabled::class.':oauth_server')->group(function () {
    Route::middleware('auth:api')->group(function () {
        Route::post('/expenses', [ExpenseController::class, 'store']);
        Route::get('/expenses/{expenseId}', [ExpenseController::class, 'show']);
        Route::delete('/expenses/{expenseId}', [ExpenseController::class, 'destroy']);
    });

    Route::post('/mcp', [McpController::class, 'handle'])->middleware('auth:api');
    Route::get('/mcp', [McpController::class, 'handle']);
});
