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
    Route::get("/$clientAccount", [ClientController::class, 'clientAccount'])->name('client.account');
    Route::group(['middleware' => ['auth:client'], 'prefix' => "$clientAccount", 'as' => 'client.'], function () {
        Route::get("/dashboard", [DashboardController::class, 'index'])->name('dashboard');
    });
}

Route::get("/user/forget-password", [ClientController::class, 'forgotPassword'])->name('client.forgot.password');
Route::patch("/user/forget-password-link", [ClientController::class, 'forgotPasswordLinker'])->name('client.forgot.password.link');
Route::get("/user/{remember_token}/forget-password", [ClientController::class, 'setForgotPassword'])->name('client.set.forgot.password');
Route::patch("/user/save-password/{remember_token}", [ClientController::class, 'savePassword'])->name('client.save.password');
Route::get("/user/email/{slug}/verify", [ClientController::class, 'VerifyEmail'])->name('client.verify.email');
Route::get("/user/set/{remember_token}/password", [ClientController::class, 'setPassword'])->name('client.set.password');
Route::patch("/user/in-attempt", [AuthController::class, 'login'])->name('client.login');
Route::patch("/user/out-attempt", [AuthController::class, 'logout'])->name('client.logout');
