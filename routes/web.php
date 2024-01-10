<?php

use App\Http\Controllers\Frontend\TripFrontController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/trip/trip-detail/{slug}', [TripFrontController::class, 'tripDetail'])->name('trip.detail');
Route::get('/trip/trip-detail-page-test', [TripFrontController::class, 'tripDetailPageTest']);


Route::get('/{capture_route?}', function () {
    return view('app');
})->where('capture_route', '(.*)');
