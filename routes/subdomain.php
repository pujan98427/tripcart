<?php

use App\Http\Controllers\Frontend\CheckoutController;
use App\Http\Controllers\Frontend\DestinationFrontController;
use App\Http\Controllers\Frontend\PaymentController;
use App\Http\Controllers\Frontend\TripFrontController;
use App\Http\Controllers\Organization\HomeController;
use App\Http\Middleware\SubdomainValidation;
use App\Livewire\Search;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

$domain = env('HOSTING_DOMAIN_URL');
Route::group(['domain' => "{account}.$domain"], function () {
    Route::get('/', [HomeController::class, 'index']);
    Route::get('search', Search::class);

    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
    Route::post('/checkout', [CheckoutController::class, 'store']);

    Route::prefix('payments')->group(function () {
        Route::get('success/{payment}', [PaymentController::class, 'success'])->name('payments.success');
        Route::get('cancel/{payment}', [PaymentController::class, 'cancel'])->name('payments.cancel');
        Route::post('book', [PaymentController::class, 'book'])->name('payments.book');
        Route::get('fail', [PaymentController::class, 'fail'])->name('payments.fail');
    });

    Route::get('/{destination}', [DestinationFrontController::class, 'index']);
    Route::get('/{destination}/{slug}/discover', [DestinationFrontController::class, 'show']);
    Route::get('/{trip}/{slug}', [TripFrontController::class, 'tripDetail']);
})->middleware(SubdomainValidation::class);
