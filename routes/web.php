<?php

use App\Http\Controllers\Frontend\ActivityFrontController;
use App\Http\Controllers\Frontend\DestinationFrontController;
use App\Http\Controllers\Frontend\TripFrontController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('trip/detail-page-api-test', [TripFrontController::class, 'apiTest']);
Route::get('/trip/trip-detail-page-test', [TripFrontController::class, 'tripDetailPageTest']);
Route::get('/trip/trip-search-page', [TripFrontController::class, 'search']);
Route::get('/destination/listing', [DestinationFrontController::class, 'indexList']);
Route::get('/activity/listing', [ActivityFrontController::class, 'indexList']);
Route::get('/trip/search/{des}/{slug}', [DestinationFrontController::class, 'showIndex']);

Route::get('/test-mail',function(){
    return view('mail.test-booking');
});
Route::get('/{capture_route?}', function () {
    return view('app');
})->where('capture_route', '(.*)');
