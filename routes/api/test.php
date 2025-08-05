<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::prefix('webhooks')->group(function () {
    Route::get('/', function () {
        return response()->json([
            'message' => 'Hello World'
        ]);
    });
});
