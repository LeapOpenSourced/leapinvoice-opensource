<?php

use App\Http\Controllers\Api\ExpenseController;
use App\Http\Controllers\McpController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:api')->group(function () {
    Route::post('/expenses', [ExpenseController::class, 'store']);
    Route::get('/expenses/{expenseId}', [ExpenseController::class, 'show']);
    Route::delete('/expenses/{expenseId}', [ExpenseController::class, 'destroy']);
});

Route::post('/mcp', [McpController::class, 'handle'])->middleware('auth:api');
Route::get('/mcp', [McpController::class, 'handle']);
