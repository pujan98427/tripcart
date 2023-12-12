<?php

use App\Http\Controllers\Trip\ActivityController;
use App\Http\Controllers\Trip\DestinationController;
use App\Http\Controllers\Trip\FaqController;
use App\Http\Controllers\Trip\IncludeExcludeController;
use App\Http\Controllers\Trip\ItineraryController;
use App\Http\Controllers\Trip\TripController;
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
    Route::post('trips/{trip}/restore', [TripController::class, 'restore']);
    Route::post('trips/{trip}/force-delete', [TripController::class, 'forceDelete']);
    Route::apiResource('trips', TripController::class)->except('show');
    Route::apiResource('itineraries', ItineraryController::class)->except('show');
    Route::apiResource('includes-excludes', IncludeExcludeController::class)->except('show');
    Route::apiResource('faqs', FaqController::class)->except('show');
});

Route::get('oauth/google', [OAuthController::class, 'toGoogle']);

Route::get('oauth/google/callback', [OAuthController::class, 'fromGoogle'])->name('google.callback');
