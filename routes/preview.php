<?php

use App\Http\Controllers\Frontend\TripFrontController;
use App\Http\Controllers\Frontend\PageController;
use App\Models\Seo;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| General Web Routes
|--------------------------------------------------------------------------
*/

Route::group(['middleware' => ['guest.auth'], 'prefix' => 'preview', 'as' => 'preview.'], function () {
    if (agency() && !app()->runningInConsole()) {
        $seo = Seo::filterByAgency()->first();
        $seoTrip = data_get($seo, 'trip');
        Route::get("/$seoTrip/{slug}", [TripFrontController::class, 'tripDetail'])->name('trip.detail');
        // TODO:: after verification, remove this commented code

        // Route::get('/{slug}', [PageController::class, 'show'])->name('page.show');
        // Route::get("/{parentSlug}/{slug}", [PageController::class, 'show'])->name('page.detail');
        Route::get('/{any}', [PageController::class, 'show'])->where('any', '.*')->name('page.show');
    }
});
