<?php

use App\Http\Controllers\Trip\ActivityController;
use App\Http\Controllers\Trip\DestinationController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\OAuthController;
use App\Http\Controllers\Travel\CategoryController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::prefix('travel')->group(function () {
    Route::get('categories', CategoryController::class);
});

Route::middleware('auth:sanctum')->group(function () {
});

// TODO: need to place it up
Route::prefix('trip')->group(function () {
    Route::apiResource('destinations', DestinationController::class)->except('show');
    Route::apiResource('activities', ActivityController::class)->except('show');
});

Route::get('oauth/google', [OAuthController::class, 'toGoogle']);

Route::get('oauth/google/callback', [OAuthController::class, 'fromGoogle'])->name('google.callback');
