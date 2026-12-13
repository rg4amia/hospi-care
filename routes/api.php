<?php

use App\Http\Controllers\Api\V1\FacilityController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('api.v1.')->group(function (): void {
    Route::get('/health', fn () => response()->json([
        'status' => 'ok',
    ]))->name('health');

    Route::middleware('auth:sanctum')->group(function (): void {
        Route::apiResource('facilities', FacilityController::class)
            ->except(['destroy']);
    });
});
