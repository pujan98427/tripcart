<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\OAuthController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->group(function () {

});


Route::get('oauth/google', [OAuthController::class, 'toGoogle']);

Route::get('oauth/google/callback', [OAuthController::class, 'fromGoogle'])->name('google.callback');