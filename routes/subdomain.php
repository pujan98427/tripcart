<?php

use App\Http\Controllers\Frontend\ActivityFrontController;
use App\Http\Controllers\Frontend\DestinationFrontController;
use App\Http\Controllers\Frontend\TripFrontController;
use App\Http\Controllers\Organization\HomeController;
use App\Http\Middleware\SubdomainValidation;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

$domain = env('HOSTING_DOMAIN_URL');
Route::group(['domain' => "{account}.$domain"], function () {
    Route::get('/', [HomeController::class, 'index']);
    Route::get('/{destination}', [DestinationFrontController::class, 'index']);
    Route::get('/{destination}/{slug}/discover', [DestinationFrontController::class, 'show']);
    Route::get('/{trip}/{slug}', [TripFrontController::class, 'tripDetail']);
})->middleware(SubdomainValidation::class);
