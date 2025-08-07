<?php

use App\Http\Controllers\Frontend\PageController;
use App\Http\Controllers\Frontend\TripFrontController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Dynamic Routes
|--------------------------------------------------------------------------
*/

// TODO:: after verification, remove this commented code

// Route::group(['middleware' => ['domain-validator', 'redirection', 'exclude_vue_routes', 'guest.auth']], function () {
//     if (agency() && !app()->runningInConsole()) {
//         Route::get('/{slug}', [PageController::class, 'show'])->name('page.show');
//         Route::get("/*{parentSlug}/{slug}", [PageController::class, 'show'])->name('page.detail');
//     }
// });

Route::group(['middleware' => ['domain-validator', 'redirection', 'exclude_vue_routes', 'guest.auth']], function () {
    if (agency() && !app()->runningInConsole()) {
        Route::get('/{any}', [PageController::class, 'show'])->where('any', '.*')->name('page.show');
    }
});