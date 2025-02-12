<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::get('/trips/{slug}/packages', [PriceController::class, 'getPackages']);
Route::post('/trips/{slug}/packages', [PriceController::class, 'storePackages']);
