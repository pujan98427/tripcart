<?php

namespace App\Http\Controllers\Frontend;

use App\CacheService\AgencyCacheService;
use App\CacheService\TranslationCacheService;
use App\CacheService\TripCacheService;
use App\CacheService\TripHighlightCacheService;
use App\Http\Controllers\Controller;
use App\Http\Resources\Frontend\TripResource;
use App\Services\Redis\Client\RedisService;
use App\Models\CustomForm;
use App\Models\Trip;
use App\Models\TripHighlight;
use App\Models\TripInquiryForm;
use App\Models\TripSoldOutForm;
use App\Models\UserTripInfo;
use App\Services\Form\CustomFormService;
use App\Services\ReviewRetrivalService;
use App\Traits\AgencyHomePage;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class TripFrontController extends Controller
{
    use AgencyHomePage;

    protected $formService;
    protected $agencyService;
    protected $tourCacheService;
    protected $redisService;
    protected $tripHighlight;
    protected $translationService;

    /**
     * TripFrontController constructor.
     *
     * @param CustomFormService $formService
     * @param AgencyCacheService $agencyService
     * @param TripCacheService $tourCacheService
     * @param RedisService $redisService
     * @param TripHighlightCacheService $tripHighlight
     * @param TranslationCacheService $translationService
     */
    public function __construct(CustomFormService $formService, AgencyCacheService $agencyService, TripCacheService $tourCacheService, RedisService $redisService, TripHighlightCacheService $tripHighlight, TranslationCacheService $translationService)
    {
        $this->formService = $formService;
        $this->agencyService = $agencyService;
        $this->tourCacheService = $tourCacheService;
        $this->redisService = $redisService;
        $this->tripHighlight = $tripHighlight;
        $this->translationService = $translationService;
    }

    public function tripDetail(Request $request, $slug)
    {
        $isPreview = explode('/', $request->path())[0] == "preview";
        if (session()->has('payment-success-trip')) {
            session()->forget('payment-success-trip');
        }
        $trip_url = $isPreview ? explode('/', $request->path())[1] : explode('/', $request->path())[0];
        $agency = agency();
        $highlight = null;
        $highlightData = $this->redisService->get("trip-highlight");
        if (!$highlightData) {
            $this->tripHighlight->updateCache(TripHighlight::where('agency_id', $agency->id)->first());
            $highlightData = $this->redisService->get("trip-highlight");
        }
        if ($highlightData) {
            $highlight = $highlightData->description;
        }

        $seo = $this->redisService->get('seo');
        $currency = $this->redisService->get('currency');
        $currencyCode = $this->redisService->get('currency-code');

        if ($trip_url === $seo->trip) {
            // if($isPreview){
            //     $trip_by_slug_cache_name = "trip_by_preview_slug_{$slug}_".clientDomainKey();
            // }else{
            //     $trip_by_slug_cache_name = "trip_by_slug_{$slug}_".clientDomainKey();
            // }
            $trip = $this->redisService->get($slug);
            if (!$trip) {
                $this->tourCacheService->updateCache(Trip::where('agency_id', $agency->id)->whereSlug($slug)->first());
                $trip = $this->redisService->get($slug);
            }

            if ($trip) {
                $pagable = $this->redisService->get("$slug-pagable");
                $seoMetaHeaders = $this->redisService->get("$slug-seo-meta-header");
                $faq_schemas = $this->redisService->get("$slug-faq-schemas");

                $translations = $this->redisService->get('translations');
                if (empty($agencyTranslations)) {
                    $this->translationService->setCache($agency);
                    $translations = $this->redisService->get('translations');
                }
                $breadcrumbSettings = $this->redisService->get("breadcrumb-settings");
                $home_page_url = $this->redisService->get("home-page-url");
                $breadcrumbs = [
                    [
                        'url'   => $home_page_url,
                        'label' => $seo->homepage_label ?: 'Home'
                    ],
                    [
                        'url'   => "$home_page_url/$seo->trip/" ?? 'trip',
                        'label' => $translations['tour'] ?? 'Tour'
                    ],
                    [
                        'url'   => null,
                        'label' => $trip['name']
                    ]
                ];
                $savedInfos = $this->redisService->get("$slug-user-trip-info");

                if ($savedInfos && count($savedInfos) < 1) {
                    $savedInfos = $this->redisService->get("$slug-custom-trip-info");
                }
                $related_trips = $this->redisService->get("$slug-related-tours");
                // Get the data for the inquiry form and sold out form
                $inquiryFormData = $this->getFormDataAndId(TripInquiryForm::class);
                $soldOutFormData = $this->getFormDataAndId(TripSoldOutForm::class);
                $formId          = $inquiryFormData['formId'];
                $inquiryFormInfo = $inquiryFormData['formInfo'];
                $soldOutFormId   = $soldOutFormData['formId'];
                $soldOutFormInfo = $soldOutFormData['formInfo'];

                // Getting the site key of recaptcha
                $feature = $this->redisService->get("feature");
                $siteKey = $feature && $feature->is_reCaptcha_enabled && $feature->reCaptcha_site_key ? Crypt::decryptString($feature->reCaptcha_site_key) : null;

                $reviews = $this->redisService->get("reviews");
                if (!$reviews) {
                    $this->agencyService->updateReviewCache($agency);
                    $reviews = $this->redisService->get("reviews");
                }

                return view('frontend.trip_detail', [
                    'agency'              => $agency,
                    'pageable'            => $pagable,
                    'seo'                 => $seo,
                    'faq_schemas'         => $faq_schemas,
                    'itineraries'         => $trip['itineraries'],
                    //                    'decodedtripDescription' => $decodedDescription,
                    'breadcrumbs'         => $breadcrumbs,
                    'breadcrumb_settings' => $breadcrumbSettings,
                    'tripType'            => $trip['type'],
                    'hours'               => $trip['hours'],
                    'minutes'             => $trip['minutes'],
                    'tripTitle'           => $trip['title'],
                    'durationType'        => $trip['duration_type'],
                    'itinerary_title'     => $trip['itinerary_title'],
                    'tripDescription'     => $trip['description'],
                    'tripInfos'           => $savedInfos,
                    'pricing'             => $trip['pricing'],
                    'galleries'           => $trip['galleries'],
                    'slide_galleries'     => $trip['slide_galleries'],
                    'hasIncludeExcludes'  => $trip['hasIncludeExcludes'],
                    'includeExcludes'     => $trip['includeExcludes'],
                    'map'                 => $trip['map'],
                    'faq_section_title'   => $trip['faq_section_title'],
                    'faqs'                => $trip['faqs'],
                    'other_info'          => $trip['other_info'],
                    'dates'               => $trip['dates'],
                    'cutOfDetail'         => $trip['cutOfDetail'],
                    'groupDiscounts'      => $trip['groupDiscounts'],
                    'currency'            => $currency,
                    'currency_code'       => strtoupper($currencyCode),
                    'highlight'           => $highlight,
                    'navigations'         => $agency->navigationMenuProvider(),
                    "seoMataHeaders"      => $seoMetaHeaders,
                    "inquiryFormInfo"     => $inquiryFormInfo,
                    "related_trips"       => $related_trips,
                    "formId"              => $formId,
                    "tripadvisor_reviews" => $reviews['tripadvisor_reviews'],
                    "google_reviews"      => $reviews['google_reviews'],
                    "trustpilot_reviews"  => $reviews['trustpilot_reviews'],
                    "review_label"        => $reviews['review_label'],
                    "review_count"        => $reviews['review_count'],
                    "rating_value"        => $reviews['rating_value'],
                    "best_rating"         => $reviews['best_rating'],
                    "worst_rating"        => $reviews['worst_rating'],
                    "rating_schemas"      => $reviews['rating_schemas'],
                    "soldOutFormInfo"     => $soldOutFormInfo,
                    "soldOutFormId"       => $soldOutFormId,
                    "siteKey"             => $siteKey,
                    "preview"             => $isPreview,
                ]);
            } else {
                abort(404);
            }
        } else {
            abort(404);
        }
    }

    public function apiTest()
    {
        $trip = Trip::query()
            ->with([
                'galleries',
                'itineraries.galleries',
                'include_excludes',
                'map',
                'map.galleries',
                'prices' => fn($query) => $query->with('groupDiscounts')
            ])
            ->where('agency_id', agency('id'))
            ->whereSlug('trip-to-ebc')
            ->whereIsActive(1)
            ->whereInitialFactory(0)
            ->first();

        $savedInfos = UserTripInfo::where('trip_id', $trip->id)->orderBy('order')->get()->map(function ($item) {
            return [
                //                'name'        => $item->title,
                'name'        => $item->infoable->name,
                'placeholder' => $item->infoable->placeholder,
                'type'        => $item->infoable->type,
                'icon'        => $item->infoable->icon,
                'value'       => $item->value
            ];
        });

        return new TripResource($trip);
    }

    public function search()
    {
        return view('frontend.trip_search');
    }

    public function getFormDataAndId($className)
    {
        $formId   = null;
        $formInfo = [];
        $formData = $className::filterByAgency()->first();
        if ($formData) {
            $customForm = $this->formService->showClient($formData);
            // Sending the custom form id to the frontend
            $customFormData = CustomForm::with('fields')->find($formData->custom_form_id);
            $formId         = $customFormData && $customFormData->fields && count($customFormData->fields) > 0 ? $customFormData->id : null;
            if ($customForm) {
                $formInfo = $customForm;
            }
        }

        return [
            'formInfo' => $formInfo,
            'formId'   => $formId
        ];
    }
}
