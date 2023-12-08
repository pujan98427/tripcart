<?php

use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    $user = $request->user();

    return [
        'name' => $user->name,
        'email' => $user->email,
        'email_verified_at' => $user->email_verified_at
    ];
});

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/auth/password-change', [AuthController::class, 'changePassword']);
});