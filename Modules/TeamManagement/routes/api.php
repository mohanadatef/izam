<?php

use Illuminate\Support\Facades\Route;
use Modules\TeamManagement\App\Http\Controllers\TeamApiController;

Route::prefix('v1/team')->middleware('auth:sanctum')->group(function () {
    Route::post('/members', [TeamApiController::class, 'store']);
});
