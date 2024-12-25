<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Resources\DefaultSeoMapper;
use App\Http\Resources\Frontend\TripResource;
use App\Http\Resources\SeoMapper;
use App\Models\Agency;
use App\Models\BlogPage;
use App\Models\CustomForm;
use App\Models\CustomTripInfo;
use App\Models\Translation;
use App\Models\Trip;
use App\Models\TripHighlight;
use App\Models\TripInquiryForm;
use App\Models\TripSoldOutForm;
use App\Models\UserTripInfo;
use App\Services\Booking\BookingService;
use App\Services\Form\CustomFormService;
use App\Services\ReviewRetrivalService;
use App\Traits\AgencyHomePage;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\URL;

class TripFrontController extends Controller
{
    use AgencyHomePage;

    public function __construct(private readonly CustomFormService $formService)
    {

    }

    public function tripDetail(Request $request, $slug)
    {
        $isPreview = explode('/', $request->path())[0] == "preview";
        if (session()->has('payment-success-trip')) {
            session()->forget('payment-success-trip');
        }
        $trip_url                       = $isPreview ? explode('/', $request->path())[1] : explode('/',
            $request->path())[0];
        $agency_default_menu_cache_name = "agency_default_menu_".clientDomainKey();
        if (Cache::has($agency_default_menu_cache_name)) {
            $agency = Cache::get($agency_default_menu_cache_name);
        } else {
            $agency = Agency::with([
                "defaultOfManyMenu" => fn($q) => $q->with([
                    'menus' => fn($q) => $q->with('submenus.submenus')->whereNull('parent_id')
                ]), "seo"
            ])->filterByDomain()->first();
            Cache::put($agency_default_menu_cache_name, $agency, now()->addDay());
        }
        /*
         * Trip Highlight
         */
        $highlight                 = null;
        $trip_highlight_cache_name = "trip_highlight_".clientDomainKey();
        if (Cache::has($trip_highlight_cache_name)) {
            $highlightData = Cache::get($trip_highlight_cache_name);
        } else {
            $highlightData = TripHighlight::where('agency_id', $agency->id)->first();
            Cache::put($trip_highlight_cache_name, $highlightData, now()->addDay());
        }

        if ($highlightData) {
            $highlight = $highlightData->description;
        }
      
        $seo      = $agency->seo;
        $currency = $agency->currency;
        $cacheKey = $agency->domain . '_currency_code';
        if(Cache::has($cacheKey)){
            $currency_code = Cache::get($cacheKey);
        } else {
            $currency_code = BookingService::getCodeBasedOnSymbol($agency->currency);
        }
        if ($trip_url === $seo->trip) {
            if($isPreview){
                $trip_by_slug_cache_name = "trip_by_preview_slug_{$slug}_".clientDomainKey();
            }else{
                $trip_by_slug_cache_name = "trip_by_slug_{$slug}_".clientDomainKey();
            }
            if (!($trip = Cache::get($trip_by_slug_cache_name))) {
                $trip = Trip::with([
                    "seoSetting", "seoSocialSetting.galleries", "faqs.faqable", "faqs.faq", 'galleries', 'itineraries',
                    'itineraries.galleries', "map.galleries", "include_excludes",
                    'prices' => fn($query) => $query->with('groupDiscounts'), 'cutOfDetail'
                ])->where('agency_id', $agency->id)->whereSlug($slug)->where('is_published', !$isPreview)->first();
                Cache::put($trip_by_slug_cache_name, $trip);
            }

            if ($trip) {
                $pageable = [
                    'id'   => $trip->id,
                    'type' => Trip::class
                ];
                $seoMataHeader  = $trip->seoSetting ?: new \stdClass();
                if ($trip->seoSocialSetting && count($trip->seoSocialSetting) > 0) {
                    $seoMataHeader->socialSettings = $trip->seoSocialSetting;
                    $mapper                        = new SeoMapper();
                    $seoMataHeaders                = $mapper->toArray($seoMataHeader);
                } else {
                    $mapper         = new DefaultSeoMapper();
                    $seoMataHeaders = $mapper->toArray($trip);
                }

                $faq_schemas = [];
                if ($trip->faqs->count()) {
                    foreach ($trip->faqs as $faq) {
                        if ($faq->faqable?->description) {
                            $answer        = data_get((json_decode($faq->faqable->description, true) ?? [])["blocks"],
                                "0.data.text");
                            $faq_schemas[] = [
                                '@type'          => "Question",
                                'name'           => $faq->faqable->title,
                                'acceptedAnswer' => [
                                    '@type' => "Answer",
                                    'text'  => $answer
                                ],
                            ];
                        }
                    }
                }

                $breadcrumb_settings = [
                    'enabled' => $seo->is_breadcrumb_enabled, 'separator' => $seo->breadcrumb_separator
                ];
                $home_page_url       = $this->useAgencyHomePage($agency);
                if ($agency ) {
                    $translations = Cache::get('agencyTranslations_' . $agency->id);
                }else{
                    $translations = Translation::pluck('english','keywords')->toArray();
                }
                $breadcrumbs = [
                    [
                        'url'   => $home_page_url,
                        'label' => $seo->homepage_label ?: 'Home'
                    ],
                    [
                        'url'   => $home_page_url . '/' . $seo->trip . '/' ?? 'trip',
                        'label' => $translations['tour'] ?? 'Tour'
                    ],
                    [
                        'url'   => null,
                        'label' => "$trip->name"
                    ]
                ];
                $user_trip_info_cache_name = "user_trip_info_{$trip->id}";
                if (Cache::has($user_trip_info_cache_name)) {
                    $savedInfos = Cache::get($user_trip_info_cache_name);
                } else {
                    $savedInfos = UserTripInfo::with("infoable")->where('trip_id',
                        $trip->id)->orderBy('order')->get()->map(function ($item) use ($trip, $seo, $home_page_url) {
                        if ($item->infoable && $item->infoable->status) {
                            return $this->getCustomizedTripInfoArr($item->infoable, $item->value, $trip, $seo,
                                $home_page_url);
                        }
                    });

                    if (count($savedInfos) < 1) {
                        $savedInfos = CustomTripInfo::where('agency_id',
                            $agency->id)->whereStatus(true)->orderBy('order')->get()->map(function ($item) use (
                            $trip,
                            $seo,
                            $home_page_url
                        ) {
                            return $this->getCustomizedTripInfoArr($item, $item->value, $trip, $seo, $home_page_url);
                        });
                    }
                    Cache::put($user_trip_info_cache_name, $savedInfos, now()->addDay());
                }

                $related_trips_cache_name = "related_trips_{$slug}_".clientDomainKey();
                if (Cache::has($related_trips_cache_name)) {
                    $related_trips = Cache::get($related_trips_cache_name);
                } else {
                    $related_trips    = Trip::query()
                        ->with(['destinations', 'defaultImage.image', 'defaultPrice', 'difficultyLevel'])
                        ->where([
                            'initial_factory' => false,
                            'is_active'       => true,
                            'agency_id'       => $agency->id,
                        ])
                        ->whereHas('destinations', function ($query) use ($trip) {
                            $query->whereIn('trip_destinations.id', $trip['destinations']->pluck('id'));
                        })
                        ->whereNotIn('id', [$trip->id])
                        ->limit(6)
                        ->orderBy('created_at', 'desc')
                        ->get();
                    $relatedTripSlugs = collect($related_trips)->pluck('slug')->toArray();
                    foreach ($relatedTripSlugs as $relatesSlug) {
                        $relates_to_trips_cache_name = "relates_to_{$relatesSlug}_trips_".clientDomainKey();
                        $relates_to_trips            = [];
                        if (Cache::has($relates_to_trips_cache_name)) {
                            $relates_to_trips = Cache::get($relates_to_trips_cache_name);
                        }
                        array_push($relates_to_trips, $slug);
                        $relates_to_trips=array_unique($relates_to_trips);
                        Cache::put($relates_to_trips_cache_name, $relates_to_trips, now()->addDay());
                    }
                    Cache::put($related_trips_cache_name, $related_trips, now()->addDay());
                }

                $trip = (new TripResource($trip))->resolve();
                // Get the data for the inquiry form and sold out form
                $inquiryFormData = $this->getFormDataAndId(TripInquiryForm::class,
                    "trip_inquiry_form_".clientDomainKey());
                $soldOutFormData = $this->getFormDataAndId(TripSoldOutForm::class,
                    "trip_sold_out_form_".clientDomainKey());
                $formId          = $inquiryFormData['formId'];
                $inquiryFormInfo = $inquiryFormData['formInfo'];
                $soldOutFormId   = $soldOutFormData['formId'];
                $soldOutFormInfo = $soldOutFormData['formInfo'];

                // Getting the site key of recaptcha
                $feature = $agency->feature;
                $siteKey = $feature && $feature->is_reCaptcha_enabled && $feature->reCaptcha_site_key ? Crypt::decryptString($feature->reCaptcha_site_key) : null;

                $review_label        = null;
                $tripadvisor_reviews = null;
                $google_reviews      = null;
                $trustpilot_reviews  = null;
                //schema data for rating
                $rating_schemas = [];
                $best_rating    = null;
                $worst_rating   = null;
                $review_count   = null;
                $rating_value   = null;
                if ($review = $agency->review) {
                    $review_label = $review->review_label;
                    if ($review && $review->show_tripadvisor_review) {
                        //check if the tripadvisor reviews are stored in cache or not, if yes retrieve from cache else retrieve from api and then store in cache
                        $tripadvisor_reviews_cache_name = "tripadvisor_reviews_".clientDomainKey();
                        if (Cache::has($tripadvisor_reviews_cache_name)) {
                            $tripadvisor_reviews = Cache::get($tripadvisor_reviews_cache_name);
                        } else {
                            $review_data = ReviewRetrivalService::fetchTripadvisorReviews($review->tripadvisor_business_url,
                                $review->rapid_api_key);
                            //get average rating from the reviews
                            $average_rating = 0;
                            if (isset($review_data['data'])) {
                                if (count($review_data['data']) > 0) {
                                    $average_rating = array_sum(array_column($review_data['data'],
                                            'rating')) / count($review_data['data']);
                                }
                                $best_tripadvisor_rating  = 0;
                                $worst_tripadvisor_rating = 5;
                                foreach ($review_data['data'] as $reviewdata) {
                                    $rating                       = (int) $reviewdata['rating'];
                                    $rating_schemas_tripadvisor[] = [
                                        '@type'         => "Review",
                                        'author'        => [
                                            '@type' => "Person",
                                            'name'  => $reviewdata["user"]["name"] ? $reviewdata["user"]["name"] : $reviewdata["user"]["username"]
                                        ],
                                        'datePublished' => Carbon::parse($reviewdata["published_date"])->format("Y-m-d"),
                                        "reviewBody"    => $reviewdata["text"],
                                        "name"          => $reviewdata["title"],
                                        'reviewRating'  => [
                                            '@type'       => "Rating",
                                            'ratingValue' => $rating,
                                        ],
                                    ];
                                    // Update best rating if current rating is higher
                                    if ($rating > $best_tripadvisor_rating) {
                                        $best_tripadvisor_rating = $rating;
                                    }
                                    // Update worst rating if current rating is lower
                                    if ($rating < $worst_tripadvisor_rating) {
                                        $worst_tripadvisor_rating = $rating;
                                    }
                                }
                                $tripadvisor_reviews = [
                                    'reviews'        => $review_data['data'],
                                    'best_rating'    => $best_tripadvisor_rating,
                                    'worst_rating'   => $worst_tripadvisor_rating,
                                    'review_count'   => $review_data['paging']['total_results'],
                                    'review_link'    => $review->tripadvisor_business_url,
                                    'average_rating' => round($average_rating, 1),
                                    'rating_schemas' => $rating_schemas_tripadvisor
                                ];
                                Cache::put($tripadvisor_reviews_cache_name, $tripadvisor_reviews, now()->addDay());
                            }
                        }
                        if ($tripadvisor_reviews) {
                            $review_count   += $tripadvisor_reviews['review_count'];
                            $best_rating    = $tripadvisor_reviews['best_rating'];
                            $worst_rating   = $tripadvisor_reviews['worst_rating'];
                            $rating_value   += ($tripadvisor_reviews['average_rating'] * $tripadvisor_reviews['review_count']);
                            $rating_schemas = array_merge($rating_schemas, $tripadvisor_reviews['rating_schemas']);
                        }
                    }
                    if ($review && $review->show_google_review) {
                        //check if the google reviews are stored in cache or not, if yes retrieve from cache else retrieve from api and then store in cache
                        $google_reviews_cache_name = "google_reviews_".clientDomainKey();
                        if (Cache::has($google_reviews_cache_name)) {
                            $google_reviews = Cache::get($google_reviews_cache_name);
                        } else {
                            $review_data = ReviewRetrivalService::fetchGoogleReviews($review->google_place_id,
                                $review->rapid_api_key);
                            if (isset($review_data['data'])) {
                                $average_rating = 0;
                                if (($review_data['data']['rating']) > 0) {
                                    $average_rating = $review_data['data']['rating'];
                                }
                                $best_google_rating  = 0;
                                $worst_google_rating = 5;
                                foreach ($review_data['data']['reviews'] as $reviewdata) {
                                    $rating = (int) $reviewdata['review_rate'];
                                    // Update best rating if current rating is higher
                                    if ($rating > $best_google_rating) {
                                        $best_google_rating = $rating;
                                    }
                                    // Update worst rating if current rating is lower
                                    if ($rating < $worst_google_rating) {
                                        $worst_google_rating = $rating;
                                    }
                                    $rating_schemas_google[] = [
                                        '@type'         => "Review",
                                        'author'        => [
                                            '@type' => "Person",
                                            'name'  => $reviewdata["user_name"]
                                        ],
                                        'datePublished' => Carbon::createFromTimestamp($reviewdata["review_timestamp"] / 1000000)->format("Y-m-d"),
                                        "reviewBody"    => "",
                                        "name"          => $reviewdata["review_text"],
                                        'reviewRating'  => [
                                            '@type'       => "Rating",
                                            'ratingValue' => $rating,
                                        ],
                                    ];
                                }
                                $google_reviews = [
                                    'reviews'        => $review_data['data']['reviews'],
                                    'best_rating'    => $best_google_rating,
                                    'worst_rating'   => $worst_google_rating,
                                    'review_count'   => $review_data['data']['review_count'],
                                    'review_link'    => $review_data['data']['place_link'],
                                    'average_rating' => round($average_rating, 1),
                                    'rating_schemas' => $rating_schemas_google
                                ];
                                Cache::put($google_reviews_cache_name, $google_reviews, now()->addDay());
                            }
                        }
                        if ($google_reviews) {
                            $review_count   += $google_reviews['review_count'];
                            $best_rating    = $google_reviews['best_rating'] > $best_rating ? $google_reviews['best_rating'] : $best_rating;
                            $worst_rating   = $google_reviews['worst_rating'] < $worst_rating ? $google_reviews['worst_rating'] : $worst_rating;
                            $rating_value   += ($google_reviews['average_rating'] * $google_reviews['review_count']);
                            $rating_schemas = array_merge($rating_schemas, $google_reviews['rating_schemas']);
                        }
                    }
                    if ($review && $review->show_trustpilot_review) {
                        //check if the trustpilot reviews are stored in cache or not, if yes retrieve from cache else retrieve from api and then store in cache
                        $trustpilot_reviews_cache_name = "trustpilot_reviews_".clientDomainKey();
                        if (Cache::has($trustpilot_reviews_cache_name)) {
                            $trustpilot_reviews = Cache::get($trustpilot_reviews_cache_name);
                        } else {
                            $review_data = ReviewRetrivalService::fetchTrustPilotReviews($review->trustpilot_business_url,
                                $review->rapid_api_key);
                            //average rating for trust pilot
                            $average_rating          = 0;
                            $sum_of_ratings          = 0;
                            $best_trustpilot_rating  = 0;
                            $worst_trustpilot_rating = 5;
                            if (isset($review_data['data'])) {
                                foreach ($review_data['data']['rating_distribution'] as $rating => $count) {
                                    $sum_of_ratings += $rating * $count;
                                }
                                foreach ($review_data['data']['reviews'] as $reviewdata) {
                                    $rating = (int) $reviewdata['review_rating'];
                                    // Update best rating if current rating is higher
                                    if ($rating > $best_trustpilot_rating) {
                                        $best_trustpilot_rating = $rating;
                                    }
                                    // Update worst rating if current rating is lower
                                    if ($rating < $worst_trustpilot_rating) {
                                        $worst_trustpilot_rating = $rating;
                                    }
                                    $rating_schemas_trustpilot[] = [
                                        '@type'         => "Review",
                                        'author'        => [
                                            '@type' => "Person",
                                            'name'  => $reviewdata["consumer_name"]
                                        ],
                                        'datePublished' => Carbon::parse($reviewdata["review_time"])->format('Y-m-d'),
                                        "reviewBody"    => $reviewdata["review_text"],
                                        "name"          => $reviewdata["review_title"],
                                        'reviewRating'  => [
                                            '@type'       => "Rating",
                                            'ratingValue' => $rating,
                                        ],
                                    ];
                                }
                                // Calculate the average rating (avoid division by zero)
                                $average_rating     = $review_data['data']['total_reviews'] > 0 ? $sum_of_ratings / $review_data['data']['total_reviews'] : 0;
                                $trustpilot_reviews = [
                                    'reviews'        => $review_data['data']['reviews'],
                                    'best_rating'    => $best_trustpilot_rating,
                                    'worst_rating'   => $worst_trustpilot_rating,
                                    'review_count'   => $review_data['data']['total_reviews'],
                                    'review_link'    => $review->trustpilot_business_url,
                                    'average_rating' => round($average_rating, 1),
                                    'rating_schemas' => $rating_schemas_trustpilot
                                ];
                                Cache::put($trustpilot_reviews_cache_name, $trustpilot_reviews, now()->addDay());
                            }
                        }
                        if ($trustpilot_reviews) {
                            $review_count   += $trustpilot_reviews['review_count'];
                            $best_rating    = $trustpilot_reviews['best_rating'] > $best_rating ? $trustpilot_reviews['best_rating'] : $best_rating;
                            $worst_rating   = $trustpilot_reviews['worst_rating'] < $worst_rating ? $trustpilot_reviews['worst_rating'] : $worst_rating;
                            $rating_value   += ($trustpilot_reviews['average_rating'] * $trustpilot_reviews['review_count']);
                            $rating_schemas = array_merge($rating_schemas, $trustpilot_reviews['rating_schemas']);
                        }
                    }
                }
                return view('frontend.trip_detail', [
                    'agency'              => $agency,
                    'pageable'            => $pageable,
                    'seo'                 => $seo,
                    'faq_schemas'         => $faq_schemas,
                    'itineraries'         => $trip['itineraries'],
//                    'decodedtripDescription' => $decodedDescription,
                    'breadcrumbs'         => $breadcrumbs,
                    'breadcrumb_settings' => $breadcrumb_settings,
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
                    'currency_code'       => strtoupper($currency_code),
                    'highlight'           => $highlight,
                    'navigations'         => $agency->navigationMenuProvider(),
                    "seoMataHeaders"      => $seoMataHeaders,
                    "inquiryFormInfo"     => $inquiryFormInfo,
                    "related_trips"       => $related_trips,
                    "formId"              => $formId,
                    "tripadvisor_reviews" => $tripadvisor_reviews,
                    "google_reviews"      => $google_reviews,
                    "trustpilot_reviews"  => $trustpilot_reviews,
                    "review_label"        => $review_label,
                    "review_count"        => $review_count,
                    "rating_value"        => $review_count > 0 ? $rating_value / $review_count : 0,
                    "best_rating"         => $best_rating,
                    "worst_rating"        => $worst_rating,
                    "rating_schemas"      => $rating_schemas,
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


    private function getTripInfo($type, $trip, $type_slug)
    {
        switch (true) {
            case $type =='Duration'     || $type_slug == 'duration':
                return $trip->duration_value_day.' '.$trip->duration_type.($trip->duration_value_day > 1 ? 's' : '');
                break;
            case $type == 'Age Range'   || $type_slug == 'age-range':
                return $trip->age_range;
                break;
            case $type == 'Destination' || $type_slug == 'destination':
                return $trip->destinations->pluck('name')->toArray();
                break;
            case $type == 'Activities'  || $type_slug == 'activities':
                return $trip->activities->pluck('name')->toArray();
                break;
            case $type == 'Difficulty'   || $type_slug == 'difficulty':
                return $trip->difficultyLevel ? $trip->difficultyLevel->title : null;
                break;
            case $type == 'Group Size' || $type_slug == 'group-size':
                return count($trip->prices) ? [
                    $trip->prices->first()->min_pax, $trip->prices->first()->max_pax ?: 'Unlimited'
                ] : null;
                break;
            default:
                return null;
                break;
        }
    }

    private function getTripInfoLink($type, $trip, $seo, $home_page_url, $type_slug)
    {
        return match (true) {
            ($type == 'Destination' || $type_slug == 'destination') => $trip->destinations->map(function ($destination) use ($seo, $home_page_url) {
                return $destination->url;
//                    return $home_page_url . '/' . $seo->destination . '/' . $destination->slug . '/';
            }),
            ($type == 'Activities' || $type_slug == 'activities') => $trip->activities->map(function ($activity) use ($seo, $home_page_url) {
                return $home_page_url.'/'.$seo->activity.'/'.$activity->slug.'/';
            }),
            ($type == 'Difficulty' || $type_slug == 'difficulty') => $trip->difficultyLevel ? url($home_page_url . '/' . $seo->trip) . '?' . http_build_query(['difficulty' => $trip->difficultyLevel->slug]) : '#',
            default => '#',
        };
    }

    public function apiTest()
    {
        $trip = Trip::query()
            ->with([
                'galleries', 'itineraries.galleries', 'include_excludes', 'map', 'map.galleries',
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

    /**
     * @param $item
     * @param $value
     * @param  mixed  $trip
     * @param $seo
     * @param  string  $home_page_url
     * @return array
     */
    function getCustomizedTripInfoArr($item, $value, mixed $trip, $seo, string $home_page_url): array
    {
        return [
            'name'        => $item->name,
            'slug'        => $item->slug,
            'placeholder' => $item->placeholder,
            'type'        => $item->type,
            'tooltip'     => $item->name == 'Difficulty' ? ($trip->difficultyLevel ? $trip->difficultyLevel->description : null) : null,
            'icon'        => $item->name == 'Difficulty' ? ($trip->difficultyLevel ? $trip->difficultyLevel->icon : null) : $item->icon,
            'value'       => $value ?: $this->getTripInfo($item->name, $trip, $item->slug),
            'link'        => $this->getTripInfoLink($item->name, $trip, $seo, $home_page_url, $item->slug),
        ];
    }

    public function getFormDataAndId($className, $cacheName)
    {
        $formId   = null;
        $formInfo = [];
        if (Cache::has($cacheName)) {
            $formData = Cache::get($cacheName);
        } else {
            $formData = $className::filterByAgency()->first();
            Cache::put($cacheName, $formData??[], now()->addDay());
        }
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
