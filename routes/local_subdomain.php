<?php

use App\Http\Controllers\Frontend\CheckoutController;
use App\Http\Controllers\Frontend\DestinationFrontController;
use App\Http\Controllers\Frontend\PageController;
use App\Http\Controllers\Frontend\PaymentController;
use App\Http\Controllers\Frontend\PostCategoryController;
use App\Http\Controllers\Frontend\PostController;
use App\Http\Controllers\Frontend\TripFrontController;
use App\Http\Middleware\SubdomainValidation;
use App\Livewire\Search;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::prefix('local/{account}')->group(function () {
    Route::get('/', [PageController::class, 'index'])->name('agency.home');
    Route::get('/blog', [PageController::class, 'blog'])->name('agency.blog');
    Route::get('/blog/{slug}', [PostController::class, 'show'])->name('posts.show');
    Route::get('/archive', [Postcategorycontroller::class, 'index'])->name('archive.index');
    Route::get('/archive/{slug}', [Postcategorycontroller::class, 'show'])->name('archive.show');
    Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
    Route::get('{slug}', [PageController::class, 'show'])->name('pages.show');

    Route::get('search', Search::class);

    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
    Route::post('/checkout', [CheckoutController::class, 'store']);

    Route::prefix('payments')->group(function () {
        Route::get('success/{paymentId}', [PaymentController::class, 'success'])->name('payments.success');
        Route::get('cancel/{paymentId}', [PaymentController::class, 'cancel'])->name('payments.cancel');
        Route::post('book', [PaymentController::class, 'book'])->name('payments.book');
        Route::get('fail', [PaymentController::class, 'fail'])->name('payments.fail');
    });

    Route::get('/{destination}', [DestinationFrontController::class, 'index']);
    Route::get('/{trip}/{slug}', [TripFrontController::class, 'tripDetail']);
})->middleware(SubdomainValidation::class);
