<?php

use App\Http\Controllers\Client\ClientController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Client Routes
|--------------------------------------------------------------------------
*/
$agency = agency();
if($agency){
    $seo = $agency->seo;
    $clientAccount = data_get($seo, 'client_account');
    Route::get("/$clientAccount", [ClientController::class, 'clientAccount'])->name('client.account');
}