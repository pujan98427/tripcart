<?php

use App\Http\Controllers\CustomPayment\CustomPaymentController;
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

    Route::get('/onsite-checkout', [CheckoutController::class, 'processOnSitePayment'])->name('onsite.checkout')->middleware('throttle:3,2');
    Route::post('/checkout', [CheckoutController::class, 'store'])->middleware('throttle:2,1');
  
    Route::post("/page-form", [PageController::class, 'pageForm'])->name('page.form')->middleware('throttle:1,1');
    Route::prefix('payments')->group(function () {
        Route::get("/onsite-custom-checkout", [CustomPaymentController::class, 'processOnSiteCustomPayment'])->name('payments.onsite.custom.checkout')->middleware('throttle:3,2');
        Route::get("/{payment_flag}", [CustomPaymentController::class, 'payment'])->name('payments.custom');
        Route::post("/{payment_flag}", [CustomPaymentController::class, 'paymentStore'])->name('payments.custom.store')->middleware('throttle:1,1');
        Route::match(['get', 'post'], 'success/{payment_code}/{payment_flag}', [CustomPaymentController::class, 'success'])->name('payments.custom.success');
        Route::match(['get', 'post'], 'cancel/{payment_code}/{payment_flag}', [CustomPaymentController::class, 'cancel'])->name('payments.custom.cancel');
        Route::match(['get', 'post'], 'declined/{payment_code}/{payment_flag}', [PaymentController::class, 'cancel'])->name('payments.custom.declined');
        Route::match(['get', 'post'], 'success/{paymentId}', [PaymentController::class, 'success'])->name('payments.success');
        Route::match(['get', 'post'], 'cancel/{paymentId}', [PaymentController::class, 'cancel'])->name('payments.cancel');
        Route::match(['get', 'post'], 'declined/{paymentId}', [PaymentController::class, 'cancel'])->name('payments.declined');
        Route::post('book', [PaymentController::class, 'book'])->name('payments.book')->middleware('throttle:1,1');
        Route::get('fail/{booking}', [PaymentController::class, 'fail'])->name('payments.fail');
        Route::get('cybersource-payment/{session_id}', function () {
            return view('cybersource-pay');
        })->name('cybersource-pay');
        Route::prefix('global-ime')->group(function () {
            Route::get('initialize/{session_id}', function () {
                return view('frontend.payment.global-ime.payment-redirection');
            })->name('global-ime-initialize');
            Route::get('pay/{session_id}', function(){
                return view('frontend.payment.global-ime.payment');
            })->name('global-ime-payment-page');
            Route::get('fail/{session_id}', function() {
                return view('frontend.payment.fail', ['home' => route('agency.home')]);
            })->name('global-ime-no-route');
        });
        Route::get('initialize/{session_id}', function() {
            return view('payments.initialize-payment');
        })->name('initialize-payment');
    });
    Route::get('/author/{username}', [AuthorController::class, 'index'])->name('author.index');
    $agency = agency();
    if ($agency && !app()->runningInConsole()) {
        $seo = $agency->seo;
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
        Route::get("/$seoDestination/{destinationSlug}", $searchClass)->name('destination.index');
        Route::get("/$seoDestination/{destinationSlug}/{destinationChildSlug}", $searchClass)->name('child_destination.index');
        Route::get("/$seoCategory/{slug}", [PostCategoryController::class, 'index'])->name('category.index');
        Route::get("/$seoCategory/{parentSlug}/{slug}", [PostCategoryController::class, 'index'])->name('child_category.index');
        Route::get("/$seoPost", [PostController::class, 'blog'])->name('agency.blog');
    }
});
