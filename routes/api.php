<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\DashboardApiController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::get('dashboard', [DashboardApiController::class, 'index']);
    Route::apiResource('students', \App\Http\Controllers\Api\StudentApiController::class);
});
