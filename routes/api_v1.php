<?php

use App\Http\Controllers\API\AccessCredentialController;
use App\Http\Controllers\API\Webhook\WebhookController;
use App\Http\Controllers\ReusableBlockController;
use App\Http\Controllers\SocialSharingController;
use App\Http\Controllers\Auth\OAuthController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Billing\BillingController;
use App\Http\Controllers\Billing\InvoiceController;
use App\Http\Controllers\Billing\StripeCheckoutController;
use App\Http\Controllers\Block\BlockController;
use App\Http\Controllers\BlockDateController;
use App\Http\Controllers\Blog\PageController as BlogPageController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\BrevoController;
use App\Http\Controllers\Builder\CheckoutFormTravelerController;
use App\Http\Controllers\CacheController;
use App\Http\Controllers\CookieConsentController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\CouponController;
use App\Http\Controllers\CurrencyController;
use App\Http\Controllers\CustomBookingLinkController;
use App\Http\Controllers\CustomFormController;
use App\Http\Controllers\CustomPayment\CustomBookingController;
use App\Http\Controllers\CustomPayment\CustomPaymentController;
use App\Http\Controllers\CustomTourCategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DifficultyController;
use App\Http\Controllers\Email\EmailSequenceGlobalController;
use App\Http\Controllers\EmailIntegrationController;
use App\Http\Controllers\EmailLogController;
use App\Http\Controllers\EmailNotificationController;
use App\Http\Controllers\ExtraServiceController;
use App\Http\Controllers\ExtraServiceItemController;
use App\Http\Controllers\FeatureController;
use App\Http\Controllers\FeatureRedirectionController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\Frontend\AgencyNavigationController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\GlobalSettingController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\Page\PageController;
use App\Http\Controllers\PageSeoSetting\PageSeoSettingController;
use App\Http\Controllers\PageSocialSeoSetting\PageSocialSeoSettingController;
use App\Http\Controllers\PaymentGateway\BookingFeeController;
use App\Http\Controllers\PaymentGateway\PaymentGatewayController;
use App\Http\Controllers\Post\PostCategoryController;
use App\Http\Controllers\Post\PostController;
use App\Http\Controllers\PaymentGateway\PaymentGatewayMethodsController;
use App\Http\Controllers\GlobalRoomSettingController;
use App\Http\Controllers\GlobalTourTabController;
use App\Http\Controllers\NoticeBarController;
use App\Http\Controllers\RatingReviewController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SendGridController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\SmtpController;
use App\Http\Controllers\Tour\GlobalFaqController;
use App\Http\Controllers\Tour\GlobalIncludeExcludeController;
use App\Http\Controllers\Tour\ItineraryInfoController;
use App\Http\Controllers\Travel\AgencyController;
use App\Http\Controllers\Travel\CategoryController;
use App\Http\Controllers\Travel\PriceCategoryController;
use App\Http\Controllers\Trip\{
    ActivityController,
    DateController as TripDateController,
    DestinationController,
    FaqController,
    GlobalTripInfoController,
    IncludeExcludeController,
    ItineraryController,
    MapController,
    PriceController,
    TripCloneController,
    TripController,
    TripInfoController,
    TripInsuranceController
};
use App\Http\Controllers\TravelInsuranceController;
use App\Http\Controllers\UserPageBlock\UserPageBlockController;
use App\Http\Controllers\UserPaymentGateway\UserPaymentGatewayController;
use App\Http\Controllers\UserPaymentGatewayCredential\UserPaymentGatewayCredentialController;
use App\Http\Controllers\Widget\AltitudeChartController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes Version One
| Prefix: /api/v1
|--------------------------------------------------------------------------
*/


/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/countries', [\App\Http\Controllers\CountryController::class, 'getCountries']); // tested
Route::get('/timezones', [\App\Http\Controllers\CountryController::class, 'getTimezones']); // tested
Route::get('/languages', [\App\Http\Controllers\CountryController::class, 'getLanguages']); // tested
Route::post('/upload-file', [FileController::class, 'upload']);
Route::post('/delete-file', [FileController::class, 'delete']);
Route::get('/fetch-url', [FileController::class, 'authUser']);
Route::post('/forgot-password', [AuthController::class, 'forgetPassword'])->name('user-forgot-password')->middleware('throttle:1,1');
Route::get('oauth/google', [OAuthController::class, 'toGoogle']); //tested
Route::get('oauth/google/callback', [OAuthController::class, 'fromGoogle'])->name('google.callback'); //tested
Route::get('/verify-new-email/{id}', [AuthController::class, 'verifyNewEmail'])
    ->name('verify.new.email');

