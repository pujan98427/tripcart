<?php

use App\Http\Controllers\Client\AuthController;
use App\Http\Controllers\Client\ClientController;
use App\Http\Controllers\Client\DashboardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Client Routes
|--------------------------------------------------------------------------
*/

$agency = agency();
if ($agency) {
    $seo = $agency->seo;
    $clientAccount = data_get($seo, 'client_account');
    Route::group(['prefix' => "$clientAccount", 'as' => 'client.'], function () {
        Route::get("/", [ClientController::class, 'clientAccount'])->name('account');
        Route::get("/forget-password", [ClientController::class, 'forgotPassword'])->name('forgot.password');
        Route::patch("/forget-password-link", [ClientController::class, 'forgotPasswordLinker'])->name('forgot.password.link');
        Route::get("/{remember_token}/forget-password", [ClientController::class, 'setForgotPassword'])->name('set.forgot.password');
        Route::patch("/save-password/{remember_token}", [ClientController::class, 'savePassword'])->name('save.password');
        Route::get("/email/{slug}/verify", [ClientController::class, 'VerifyEmail'])->name('verify.email');
        Route::get("/set/{remember_token}/password", [ClientController::class, 'setPassword'])->name('set.password');
        Route::patch("/in-attempt", [AuthController::class, 'login'])->name('login');
        Route::group(['middleware' => ['auth:client']], function () {
            Route::get("/dashboard", [DashboardController::class, 'index'])->name('dashboard');
            Route::any("/out-attempt", [AuthController::class, 'logout'])->name('logout');
            Route::patch("/update/details", [ClientController::class, 'updateDetails'])->name('update.details');
        });
    });
}
