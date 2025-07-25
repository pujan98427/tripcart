<?php

namespace App\Http\Controllers\Frontend;

use App\CacheService\AgencyCacheService;
use App\CacheService\TranslationCacheService;
use App\CacheService\TripCacheService;
use App\CacheService\TripHighlightCacheService;
use App\CacheService\TripInquiryFormCacheService;
use App\CacheService\TripSoldOutFormCacheService;
use App\Enums\PaymentGatewayType;
use App\Http\Controllers\Controller;
use App\Http\Resources\Tour\TourNavResource;
use App\Models\ContactNumber;
use App\Models\CustomTourTab;
use App\Models\Feature;
use App\Models\PaymentGateway;
use App\Models\Tour\TourAltitudeChart;
use App\Models\TourTabs;
use App\Services\Redis\Client\RedisService;
use App\Models\Trip;
use App\Models\TripDate;
use App\Models\TripHighlight;
use App\Models\TripInquiryForm;
use App\Models\TripPrice;
use App\Models\TripPriceCategory;
use App\Models\TripSoldOutForm;
use App\Models\Widget\AltitudeChartConfig;
use App\Services\Form\CustomFormService;
use App\Traits\AgencyHomePage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

class TripFrontController extends Controller
{
    use AgencyHomePage;

    protected $formService;
    protected $agencyService;
    protected $tourCacheService;
    protected $redisService;
    protected $tripHighlight;
    protected $translationService;
    protected $inquiryFormService;
    protected $soldOutFormService;

    /**
     * TripFrontController constructor.
     *
     * @param CustomFormService $formService
     * @param AgencyCacheService $agencyService
     * @param TripCacheService $tourCacheService
     * @param RedisService $redisService
     * @param TripHighlightCacheService $tripHighlight
     * @param TranslationCacheService $translationService
     * @param TripInquiryFormCacheService $inquiryFormService
     * @param TripSoldOutFormCacheService $soldOutFormService
     */
    public function __construct(CustomFormService $formService, AgencyCacheService $agencyService, TripCacheService $tourCacheService, RedisService $redisService, TripHighlightCacheService $tripHighlight, TranslationCacheService $translationService, TripInquiryFormCacheService $inquiryFormService, TripSoldOutFormCacheService $soldOutFormService)
    {
        $this->formService = $formService;
        $this->agencyService = $agencyService;
        $this->tourCacheService = $tourCacheService;
        $this->redisService = $redisService;
        $this->tripHighlight = $tripHighlight;
        $this->translationService = $translationService;
        $this->inquiryFormService = $inquiryFormService;
        $this->soldOutFormService = $soldOutFormService;
    }

