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
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/recaptcha',[PageController::class, 'showForm'])->name('showRecaptchaForm');
Route::post('/recaptcha/verify',[PageController::class, 'verifyForm'])->name('verifyRecaptchaForm');

Route::group(['middleware' => ['sub-domain', 'redirection']], function () {
    Route::get('/', [PageController::class, 'index'])->name('agency.home');
    Route::get('/blog', [PostController::class, 'blog'])->name('agency.blog');
    Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
    Route::get('/blog/{slug}', [PostController::class, 'show'])->name('posts.show');
    Route::get('/category/{slug}', [PostCategoryController::class, 'index'])->name('category.index');
    Route::get('/author/{username}', [AuthorController::class, 'index'])->name('author.index');

    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
    Route::post('/checkout', [CheckoutController::class, 'store']);
    Route::post("/page-form", [PageController::class, 'pageForm'])->name('page.form');
    Route::prefix('payments')->group(function () {
        Route::get('success/{paymentId}', [PaymentController::class, 'success'])->name('payments.success');
        Route::get('cancel/{paymentId}', [PaymentController::class, 'cancel'])->name('payments.cancel');
        Route::post('book', [PaymentController::class, 'book'])->name('payments.book');
        Route::get('fail', [PaymentController::class, 'fail'])->name('payments.fail');
    });
    Route::get('/author/{username}', [AuthorController::class, 'index'])->name('author.index');
    if ($agency = agency()) {
//        Route::get('/archive/{slug}', [PostCategoryController::class, 'customDomainShow'])->name('archive.show');
        if (!app()->runningInConsole()) {
            $seo = Seo::filterByAgency()->first();
            $seoTrip = data_get($seo, 'trip');
            $seoDestination = data_get($seo, 'destination');
            $seoActivity = data_get($seo, 'activity');
            $seoCategory = data_get($seo, 'post_category');
            $seoPost = data_get($seo, 'post');

            $searchClass = "App\Livewire\Search";

            Route::get("/$seoTrip", $searchClass);

            Route::get("/$seoActivity", [ActivityController::class, 'index']);
            Route::get("/$seoDestination", [DestinationFrontController::class, 'index']);
            Route::get("/$seoActivity/{activitySlug}", $searchClass);
            Route::get("/$seoDestination/{destinationSlug}", $searchClass);
            Route::get("/$seoDestination/{destinationSlug}/{destinationChildSlug}", $searchClass);
            Route::get("/$seoCategory/{slug}", [PostCategoryController::class, 'index'])->name('category.index');
            Route::get("/$seoPost", [PostController::class, 'blog'])->name('agency.blog');
            Route::get('/{slug}', [PageController::class, 'show'])->name('page.show');
        }
        Route::get('/{trip}/{slug}', [TripFrontController::class, 'tripDetail'])->name('trip.detail');
    }else{
        if (!app()->runningInConsole()) {
            $agency = agency();
            if (!$agency) {
                return redirect(env('APP_URL'));
            }
        }
    }
});
