<?php

use App\Http\Controllers\Preview\PageController;
use App\Http\Controllers\Preview\PostController;
use App\Http\Controllers\Preview\TripFrontController;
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
        $seoPost = data_get($seo, 'post');
        Route::get("/$seoTrip/{slug}", [TripFrontController::class, 'tripDetail'])->name('trip.detail');
        Route::get("/$seoPost", [PostController::class, 'blog'])->name('agency.blog');
        Route::get('/{slug}', [PageController::class, 'show'])->name('page.show');
        Route::get("/{parentSlug}/{slug}", [PageController::class, 'show'])->name('page.detail');
    }
});
