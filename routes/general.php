<?php

use App\Http\Controllers\Frontend\ActivityController;
use App\Http\Controllers\Frontend\AuthorController;
use App\Http\Controllers\Frontend\CheckoutController;
use App\Http\Controllers\Frontend\DestinationFrontController;
use App\Http\Controllers\Frontend\PageController;
use App\Http\Controllers\Frontend\PaymentController;
use App\Http\Controllers\Frontend\PostCategoryController;
use App\Http\Controllers\Frontend\PostController;
use App\Http\Controllers\Frontend\TripFrontController;
use App\Models\Seo;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| General Web Routes
|--------------------------------------------------------------------------
*/

Route::group(['middleware' => ['domain-validator', 'redirection', 'guest.auth']], function () {
    Route::get('/', [PageController::class, 'index'])->name('agency.home');
    Route::get('/sitemap.xml', [PageController::class, 'sitemap'])->name('agency.sitemap');
    Route::get('/robots.txt', [PageController::class, 'robots'])->name('agency.robots');
    Route::get('/author/{username}', [AuthorController::class, 'index'])->name('author.index');

    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
//    Route::get('/nabil-test', [CheckoutController::class, 'nabilCheck'])->name('nabil.check');
    Route::post('/checkout', [CheckoutController::class, 'store']);
    Route::post("/page-form", [PageController::class, 'pageForm'])->name('page.form');
    Route::prefix('payments')->group(function () {
        Route::get('success/{paymentId}', [PaymentController::class, 'success'])->name('payments.success');
        Route::get('cancel/{paymentId}', [PaymentController::class, 'cancel'])->name('payments.cancel');
        Route::post('nabil/success/{orderId}', [PaymentController::class, 'nabilCancel'])->name('payments.nabil.success');
        Route::post('nabil/cancel/{orderId}', [PaymentController::class, 'nabilCancel'])->name('payments.nabil.cancel');
        Route::post('nabil/declined/{orderId}', [PaymentController::class, 'nabilCancel'])->name('payments.nabil.declined');
        Route::post('book', [PaymentController::class, 'book'])->name('payments.book');
        Route::get('fail', [PaymentController::class, 'fail'])->name('payments.fail');
        Route::get('cybersource-payment', function () {
            return view('cybersource-pay');
        })->name('cybersource-pay');
    });
    Route::get('/author/{username}', [AuthorController::class, 'index'])->name('author.index');
    if (agency() && !app()->runningInConsole()) {
        $seo = Seo::filterByAgency()->first();
        $seoTrip = data_get($seo, 'trip');
        $seoDestination = data_get($seo, 'destination');
        $seoActivity = data_get($seo, 'activity');
        $seoCategory = data_get($seo, 'post_category');
        $seoPost = data_get($seo, 'post');

        $searchClass = "App\Livewire\Search";

        Route::get("/$seoTrip", $searchClass);
        Route::get("/$seoTrip/{slug}", [TripFrontController::class, 'tripDetail'])->name('trip.detail');
        Route::get("/$seoActivity", [ActivityController::class, 'index']);
        Route::get("/$seoDestination", [DestinationFrontController::class, 'index']);
        Route::get("/$seoActivity/{activitySlug}", $searchClass);
        Route::get("/$seoDestination/{destinationSlug}", $searchClass);
        Route::get("/$seoDestination/{destinationSlug}/{destinationChildSlug}", $searchClass);
        Route::get("/$seoCategory/{slug}", [PostCategoryController::class, 'index'])->name('category.index');
        Route::get("/$seoCategory/{parentSlug}/{slug}", [PostCategoryController::class, 'index'])->name('child_category.index');
        Route::get("/$seoPost", [PostController::class, 'blog'])->name('agency.blog');
    }
});