    public function tripDetail(Request $request, $slug, TripCacheService $tripCacheService)
    {
        $isPreview = explode('/', $request->path())[0] == "preview";
        if ($isPreview && !session()->has('guest_session_id')) {
            abort(404, 'Tour not found or unauthorized');
        }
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
            $trip = $this->redisService->get("tours-$slug");
            if (!$trip) {
                $trip = Trip::where('agency_id', $agency->id)->whereSlug($slug)->first();
                if ($trip) {
                    $this->tourCacheService->updateCache($trip);
                    $trip = $this->redisService->get("tours-$slug");
                } else {
                    abort(404, 'Tour does not exist');
                }
            }
            if ($trip) {
                $trip['description'] = json_encode(app(CustomFormService::class)->decodeDescription($trip['description'], \agency("id"), true));
                $trip['other_info'] = json_encode(app(CustomFormService::class)->decodeDescription($trip['other_info'], \agency("id"), true));
                if ((bool) $trip['is_published'] == !$isPreview) {
                    $pagable = $this->redisService->get("$slug-pagable");
                    $seoMetaHeaders = $this->redisService->get("$slug-seo-meta-header");
                    $faq_schemas = $this->redisService->get("$slug-faq-schemas");
                    $description_faq_schemas = editorToFAQs($trip['description']);
                    $other_info_faq_schemas = editorToFAQs($trip['other_info']);
                    
                    // Merge all FAQ schemas
                    $merged_faq_schemas = array_merge(
                        $faq_schemas ?? [],
                        $description_faq_schemas ?? [],
                        $other_info_faq_schemas ?? []
                    );
                    $translations = $this->redisService->get('translations');
                    if (!$translations) {
                        $this->translationService->setCache($agency);
                        $translations = $this->redisService->get('translations');
                    }
                    $breadcrumbSettings = $this->redisService->get("breadcrumb-settings");
                    if (!$breadcrumbSettings) {
                        $this->redisService->set("breadcrumb-settings", [
                            'enabled' => $agency->seo->is_breadcrumb_enabled ?? false,
                            'separator' => $agency->seo->breadcrumb_separator ?? '/'
                        ]);
                        $breadcrumbSettings = $this->redisService->get("breadcrumb-settings");
                    }
                    $home_page_url = $this->redisService->get("home-page-url");
                    if (!$home_page_url) {
                        $this->redisService->set('home-page-url', $this->useAgencyHomePage($agency));
                        $home_page_url = $this->redisService->get("home-page-url");
                    }
                    $breadcrumbs = [
                        [
                            'url'   => $home_page_url,
                            'label' => $seo->homepage_label ?: 'Home'
                        ],
                        [
                            'url'   => "$home_page_url/$seo->trip/" ?? 'trip',
                            'label' => $seo->trip ?: 'Tour'
                        ],
                        [
                            'url'   => null,
                            'label' => $trip['name']
                        ]
                    ];
                    $savedInfos = $this->redisService->get("$slug-user-trip-info");
                    if(is_null($savedInfos)) {
                        $tripCacheService->userTripInfo(new Trip($trip));
                        $savedInfos = $this->redisService->get("$slug-user-trip-info");
                    }

                    if ($savedInfos && count($savedInfos) < 1) {
                        $savedInfos = $this->redisService->get("$slug-custom-trip-info");

                        if(is_null($savedInfos)) {
                            $tripCacheService->customTripInfo(new Trip($trip));
                            $savedInfos = $this->redisService->get("$slug-custom-trip-info");
                        }
                    }
                    $savedInfos = $savedInfos ?? [];

                    $related_trips = $this->redisService->get("$slug-related-tours");
                    $packages = $this->redisService->get("$slug-packages");
                    $defaultPackage = null;
                    $packageWisePriceCategories = [];
                    if ($packages && $packages->count()){
                        $packageWisePriceCategories = $packages->mapWithKeys(function ($package) use ($trip) {
                            return [
                                $package->slug => $package->tripPrices->map(function ($price) use ($trip) {
                                    return [
                                        'label'         => $price->TripPriceCategory->label,
                                        'age_group'     => $price->TripPriceCategory->age_group,
                                        'description'   => $price->TripPriceCategory->description,
                                        'localized'     => $price->TripPriceCategory->localized,
                                        'counter'       => $price->min_pax ?? 0,
                                        'selling_price' => $price->selling_price ?? null,
                                        'crossed_price' => $price->crossed_price ?? null,
                                        'is_default'    => $price->TripPriceCategory->id == $trip['primary_trip_price_category_id'], // trip wise price category
                                        'min_pax'       => $price->min_pax ?? null,
                                        'max_pax'       => $price->max_pax ?? null,
                                    ];
                                })
                            ];
                        })->toArray();

                        $defaultPackage = $packages->where('is_default', 1)->first();
                    }
                    // Get the data for the inquiry form and sold out form
                    $inquiryFormData         = $this->redisService->get("trip-inquiry-form") ?? $this->tripInquiryForm();
                    $soldOutFormData         = $this->redisService->get("trip-sold-out-form") ?? $this->soldOutForm();
                    $contactNumbers          = $this->redisService->get("contact-numbers") ?? $this->ContactNumbers();
                    $formId                  = $inquiryFormData['formId'];
                    $inquiryFormInfo         = $inquiryFormData['formInfo'];
                    $selectedInquiryButton   = $inquiryFormData['selectedInquiryButton'];
                    $inquiryButtonLinkNewTab = $inquiryFormData['inquiryButtonLinkNewTab'];
                    $buttonLink              = $inquiryFormData['buttonLink'];
                    $inquiryButtonLabel      = $inquiryFormData['button_label'];
                    $soldOutFormId           = $soldOutFormData['formId'];
                    $soldOutFormInfo         = $soldOutFormData['formInfo'];
                    $soldOutButtonLabel      = $soldOutFormData['button_label'];

                    // Getting the site key of recaptcha
                    $feature = $this->redisService->get("feature");
                    $siteKey = $feature && $feature->is_reCaptcha_enabled && $feature->reCaptcha_site_key ? Crypt::decryptString($feature->reCaptcha_site_key) : null;

                    $reviews = $this->redisService->get("$slug-review");
                    if (!$reviews) {
                        $this->tourCacheService->updateReviewCache($trip, $agency);
                        $reviews = $this->redisService->get("$slug-review");
                    }
                    $dateIDs = TripDate::where('trip_id', $trip['id'])->pluck('id');
                    $priceCategories = TripPriceCategory::whereIn('id', function ($query) use ($dateIDs) {
                        $query->select('trip_price_category_id')
                            ->from('trip_date_prices')
                            ->whereIn('trip_date_id', $dateIDs);
                    })
                        ->where('status', 1)
                        ->where('agency_id', agency()->id)
                        ->with(['tripPrice' => function ($query) use ($trip, $defaultPackage) {
                            $query->where('trip_id', $trip['id'])
                                ->where('trip_package_id', $defaultPackage->id ?? null)
                                ->select(['id', 'trip_price_category_id', 'selling_price', 'crossed_price', 'min_pax', 'max_pax']);
                        }])
                        ->select([
                            'id',
                            'label',
                            'age_group',
                            'description',
                            'localized',
                            'is_default',
                            'created_at'
                        ])
                        ->orderByRaw("CASE WHEN id = ? THEN 1 ELSE 0 END DESC", [$trip['primary_trip_price_category_id'] ?? 0])
                        ->orderBy('created_at')
                        ->get()
                        ->map(function ($category) use ($trip) {
                            return [
                                'label' => $category->label,
                                'age_group' => $category->age_group,
                                'description' => $category->description,
                                'localized' => $category->localized,
                                'counter' => $category->tripPrice->min_pax ?? 0,
                                'selling_price' => $category->tripPrice->selling_price ?? null,
                                'crossed_price' => $category->tripPrice->crossed_price ?? null,
                                'is_default' => $category->id == $trip['primary_trip_price_category_id'], // trip wise price category
                                'min_pax' => $category->tripPrice->min_pax ?? null,
                                'max_pax' => $category->tripPrice->max_pax ?? null,
                            ];
                        });

                    $agencyUsages = agencyUsages($agency->id);
                    $show_custom_booking_link = false;
                    $custom_booking_link = null;
                    if (PaymentGateway::with('label')->where('type', PaymentGatewayType::CUSTOM_BOOKING_LINK)->exists()) {
                        $gatewayStatus = PaymentGateway::with('label')->whereHas('label')->where('type', PaymentGatewayType::CUSTOM_BOOKING_LINK)->first();
                        if($gatewayStatus){
                            $show_custom_booking_link = (bool) $gatewayStatus->label->is_active && (isset($agencyUsages['custom_booking_link']) && $agencyUsages['custom_booking_link'] && (bool) $agencyUsages['custom_booking_link']) && ($trip['custom_booking_link']->enabled??false);
                            $custom_booking_link = $show_custom_booking_link ? $trip['custom_booking_link'] : null;
                        }
                    }
                    $altitudeChart = $this->getAltitudeChart($trip['id'], $agency->id, $trip['type']);
                    $whatsapp_info = $contactNumbers->where('type', 'whatsapp')->first();

                    $isItineraryInfoEnabled  = Feature::where(['agency_id' => $agency->id, 'is_itinerary_info_enabled' => true])->exists();
                    $tourTabs = $this->getTourTabs();
                    $customTabsData = $this->redisService->get("$slug-custom-tour-tab");
                    if(!$customTabsData){
                        $customTourTabs = CustomTourTab::where('trip_id', $trip['id'])->get();
                        $customTabsData = [];
                        foreach ($customTourTabs as $key => $value) {
                            //check for description is not null and not empty
                            if($value->description && $value->description != '' ){
                                $desc = json_decode($value->description, true);
                                if (isset($desc['blocks']) && $desc['blocks'] != null) {
                                    $customTabsData[$value->tourTab->target_id] = $value->description;
                                }
                            }
                        }
                        $this->redisService->set("$slug-custom-tour-tab", $customTabsData);
                        $customTabsData = $this->redisService->get("$slug-custom-tour-tab");
                    }

                    if (!is_null($customTabsData)) {
                        foreach ($customTabsData as $key => &$value) {
                            $value = json_encode(app(CustomFormService::class)->decodeDescription($value, \agency("id"), true));
                        }
                    }


                    return view('frontend.trip_detail', [
                        'agency'                     => $agency,
                        'pageable'                   => $pagable,
                        'seo'                        => $seo,
                        'faq_schemas'                => $merged_faq_schemas,
                        'itineraries'                => $trip['itineraries'],
                        'breadcrumbs'                => $breadcrumbs,
                        'breadcrumb_settings'        => $breadcrumbSettings,
                        'tripType'                   => $trip['type'],
                        'hours'                      => $trip['hours'],
                        'minutes'                    => $trip['minutes'],
                        'trip'                       => $trip,
                        'durationType'               => $trip['duration_type'],
                        'itinerary_title'            => $trip['itinerary_title'],
                        'altitude_chart_desc'        => $trip['altitude_chart_desc'],
                        'tripDescription'            => $trip['description'],
                        'tripInfos'                  => $savedInfos,
                        'pricing'                    => $trip['pricing'],
                        'multiPackagePricing'        => $trip['multiPackagePricing'],
                        'galleries'                  => $trip['galleries'],
                        'slide_galleries'            => $trip['slide_galleries'],
                        'hasIncludeExcludes'         => $trip['hasIncludeExcludes'],
                        'includeExcludes'            => $trip['includeExcludes'],
                        'map'                        => $trip['map'],
                        'faq_section_title'          => $trip['faq_section_title'],
                        'faqs'                       => $trip['faqs'],
                        'other_info'                 => $trip['other_info'],
                        'dates'                      => $trip['dates'],
                        'groupSizeTitles'            => $trip['group_size_titles'],
                        'cutOfDetail'                => $trip['cutOfDetail'],
                        'groupDiscounts'             => $trip['groupDiscounts'],
                        'currency'                   => $currency,
                        'currency_code'              => strtoupper($currencyCode),
                        'highlight'                  => $highlight,
                        "seoMataHeaders"             => $seoMetaHeaders,
                        "inquiryFormInfo"            => $inquiryFormInfo,
                        "inquiryButtonLabel"         => $inquiryButtonLabel,
                        "related_trips"              => $related_trips,
                        "formId"                     => $formId,
                        "tripadvisor_reviews"        => $reviews['tripadvisor_reviews'],
                        "google_reviews"             => $reviews['google_reviews'],
                        "trustpilot_reviews"         => $reviews['trustpilot_reviews'],
                        "review_label"               => $reviews['review_label'],
                        "review_count"               => $reviews['review_count'],
                        "rating_value"               => $reviews['rating_value'],
                        "best_rating"                => $reviews['best_rating'],
                        "worst_rating"               => $reviews['worst_rating'],
                        "rating_schemas"             => $reviews['rating_schemas'],
                        "soldOutFormInfo"            => $soldOutFormInfo,
                        "soldOutFormId"              => $soldOutFormId,
                        "soldOutButtonLabel"         => $soldOutButtonLabel,
                        "siteKey"                    => $siteKey,
                        "preview"                    => $isPreview,
                        "priceCategories"            => $priceCategories,
                        "tripId"                     => $trip['id'],
                        "contactNumbers"             => $contactNumbers,
                        "show_custom_booking_link"   => $show_custom_booking_link,
                        "custom_booking_link"        => $custom_booking_link,
                        "packages"                   => $packages,
                        "altitudeChart"              => $altitudeChart,
                        "whatsapp_info"              => $whatsapp_info,
                        "is_itinerary_info_enabled"  => $isItineraryInfoEnabled,
                        "tourTabs"                   => $tourTabs,
                        "customTourTabs"             => $customTabsData,
                        'packageWisePriceCategories' => $packageWisePriceCategories,
                        "selectedInquiryButton"      => $selectedInquiryButton,
                        "inquiryButtonLinkNewTab"    => $inquiryButtonLinkNewTab,
                        "buttonLink"                 => $buttonLink,
                        "customCategory"             => $trip['customCategory'] ?? [],
                        "isSocialSharingEnabled" => isSocialSharingEnabled(),
                    ]);
                }
            }
        }
        abort(404, 'Tour link does not exist');
    }

    public function search()
    {
        return view('frontend.trip_search');
    }

    public function tripInquiryForm()
    {
        $formData = TripInquiryForm::filterByAgency()->first();
        $this->inquiryFormService->updateCache($formData);
        return $this->redisService->get("trip-inquiry-form");
    }
    public function soldOutForm()
    {
        $formData = TripSoldOutForm::filterByAgency()->first();
        $this->soldOutFormService->updateCache($formData);
        return $this->redisService->get("trip-sold-out-form");
    }

    private function ContactNumbers()
    {
        $contactNumbers = ContactNumber::query()
            ->where('agency_id', agency()->id)
            ->get();

        $this->redisService->set("contact-numbers", $contactNumbers);
        return $contactNumbers;
    }

    public function getAltitudeChart($tripId, $agencyId, $tripType)
    {
        $altitudeChartConfigs = AltitudeChartConfig::select('position', 'theme_color', 'altitude_unit')->where(['agency_id' => $agencyId, 'is_enabled' => true])->first();
        if ($altitudeChartConfigs) {
            $altitudeCharts = TourAltitudeChart::with([
                'itinerary:id,day',
                'itinerary.infos.itineraryInfo' => fn($query) => $query->whereIn('slug', ['trek-distance', 'trek-duration'])->where('status', true)
            ])
                ->select('trip_itinerary_id', 'locations')
                ->where(['trip_id' => $tripId, 'agency_id' => $agencyId])
                ->get();

            // Group altitude chart locations by day
            $dayGroups = [];
            foreach ($altitudeCharts as $chart) {
                if (empty($chart->locations)) continue;

                $day = $chart->itinerary->day;

                if (!isset($dayGroups[$day])) {
                    $dayGroups[$day] = [];
                }

                $trekInfos = collect($chart->itinerary->infos);
                $trekDistance = $trekInfos->firstWhere('itineraryInfo.slug', 'trek-distance')?->value ?? '';
                $trekDuration = $trekInfos->firstWhere('itineraryInfo.slug', 'trek-duration')?->value ?? '';

                foreach ($chart->locations as $location) {
                    $dayGroups[$day][] = [
                        'location' => $location,
                        'trekDistance' => $trekDistance,
                        'trekDuration' => $trekDuration
                    ];
                }
            }

            $mappedAltitudeChart = [];
            foreach ($dayGroups as $day => $locations) {
                // If there's only one location for this day, don't add location name
                $singleLocation = count($locations) === 1;

                foreach ($locations as $item) {
                    $location = $item['location'];
                    if (isset($location['name']) && $location['name']) {
                        // Add location name only if there are multiple locations for this day
                        if($tripType == 'single day'){
                            $xLabel = $singleLocation
                                ? "{$day}"
                                : " {$day} {$location['name']}";
                        }else{
                            $xLabel = $singleLocation
                                ? "Day {$day}"
                                : "Day {$day} {$location['name']}";
                        }

                        $mappedAltitudeChart[] = [
                            'x'        => $xLabel,
                            'y'        => $location['altitude'],
                            'place'    => $location['name'],
                            'duration' => $item['trekDuration'],
                            'distance' => $item['trekDistance'],
                        ];
                    }
                }
            }

            return [
                'config' => $altitudeChartConfigs,
                'altitudeChart' => $mappedAltitudeChart
            ];
        }
        return [];
    }

    public function getTourTabs()
    {
        $tourTabs = TourTabs::where('agency_id', agency('id'))->active()->orderBy('order')->get() ?: [];
        return $tourTabs ? TourNavResource::collection($tourTabs)->resolve() : [];
    }
}