/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:sanctum', 'seen-time', 'active.user'])->group(function () {
    Route::post('/purge-cache', [CacheController::class, 'purgeCache'])->middleware('throttle:1,60');
    Route::post('/clear-cache', [CacheController::class, 'cacheClear']);
    Route::post('/clear-all-cache', [CacheController::class, 'cacheAllClear']);
    Route::get('/user', [AuthController::class, 'authUser']);
    Route::get('/get-dashboard-records', [DashboardController::class, 'getRecords']);
    Route::post('/mark-setup-widget-complete', [DashboardController::class, 'markSetupWidgetComplete']);
    Route::get('/get-dashboard-bookings/{period}', [DashboardController::class, 'getDashboardBookingsRevenues']);
    Route::get('/trips/{trip}/custom-booking-link', [CustomBookingLinkController::class, 'show']);
    Route::post('/trips/{trip}/custom-booking-link', [CustomBookingLinkController::class, 'store'])->middleware('throttle:5,1');

    /**
     * User Profile APIs
     */
    Route::prefix('auth')->group(function () {
        Route::post('site-password-change', [AuthController::class, 'changeSitePassword']);
        Route::post('verification-email/update', [AuthController::class, 'changeVerificationEmail'])->middleware('throttle:1,1');
        Route::post('password-change', [AuthController::class, 'changePassword'])->middleware('throttle:1,1');
        Route::post('check-username', [AuthController::class, 'checkUsername']);
        Route::post('check-subdomain', [AuthController::class, 'checkSubdomain']);
        Route::post('update-profile', [AuthController::class, 'updateProfile']);
        Route::post('store-onboarding', [AuthController::class, 'storeOnboarding']);
        Route::get('get-agency-profile', [AuthController::class, 'getAgencyProfile']);
        Route::post('update-agency-profile', [AuthController::class, 'updateAgencyProfile'])->middleware('can:admin_access');
        Route::post('delete-agency-account', [AuthController::class, 'deleteAccount']);
        Route::post('add-user', [AuthController::class, 'storeAgencyUser'])->middleware(['can:admin_access', 'throttle:5,1']);
        Route::get('list-users', [AuthController::class, 'listAgencyUsers'])->middleware('can:admin_access');
        Route::get('get-user-by-id/{userId}', [AuthController::class, 'getUserById']);
        Route::post('delete-agency-user', [AuthController::class, 'deleteAgencyUser'])->middleware('can:admin_access');
        Route::post('agency-usages', [AuthController::class, 'AgencyUsages'])->middleware('can:admin_access');
        Route::get('current-country', [AuthController::class, 'getCurrentCountry']);
        Route::get('current-language', [AuthController::class, 'getCurrentLanguage']);
        Route::post('store-language', [AuthController::class, 'storeCurrentLanguage']);
        Route::get('translation-text', [AuthController::class, 'getTranslationText']);
        Route::post('store-translation', [AuthController::class, 'storeCurrentTranslation']);
    });

    /**
     * Travel APIs
     * OnBoarding APIs
     */
    Route::prefix('travel')->group(function () {
        Route::get('categories', CategoryController::class);
        Route::post('agency', [AgencyController::class, 'store']);
        Route::post('agency-website', [AgencyController::class, 'storeWebsiteInfo']);
        Route::post('agency-address', [AgencyController::class, 'storeAgencyAddress']);
        Route::post('price-categories/batch-update', [PriceCategoryController::class, 'batchUpdate']);
        Route::get('swift/price-categories', [PriceCategoryController::class, 'pricing']);
        Route::apiResource('price-categories', PriceCategoryController::class);
    });

    /**
     * Agency APIs
     */
    Route::get('currencies', [AgencyController::class, 'getCurrencyList']);
    Route::post('currency', [AgencyController::class, 'saveCurrency']);
    Route::get('/saved-currency', [AgencyController::class, 'getSavedCurrency']);
    Route::get('block-dates/{tripSlug?}', [BlockDateController::class, 'index']);
    Route::post('block-dates', [BlockDateController::class, 'store']);
    Route::delete('block-dates/{identifier}', [BlockDateController::class, 'delete']);
    Route::get('get-form-data', [AgencyController::class, 'getFormData']);
    Route::get('get-customization-data', [AgencyController::class, 'getCustomizationData']);
    Route::post('save-miscellaneous', [AgencyController::class, 'storeMiscellaneous']);
    Route::get('get-trip-highlight', [AgencyController::class, 'getTripHighlight']);

    // New separate endpoints for WhatsApp, FormSettings, and TravelerLogin
    Route::get('whatsapp-settings', [AgencyController::class, 'getWhatsAppSettings']);
    Route::post('whatsapp-settings', [AgencyController::class, 'saveWhatsAppSettings']);
    Route::get('form-settings', [AgencyController::class, 'getFormSettings']);
    Route::post('form-settings', [AgencyController::class, 'saveFormSettings']);
    Route::get('traveler-login-settings', [AgencyController::class, 'getTravelerLoginSettings']);
    Route::post('traveler-login-settings', [AgencyController::class, 'saveTravelerLoginSettings']);
    Route::get('display-preferences', [AgencyController::class, 'getDisplayPreferences']);
    Route::post('display-preferences', [AgencyController::class, 'saveDisplayPreferences']);
    Route::get('tour-highlights', [AgencyController::class, 'getTourHighlights']);
    Route::post('tour-highlights', [AgencyController::class, 'saveTourHighlights']);

    Route::post('save-gallery-layout', [AgencyController::class, 'saveGalleryLayout']);
    Route::get('domain', [AgencyController::class, 'getDomain']);
    Route::post('check-connection', [AgencyController::class, 'checkConnection']);
    Route::put('domain', [AgencyController::class, 'updateDomain']);
    Route::post('switch-agency', [AgencyController::class, 'switchAgency']);
    Route::post('remove-agency', [AgencyController::class, 'removeAgency']);
    Route::post('toggle-site-password', [AgencyController::class, 'toggleSitePassword']);

    // Currency New API
    Route::get('get-currency', [CurrencyController::class, 'index']);
    Route::post('update-agency-currency', [CurrencyController::class, 'updateAgencyCurrency']);
    Route::get('update-currency-rate', [CurrencyController::class, 'updateRate']);
    Route::post('update-currency-switcher', [CurrencyController::class, 'updateCurrencySwitcher']);
    Route::post('update-rates', [CurrencyController::class, 'updateRates']);
    Route::post('toggle-display-currency-switcher', [CurrencyController::class, 'toggleDisplayCurrencySwitcher']);
    Route::post('reset-currency', [CurrencyController::class, 'resetCurrency']);
    /**
     * Navigation APIs
     */
    Route::get('navigations/lists', [AgencyNavigationController::class, 'navigation']);
    Route::get('navigations/get-navigation-lists', [AgencyNavigationController::class, 'getNavigationLists']);
    Route::get('navigations-details/{id}', [AgencyNavigationController::class, 'getNavigationById']);
    Route::apiResource('navigations', AgencyNavigationController::class);

    /**
     * Trip APIs
     */
    Route::prefix("trips")->group(function () {
        Route::post('/trips-page-builder', [TripController::class, 'getTripsForPageBuilder']);
        Route::post('/generate-slug', [TripController::class, 'generateSlug']);

        /**
         * Access Level:: Manage Tours
         */
        Route::middleware("can:manage_tours")->group(function () {
            Route::get('/all-trips', [TripController::class, 'allTrips']);
            Route::get('/get-trip-filter-activities', [TripController::class, 'getTripFilterActivities']);
            Route::get('/get-trip-filter-destinations', [TripController::class, 'getTripFilterDestinations']);
            Route::post('/{trip}/restore', [TripController::class, 'restore']);
            Route::post('/{tripSlug}/force-delete', [TripController::class, 'forceDelete']);
            Route::post('/{tripSlug}/store_other_info', [TripController::class, 'storeOtherInfo']);
            Route::get('/{tourTabId}/custom-tour-setting/{tourId}', [TripController::class, 'getCustomTourSetting']);
            Route::post('/{tourTabId}/custom-tour-setting/{tourId}', [TripController::class, 'updateCustomTourSetting']);
            Route::post('/{tripId}/clone', [TripCloneController::class, 'clone']);
            Route::post('/delete-selected-trips', [TripController::class, 'deleteSelectedTrips']);
            Route::post('deposit-payment', [TripController::class, 'saveDepositPayment'])->middleware('throttle:5,1');
        });
    });
    Route::apiResource('trips', TripController::class)->only('index');
    Route::apiResource('trips', TripController::class)->except('index')->middleware(['can:manage_tours']);

    Route::prefix('trip')->middleware('can:manage_tours')->group(function () {
        Route::get('default', [TripController::class, 'default']);
        Route::get('basic-list', [TripController::class, 'basicList']);
        Route::get('check-if-trip-exists/{slug}', [TripController::class, 'checkIfTripExists']);
        Route::get('get-parent-destinations', [DestinationController::class, 'getParentDestinations']);
        Route::post('destinations-page-builder', [DestinationController::class, 'getDestinationsForPageBuilder']);
        Route::get(
            'get-parent-and-child-destinations',
            [DestinationController::class, 'getParentWithChildDestination']
        );
        Route::post('delete-destination-image', [DestinationController::class, 'deleteDestinationImage']);
        Route::post('delete-selected-destinations', [DestinationController::class, 'deleteSelectedDestinations']);
        Route::get('destinations/all-destinations', [DestinationController::class, 'allDestinations']);
        Route::apiResource('destinations', DestinationController::class);

        Route::post('delete-activity-image', [ActivityController::class, 'deleteActivityImage']);
        Route::post('activities-page-builder', [ActivityController::class, 'getActivitiesForPageBuilder']);
        Route::post('delete-selected-activities', [ActivityController::class, 'deleteSelectedActivities']);
        Route::apiResource('activities', ActivityController::class); //

        Route::get('get-meal-list', [ItineraryController::class, 'getMealList']);
        Route::post('create-trip-infos/{trip_slug}', [TripInfoController::class, 'createTripInfo']);
        Route::get('get-trip-info', [TripInfoController::class, 'index']);
        Route::apiResource('trip-infos', GlobalTripInfoController::class)->except(['show', 'create', 'edit']);
        Route::apiResource('tour-tabs', GlobalTourTabController::class)->except(['show', 'create', 'edit']);
        Route::get('tour-tabs/extra', [GlobalTourTabController::class, 'getTourExtraTabs']);
    });
    Route::prefix('trip/{slug}')->middleware('can:manage_tours')->group(function () {
        Route::post('publish', [TripController::class, 'publish']);
        Route::post('draft', [TripController::class, 'draft']);
        Route::post('create-global-faq', [FaqController::class, 'createGlobalFaq']);

        Route::get('get-trip-itineraries', [ItineraryController::class, 'getTripItineraries']);
        Route::apiResource('itineraries', ItineraryController::class)->except('show');

        Route::get('get-trip-include-exclude', [IncludeExcludeController::class, 'getTripIncludeExclude']);
        Route::apiResource('includes-excludes', IncludeExcludeController::class)->except('show', 'update');

        Route::apiResource('faqs', FaqController::class)->except('show');

        Route::post('delete-map-image', [MapController::class, 'deleteMapImage']);
        Route::get('get-trip-map', [MapController::class, 'getTripMap']);
        Route::put('update-trip-map', [MapController::class, 'update']);

        Route::get('get-trip-info', [TripInfoController::class, 'index']);
        Route::post('save-trip-info', [TripInfoController::class, 'store']);
        Route::get('deposit-payment', [PriceController::class, 'getTripDepositAmount']);

        Route::apiResource('prices', PriceController::class);
        Route::apiResource('dates', TripDateController::class);
        Route::post('packages', [PriceController::class, 'storePackages']);
        Route::get('packages', [PriceController::class, 'getPackages']);
        Route::get('get-packages', [TripDateController::class, 'getPackages']);
        Route::get('get-trip-price-other-info', [PriceController::class, 'getTripPriceOtherInfo']);
        Route::post('sync-global-faq/{faqId}', [FaqController::class, 'syncGlobalFaq']);

        // Trip Insurance Routes
        Route::get('insurance', [TripInsuranceController::class, 'show']);
        Route::post('insurance', [TripInsuranceController::class, 'store']);
        Route::delete('insurance', [TripInsuranceController::class, 'destroy']);
    });

    /**
     * Trip Extra Service APIs
     */
    Route::get('extra-services-parent', [ExtraServiceController::class, 'getExtraService']);
    Route::post('extra-services-with-items/{trip}', [ExtraServiceController::class, 'getExtraServicesWithItems']);
    Route::post('extra-services/{slug}/update-status', [ExtraServiceController::class, 'updateStatus']);
    Route::delete('extra-services-item/{slug}', [ExtraServiceItemController::class, 'destroy']);
    Route::post('extra-service-items/{service}', [ExtraServiceItemController::class, 'store']);
    Route::get('single-extra-service/{service}', [ExtraServiceController::class, 'show']);
    Route::delete('extra-service/{service}', [ExtraServiceController::class, 'delete']);
    Route::get('trip-extra-service/{trip}', [TripController::class, 'getTripExtraService']);
    Route::put('arrange/trip-extra-service', [TripController::class, 'arrangeTripExtraService']);
    Route::post('trip-extra-service/{trip}', [TripController::class, 'saveTripExtraService']);
    Route::post('clear-trip-extra-service/{trip}', [TripController::class, 'clearTripExtraService']);
    Route::get('get-durations', [TripController::class, 'getDurations']);
    Route::get('get-trip-activities', [TripController::class, 'getActivities']);
    Route::post('arrange/extra-services', [ExtraServiceController::class, 'arrangeServices']);
    Route::apiResource('extra-services', ExtraServiceController::class);
    Route::post('extra-services/multiple', [ExtraServiceController::class, 'deleteData']);
    Route::apiResource('global-room-settings', GlobalRoomSettingController::class)->only(['index', 'store', 'destroy']);
    Route::put('global-room-settings/update-status/{slug}', [GlobalRoomSettingController::class, 'updateStatus']);
    Route::get('selected-global-room-settings', [GlobalRoomSettingController::class, 'getSelectedRooms']);
    Route::get('trip-room-settings/{tripSlug}', [TripController::class, 'getTripRooms']);
    Route::put('trip-room-settings/{tripSlug}', [TripController::class, 'updateTripRooms']);


    /**
     * Trip SEO APIs
     */
    Route::get('get-seo', [SeoController::class, 'index']);
    Route::put('seo', [SeoController::class, 'update']);
    Route::put('seo/detail', [SeoController::class, 'updateDetail']);

    /**
     * Trip Difficulty Level APIs
     */
    Route::get('get-difficulty-level', [DifficultyController::class, 'getDifficultyLevel']);
    Route::post('difficulty-levels/store', [DifficultyController::class, 'storeDifficulty']);
    Route::apiResource('difficulty-levels', DifficultyController::class)->except(['create', 'show', 'edit']);


    /**
     * Gallery APIs
     */
    Route::prefix('gallery')->group(function () {
        Route::get('get-uploaded-images', [GalleryController::class, 'getImages']);
        Route::get('get-uploaded-images-for-gallery', [GalleryController::class, 'getImagesForGallery']);
        Route::post('upload-image', [GalleryController::class, 'uploadImage']);
        Route::delete('delete-image/{id}', [GalleryController::class, 'deleteImage']);
        Route::delete('delete-galleryable/{id}', [GalleryController::class, 'deletegalleryableImage']);
        Route::post('delete-selected-images', [GalleryController::class, 'deleteSelectedImages']);
        Route::put('update-image-info/{id}', [GalleryController::class, 'updateImageInfo']);
    });
    /**
     * Cookie Consent APIs
     */
    Route::prefix('cookie-consent')->group(function () {
        Route::get('/', [CookieConsentController::class, 'index']);
        Route::post('/', [CookieConsentController::class, 'store']);
        Route::put('/{id}', [CookieConsentController::class, 'update']);
        Route::get('/get-create-meta', [CookieConsentController::class, 'getCreateMeta']);
    });

    /**
     * Notice Bar APIs
     */
    Route::prefix('notice-bar')->group(function () {
        Route::get('/', [NoticeBarController::class, 'index']);
        Route::post('/', [NoticeBarController::class, 'store']);
        Route::put('/{id}', [NoticeBarController::class, 'update']);
    });

    /**
     * Social Sharing APIs
     */
    Route::prefix('social-sharing')->group(function () {
        Route::get('/', [SocialSharingController::class, 'index']);
        Route::post('/', [SocialSharingController::class, 'update']);
    });

    /**
     * Custom Tour Category APIs
     */
    Route::prefix('custom-tour-categories')->group(function () {
        Route::get('/lists', [CustomTourCategoryController::class, 'lists']);
        Route::get('/', [CustomTourCategoryController::class, 'index']);
        Route::post('/', [CustomTourCategoryController::class, 'store']);
        Route::post('/arrange', [CustomTourCategoryController::class, 'arrange']);
        Route::get('/{slug}', [CustomTourCategoryController::class, 'show']);
        Route::patch('/{id}', [CustomTourCategoryController::class, 'update']);
        Route::delete('/{id}', [CustomTourCategoryController::class, 'destroy']);
        Route::prefix('sub-categories')->group(function () {
            Route::delete('/{id}', [CustomTourCategoryController::class, 'subCategoryDestroy']);
        });
    });

    /**
     * Payment Gateway APIs
     */
    Route::controller(PaymentGatewayController::class)
        ->prefix('payment-gateways')
        ->as('payment-gateways.')
        ->group(function () {
            Route::controller(PaymentGatewayMethodsController::class)
                ->prefix('methods')
                ->as('methods.')
                ->group(function () {
                    Route::get('/', 'index')->name('index');
                    Route::post('/arrangement', 'arrangement')->name('arrangement');
                    Route::post('/consent', 'consentStore')->name('consent.store');
                });
            Route::get('/', 'index')->name('index');
            Route::post('/send-request', 'sendRequestPaymentGatewayMail')->name('send-request');
            Route::get('/agency-payment-gateways', 'getPaymentGateways')->name('get-payment-gateways');
            Route::post('/{type}/update-status', 'updateStatus')->name('update-status');
            Route::get('/booking-fee', [BookingFeeController::class, 'index']);
            Route::post('/booking-fee', [BookingFeeController::class, 'store']);
        });
    Route::prefix('user-payment-gateway-credentials')->group(function () {
        Route::get('is-configured', [UserPaymentGatewayCredentialController::class, 'checkIfUserHasCredentials']);
        Route::get('{paymentGatewayType}', [UserPaymentGatewayCredentialController::class, 'show']);
        Route::post('{paymentGatewayType}', [UserPaymentGatewayCredentialController::class, 'store']);
        Route::delete('{paymentGatewayType}', [UserPaymentGatewayCredentialController::class, 'destroy']);
    });
    Route::get('user-payment-gateways', UserPaymentGatewayController::class);

    /**
     * Booking APIs
     */
    Route::get('bookings', [BookingController::class, 'index']);
    Route::get('bookings/upcoming-tours', [BookingController::class, 'getUpcomingTours']);
    Route::get('bookings/{slug}', [BookingController::class, 'show']);
    Route::put('bookings/{slug}', [BookingController::class, 'update']);
    Route::put('bookings/{slug}/mark-as-complete', [BookingController::class, 'markAsComplete']);
    Route::delete('bookings/{slug}', [BookingController::class, 'destroy']);
    Route::post('bookings/multi-delete', [BookingController::class, 'multiDelete']);
    Route::post('bookings/manual', [BookingController::class, 'manualBooking']);
    Route::get('get-nationalities', [BookingController::class, 'getNationalities']);
    /**
     * Leads APIs
     */
    Route::get('leads/custom-forms', [LeadController::class, 'getCustomForms']);
    Route::apiResource('leads', LeadController::class);
    /**
     * Page Builder APIs
     */
    Route::middleware("can:manage_pages")->group(function () {
        Route::get('/pages', [PageController::class, 'index'])->middleware('can:manage_pages');
        Route::post('delete-selected-blog-pages', [BlogPageController::class, 'deleteSelectedPages']);
        Route::post('delete-blog-page-image', [BlogPageController::class, 'deleteBlogPageImage']);
        Route::post('blog-page/clone', [BlogPageController::class, 'clone']);
        Route::post('blog-page/get-parent-data', [BlogPageController::class, 'getParentData']);
        Route::post('blog-page/get-custom-form', [BlogPageController::class, 'getCustomForm']);
        Route::post('blog-page/get-reusable-block', [BlogPageController::class, 'getReusableBlock']);
        Route::post('blog-page/get-customer-review', [BlogPageController::class, 'getCustomerReview']);
        Route::get('/blocks', [BlockController::class, 'index']);
        Route::apiResource('/blog-pages', BlogPageController::class);
    });

    Route::middleware("can:manage_pages")->group(function () {
        Route::get('reusable-blocks/tools', [ReusableBlockController::class, 'getReusableBlocks']);
        Route::post('reusable-block/clone', [ReusableBlockController::class, 'clone']);
        Route::post('delete-selected-reusable-blocks', [ReusableBlockController::class, 'deleteSelectedReusableBlocks']);
        Route::apiResource('/reusable-blocks', ReusableBlockController::class);
    });

    Route::prefix('page-seo-settings')->group(function () {
        Route::get('{seoableId}/{seoableType}/{agencyId}', [PageSeoSettingController::class, 'show']);
        Route::post('/', [PageSeoSettingController::class, 'store']);
    });
    Route::prefix('page-social-seo-settings')->group(function () {
        Route::get('{seoableId}/{agencyId}/{seoableType}/{type}', [PageSocialSeoSettingController::class, 'show']);
        Route::delete('{pageSocialSeoSetting}', [PageSocialSeoSettingController::class, 'deleteImage']);
        Route::post('/', [PageSocialSeoSettingController::class, 'store']);
        Route::post('/focus-keyword/{pageType}/{pageId}', [PageSocialSeoSettingController::class, 'focusKeyword']);
        Route::get('/trip-details/{pageId}', [PageSocialSeoSettingController::class, 'tripDetails']);
    });

    /**
     * Post APIs
     */
    Route::get('/post-category/get-parent-post-categories', [PostCategoryController::class, 'getParentPostCategories'])->middleware('can:manage_posts');
    Route::get('/post-category/get-post-category-list', [PostCategoryController::class, 'getPostCategoryList'])->middleware('can:manage_posts');
    Route::post('delete-selected-post-categories', [PostCategoryController::class, 'deleteSelectedPostCategories'])->middleware('can:manage_posts');
    Route::post('delete-post-category-image', [PostCategoryController::class, 'deleteImage'])->middleware('can:manage_posts');
    Route::apiResource('post-categories', PostCategoryController::class)->middleware('can:manage_posts');
    Route::post('delete-selected-posts', [PostController::class, 'deleteSelectedPosts'])->middleware('can:manage_posts');
    Route::post('delete-post-image', [PostController::class, 'deletePostImage'])->middleware('can:manage_posts');
    Route::post('post/clone', [PostController::class, 'clone'])->middleware('can:manage_posts');
    Route::post('post/get-parent-data', [PostController::class, 'getParentData'])->middleware('can:manage_posts');
    Route::get('posts/all-posts-list', [PostController::class, 'getPostsList']);
    Route::post('posts/post-page-builder', [PostController::class, 'getPostsForPageBuilder']);
    Route::apiResource('/posts', PostController::class)->middleware('can:manage_posts');

    /**
     * User Page Block APIs
     */
    Route::post('/user-page-blocks/{page}', [UserPageBlockController::class, 'store']);
    Route::get('/user-page-blocks/{page}', [UserPageBlockController::class, 'index']);
    Route::delete('/user-page-blocks/{userPageBlock}', [UserPageBlockController::class, 'destroy'])->middleware('can:admin_access');

    /**
     * Email Integration APIs
     */
    Route::prefix('email-settings')->group(function () {
        Route::get('/', [EmailIntegrationController::class, 'index']);
        Route::post('/', [EmailIntegrationController::class, 'store']);
        Route::post('/test-email-config', [EmailIntegrationController::class, 'testEmailConfig'])->middleware('throttle:3,2');
        Route::get('brevo', [BrevoController::class, 'index']);
        Route::get('brevo/brevo-list-ids', [BrevoController::class, 'brevoListIds']);
        Route::get('smtp', [SmtpController::class, 'index']);
        Route::get('check-smtp-config', [SmtpController::class, 'checkSmtpConfig']);
        Route::get('sendgrid', [SendGridController::class, 'index']);
    });
    Route::prefix('email')->group(function () {
        Route::prefix('global')->group(function () {
            Route::get('/', [EmailSequenceGlobalController::class, 'index']);
            Route::post('/', [EmailSequenceGlobalController::class, 'store']);
            Route::post('/delete-header-image', [EmailSequenceGlobalController::class, 'deleteHeaderImage']);
        });
        Route::get('/notifications', [EmailNotificationController::class, 'index']);
        Route::post('/notifications', [EmailNotificationController::class, 'store']);
        Route::post('/notifications/{notification_id}/send-test-email', [EmailNotificationController::class, 'sendTestEmail']);
        Route::delete('/notifications/{notification_id}', [EmailNotificationController::class, 'destroy']);
        Route::get('/logs', [EmailLogController::class, 'index']);
        Route::get('/logs/{email_log_id}/resend', [EmailLogController::class, 'resendEmail']);
    });

    /**
     * Global Settings APIs
     */
    Route::prefix('global-settings')->group(function () {
        Route::get('/', [GlobalSettingController::class, 'index']);
        Route::post('/', [GlobalSettingController::class, 'store']);
        Route::get('is-saved', [GlobalSettingController::class, 'isWebsiteBuilderSaved']);
    });

    /**
     * Billing APIs
     */
    Route::prefix('billing')->group(function () {
        Route::get('/', [BillingController::class, 'index']);
        Route::get('invoices', [InvoiceController::class, 'index']);
        Route::get('invoices/{id}', [InvoiceController::class, 'show']);
        Route::get('invoices/{id}/download', [InvoiceController::class, 'pdf'])->middleware('throttle:export');
        Route::get('upcoming', [InvoiceController::class, 'upcoming']);
        Route::post('/cancel-subscription', [StripeCheckoutController::class, 'cancelSubscription']);
        Route::post('/update-subscription', [StripeCheckoutController::class, 'updateSubscription']);
    });

    /**
     * Feature APIs
     */
    Route::prefix('features')->group(function () {
        Route::get('/', [FeatureController::class, 'index']);
        Route::get('/feature-with-redirection', [FeatureRedirectionController::class, 'index']);
        Route::post('/', [FeatureController::class, 'store']);
        Route::post('/status', [FeatureController::class, 'updateStatus']);
        Route::post('/redirection/multi-delete', [FeatureRedirectionController::class, 'multiDelete']);
        Route::post('/redirection/bulk-import', [FeatureController::class, 'getBulkImportedRedirections']);
        Route::post('/redirection/save-imported-redirections', [FeatureController::class, 'saveBulkImportedRedirections']);
    });

    /**
     * CustomForm APIs
     */
    Route::controller(CustomFormController::class)
        ->prefix('custom-forms')
        ->as('custom-forms.')
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/email-detail/{agency_id}', 'emailDetail')->name('email_detail');
            Route::post('/', 'store')->name('store');
            Route::get('/{slug}', 'show')->name('show');
            Route::patch('/{slug}', 'update')->name('update');
            Route::patch('/{slug}/clone', 'clone')->name('clone');
            Route::delete('/selected', 'selectedDestroy')->name('selected.destroy');
            Route::delete('/{slug}', 'destroy')->name('destroy');
            Route::delete('/{form_slug}/fields/{field_slug}', 'destroyField')->name('destroy.field');
        });

    /**
     * Review APIs
     */
    Route::prefix('reviews')->group(function () {
        Route::get('/', [ReviewController::class, 'index']);
        Route::get('/customer-reviews', [ReviewController::class, 'customerReviews']);
        Route::get('/all-review-platforms', [ReviewController::class, 'allPlatforms']);
        Route::post('/', [ReviewController::class, 'store']);
    });
    Route::prefix('rating-reviews')->group(function () {
        Route::get('/', [RatingReviewController::class, 'index']);
        Route::post('/assign-to-trip', [RatingReviewController::class, 'assignToTrip']);
        Route::post('/remove-from-trip', [RatingReviewController::class, 'removeFromTrip']);
        Route::post('/assign-trips-to-review', [RatingReviewController::class, 'storeTripsByReviewId']);
        Route::post('/sync-platform-reviews', [RatingReviewController::class, 'syncPlatformReviews']);
        Route::post('/{reviewSlug}/disable-review', [RatingReviewController::class, 'disableReview']);
        Route::get('/{tripSlug}', [RatingReviewController::class, 'getTripReviews']);
        Route::post('/{tripSlug}/store', [RatingReviewController::class, 'storeTripReviews']);
        Route::delete('/{tripSlug}/{id}', [RatingReviewController::class, 'deleteTripReview']);
    });

    /**
     * Custom Payments
     */
    Route::controller(CustomPaymentController::class)
        ->prefix('custom-payments')
        ->as('custom-payments.')
        ->group(function () {
            Route::post('/', 'index')->name('index');
            Route::post('/filters', 'filters')->name('filters');
            Route::post('/bulk-delete', 'bulkDelete')->name('bulk.destroy');
            Route::get('/{payment_code}/details', 'details')->name('details');
            Route::get('/{payment_flag}/lists', 'lists')->name('lists');
            Route::get('/{payment_type}/{booking_code}', 'show')->name('show');
            Route::delete('/{booking_code}', 'destroy')->name('destroy');
        });
    Route::controller(CustomBookingController::class)->prefix('custom-bookings')->group(function () {
        Route::post('/update-traveller/{booking_code}', 'updateBookingDetails');
        Route::post('/multi-delete', 'multiDeleteCustomBooking');
        Route::post('/{payment_type}', 'store');
        Route::post('/{payment_type}/{booking_code}', 'update');
        Route::delete('/{slug}', 'deleteBookingBySlug');
    });
    Route::prefix('coupon')->group(function () {
        Route::get('/list', [CouponController::class, 'index']);
        Route::post('/save', [CouponController::class, 'store']);
        Route::get('/get/{id}', [CouponController::class, 'display']);
        Route::get('/check-coupon-unique/{coupon}', [CouponController::class, 'checkUniqueCoupon']);
        Route::get('/get-create-meta', [CouponController::class, 'getCreateMeta']);
        Route::post('/delete-coupon', [CouponController::class, 'deleteCoupon']);
    });

    /**
     * Customer APIs
     */
    Route::controller(CustomerController::class)
        ->prefix('customers')
        ->as('customers.')
        ->group(function () {
            Route::any('/', 'index')->name('index');
            Route::delete('/{code}', 'destroy')->name('destroy');
            Route::post('/multi-delete', 'multiDestroy')->name('multi.destroy');
        });

    /**
     * Import data
     */
    Route::post('/import/posts', [\App\Http\Controllers\ImportController::class, 'importPosts']);
    Route::post('/import/pages', [\App\Http\Controllers\ImportController::class, 'importPages']);
    Route::post('/import/trips', [\App\Http\Controllers\ImportController::class, 'importTrips']);
    Route::post('/fetch-data', [\App\Http\Controllers\ImportController::class, 'fetchPostPageData']);
    Route::post('/fetch-tour-data', [\App\Http\Controllers\ImportController::class, 'fetchTourData']);


    Route::prefix('altitude-chart')
        ->as('altitude-chart.')
        ->group(function () {
            Route::get('/', [AltitudeChartController::class, 'index'])->name('index');
            Route::post('/', [AltitudeChartController::class, 'store'])->name('store');
            Route::patch('/{id}', [AltitudeChartController::class, 'update'])->name('update');
            Route::put('/{id}', [AltitudeChartController::class, 'update'])->name('update');
        });

    Route::prefix('itinerary-info')
        ->as('itinerary-info.')
        ->group(function () {
            Route::get('/', [ItineraryInfoController::class, 'index'])->name('index');
            Route::post('/', [ItineraryInfoController::class, 'store'])->name('store');
            Route::delete('/{id}', [ItineraryInfoController::class, 'destroy'])->name('destroy');
        });

    Route::prefix('global-includes')->group(function () {
        Route::get('/', [GlobalIncludeExcludeController::class, 'includes'])->name('includes');
        Route::post('/', [GlobalIncludeExcludeController::class, 'saveInclude'])->name('saveInclude');
        Route::delete('/{id}', [GlobalIncludeExcludeController::class, 'deleteInclude'])->name('deleteInclude');
    });

    Route::prefix('global-excludes')->group(function () {
        Route::get('/', [GlobalIncludeExcludeController::class, 'excludes'])->name('excludes');
        Route::post('/', [GlobalIncludeExcludeController::class, 'saveExclude'])->name('saveExclude');
        Route::delete('/{id}', [GlobalIncludeExcludeController::class, 'deleteExclude'])->name('deleteExclude');
    });

    Route::prefix('global-faqs')->group(function () {
        Route::get('/', [GlobalFaqController::class, 'index'])->name('index');
        Route::post('/', [GlobalFaqController::class, 'store'])->name('store');
        Route::delete('/{id}', [GlobalFaqController::class, 'destroy'])->name('destroy');
    });
    Route::prefix('checkout-form')->group(function () {
        Route::prefix('travelers')->group(function () {
            Route::get('/', [CheckoutFormTravelerController::class, 'index'])->name('index');
            Route::post('/', [CheckoutFormTravelerController::class, 'store'])->name('store');
            Route::post('/settings', [CheckoutFormTravelerController::class, 'updateSettings'])->name('settings');
        });
    });
    Route::prefix('api-access-credentials')->group(function () {
        Route::get('/access-type-lists', [AccessCredentialController::class, 'accessTypeLists']);
        Route::get('/generate-secret', [AccessCredentialController::class, 'generateSecret']);
        Route::get('/generate-api-key-and-secret', [AccessCredentialController::class, 'generateApiKeyAndSecret']);
        Route::get('/', [AccessCredentialController::class, 'index']);
        Route::post('/', [AccessCredentialController::class, 'store']);
        Route::patch('/{uuid}', [AccessCredentialController::class, 'update']);
        Route::delete('/{uuid}', [AccessCredentialController::class, 'destroy']);
        Route::patch('/{uuid}/change-status', [AccessCredentialController::class, 'changeStatus']);
    });
    Route::prefix('webhooks')->group(function () {
        Route::get('/access-type-lists', [WebhookController::class, 'accessTypeLists']);
        Route::get('/', [WebhookController::class, 'index']);
        Route::get('/{code}', [WebhookController::class, 'show']);
        Route::post('/', [WebhookController::class, 'store']);
        Route::patch('/{code}', [WebhookController::class, 'update']);
        Route::patch('/{code}/change-status', [WebhookController::class, 'changeStatus']);
        Route::patch('/{code}/change-message-visible', [WebhookController::class, 'changeMessageVisible']);
        Route::delete('/{code}', [WebhookController::class, 'destroy']);
    });

    /**
     * Travel Insurance APIs
     */
    Route::prefix('travel-insurance')->group(function () {
        Route::get('/', [TravelInsuranceController::class, 'index']);
        Route::post('/', [TravelInsuranceController::class, 'store']);
        Route::delete('/plan/{slug}', [TravelInsuranceController::class, 'deletePlan']);
        Route::post('/plan/duplicate', [TravelInsuranceController::class, 'duplicatePlan']);
    });
});

Route::prefix('reviews')->group(function () {
    Route::get('/loadmore', [ReviewController::class, 'loadMoreReviews'])->name('reviews.loadmore');
});
