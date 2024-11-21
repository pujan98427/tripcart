<?php

namespace App\Http\Controllers\Preview;

use App\Http\Controllers\Controller;
use App\Http\Resources\Frontend\TripResource;
use App\Http\Resources\SeoMapper;
use App\Models\Agency;
use App\Models\CustomForm;
use App\Models\CustomTripInfo;
use App\Models\Trip;
use App\Models\TripHighlight;
use App\Models\TripInquiryForm;
use App\Models\TripSoldOutForm;
use App\Models\UserTripInfo;
use App\Services\Form\CustomFormService;
use App\Services\ReviewRetrivalService;
use App\Traits\AgencyHomePage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class TripController extends Controller
{
    use AgencyHomePage;

    public function __construct(private readonly CustomFormService $formService) {}
    public function tripDetail(Request $request, $slug)
    {
        if (session()->has('payment-success-trip')) {
            session()->forget('payment-success-trip');
        }
        $trip_url = explode('/', $request->path())[1];

        $agency = Agency::with([
            "defaultOfManyMenu" => fn($q) => $q->with([
                'menus' => fn($q) => $q->with('submenus.submenus')->whereNull('parent_id')
            ]),
            "seo"
        ])->filterByDomain()->first();

        /*
         * Trip Highlight
         */
        $highlight           = null;
        $highlightData = TripHighlight::where('agency_id', $agency->id)->first();
        if ($highlightData) {
            $highlight = $highlightData->description;
        }

        $seo      = $agency->seo;
        $currency = $agency->currency;
        if ($trip_url === $seo->trip) {
            $trip = Trip::with(["seoSetting", "seoSocialSetting.galleries", 'galleries', 'include_excludes', 'map','map.galleries', 'itineraries.galleries', 'prices' => fn($query) => $query->with('groupDiscounts'), 'cutOfDetail'])->where('agency_id', $agency->id)->whereSlug($slug)->first();
            if ($trip) {
                if($trip->is_published){
                    return redirect(route('trip.detail',$trip->slug));
                }
                if (session()->has('agencyKey') && session('agencyKey') == sha1($trip->agency_id)) {
                    $seoMataHeaders = [];
                    $seoMataHeader  = $trip->seoSetting?: new \stdClass();
                    if ($trip->seoSocialSetting) {
                        $seoMataHeader->socialSettings = $trip->seoSocialSetting;
                        $mapper                        = new SeoMapper();
                        $seoMataHeaders                = $mapper->toArray($seoMataHeader);
                    }

                    $faq_schemas = [];
                    if ($trip->faqs->count()) {
                        foreach ($trip->faqs as $faq) {
                            if ($faq->faqable?->description) {
                                $answer        = data_get((json_decode($faq->faqable->description, true) ?? [])["blocks"], "0.data.text");
                                $faq_schemas[] = [
                                    '@type'    => "Question",
                                    'name' => $faq->faqable->title,
                                    'acceptedAnswer'   => [
                                        '@type'    => "Answer",
                                        'text' => $answer
                                    ],
                                ];
                            }
                        }
                    }

                    $breadcrumb_settings = ['enabled' => $seo->is_breadcrumb_enabled, 'separator' => $seo->breadcrumb_separator];
                    $home_page_url       = $this->useAgencyHomePage($agency);
                    $breadcrumbs = [
                        [
                            'url'   => $home_page_url,
                            'label' => $seo->homepage_label ?: 'Home'
                        ],
                        [
                            'url'   => $home_page_url . '/' . $seo->trip . '/' ?? 'trip',
                            'label' => 'Tour'
                        ],
                        [
                            'url'   => null,
                            'label' => "$trip->name"
                        ]
                    ];

                    $savedInfos = UserTripInfo::with("infoable")->where('trip_id', $trip->id)->orderBy('order')->get()->map(function ($item) use ($trip, $seo, $home_page_url) {
                        if ($item->infoable) {
                            return [
                                'name'        => $item->infoable->name,
                                'slug'        => $item->infoable->slug,
                                'placeholder' => $item->infoable->placeholder,
                                'type'        => $item->infoable->type,
                                'tooltip'     => $item->infoable->name == 'Difficulty' ? ($trip->difficultyLevel ? $trip->difficultyLevel->description : null) : null,
                                'icon'        => $item->infoable->name == 'Difficulty' ? ($trip->difficultyLevel ? $trip->difficultyLevel->icon : null) : $item->infoable->icon,
                                'value'       => $item->value ?: $this->getTripInfo($item->infoable->name, $trip),
                                'link'        => $this->getTripInfoLink($item->infoable->name, $trip, $seo->destination, $seo->activity, $home_page_url),
                            ];
                        }
                    });
                    if (count($savedInfos) < 1) {
                        $savedInfos = CustomTripInfo::where('agency_id', $agency->id)->whereStatus(true)->orderBy('order')->get()->map(function ($item) use ($trip, $seo, $home_page_url) {
                            return [
                                'name'        => $item->name,
                                'slug'        => $item->slug,
                                'placeholder' => $item->placeholder,
                                'type'        => $item->type,
                                'tooltip'     => $item->name == 'Difficulty' ? ($trip->difficultyLevel ? $trip->difficultyLevel->description : null) : null,
                                'icon'        => $item->name == 'Difficulty' ? ($trip->difficultyLevel ? $trip->difficultyLevel->icon : null) : $item->icon,
                                'value'       => $item->value ?: $this->getTripInfo($item->name, $trip),
                                'link'        => $this->getTripInfoLink($item->name, $trip, $seo->destination, $seo->activity, $home_page_url),
                            ];
                        });
                    }
                    $related_trips = Trip::query()
                        ->with(['destinations', 'defaultImage', 'defaultPrice', 'difficultyLevel'])
                        ->where([
                            'initial_factory' => false,
                            'is_active' => true,
                            'agency_id' => $agency->id,
                        ])
                        ->whereHas('destinations', function ($query) use ($trip) {
                            $query->whereIn('trip_destinations.id', $trip['destinations']->pluck('id'));
                        })
                        ->whereNotIn('id', [$trip->id])
                        ->limit(3)
                        ->orderBy('created_at', 'desc')
                        ->get();
                    $trip = (new TripResource($trip))->resolve();

                $infquiryFormData = $this->getFormIdAndData(TripInquiryForm::filterByAgency()->first());
                $soldOutFormData = $this->getFormIdAndData(TripSoldOutForm::filterByAgency()->first());

                // Get the form info and form id for inquiry and sold out form
                $inquiryFormInfo = $infquiryFormData['formInfo'];
                $formId = $infquiryFormData['formId'];
                $soldOutFormInfo = $soldOutFormData['formInfo'];
                $soldOutFormId = $soldOutFormData['formId'];

                // Getting the site key of recaptcha
                $feature = $agency->feature;
                $siteKey = $feature && $feature->is_reCaptcha_enabled && $feature->reCaptcha_site_key ? Crypt::decryptString($feature->reCaptcha_site_key) : null;

                    $review_label = null;
                $tripadvisor_reviews = null;
                $google_reviews = null;
                $trustpilot_reviews = null;
                if ($review = $agency->review) {
                    $review_label = $review->review_label;
                    if ($review && $review->show_tripadvisor_review) {
                        //check if the tripadvisor reviews are stored in cache or not, if yes retrieve from cache else retrieve from api and then store in cache
                        $review_data = ReviewRetrivalService::fetchTripadvisorReviews($review->tripadvisor_business_url, $review->rapid_api_key);
                        //get average rating from the reviews
                        $average_rating = 0;
                        if (isset($review_data['data'])) {
                            if (count($review_data['data']) > 0) {
                                $average_rating = array_sum(array_column($review_data['data'], 'rating')) / count($review_data['data']);
                            }
                            $tripadvisor_reviews = [
                                'reviews' => $review_data['data'],
                                'review_count' => $review_data['paging']['total_results'],
                                'review_link' => $review->tripadvisor_business_url,
                                'average_rating' => round($average_rating,1)
                            ];
                        }
                    }
                    if ($review && $review->show_google_review) {
                        $review_data = ReviewRetrivalService::fetchGoogleReviews($review->google_place_id, $review->rapid_api_key);
                        if (isset($review_data['data'])) {
                            $average_rating = 0;
                            if (($review_data['data']['rating']) > 0) {
                                $average_rating = $review_data['data']['rating'];
                            }
                            $google_reviews = [
                                'reviews' => $review_data['data']['reviews'],
                                'review_count' => $review_data['data']['review_count'],
                                'review_link' => $review_data['data']['place_link'],
                                'average_rating' => round($average_rating,1)
                            ];
                        }
                    }
                    if ($review && $review->show_trustpilot_review) {
                        $review_data = ReviewRetrivalService::fetchTrustPilotReviews($review->trustpilot_business_url, $review->rapid_api_key);
                            //average rating for trust pilot
                            $average_rating = 0;
                            $sum_of_ratings = 0;
                            if (isset($review_data['data'])) {
                                foreach ($review_data['data']['rating_distribution'] as $rating => $count) {
                                    $sum_of_ratings += $rating * $count;
                                }
                                // Calculate the average rating (avoid division by zero)
                                $average_rating =$review_data['data']['total_reviews'] > 0 ? $sum_of_ratings / $review_data['data']['total_reviews'] : 0;
                                $trustpilot_reviews = [
                                    'reviews' => $review_data['data']['reviews'],
                                    'review_count' => $review_data['data']['total_reviews'],
                                    'review_link' => $review->trustpilot_business_url,
                                    'average_rating' => round($average_rating,1)
                                ];
                            }
                    }
                }
                    return view('frontend.trip_detail', [
                        'seo'                    => $seo,
                        'faq_schemas'            => $faq_schemas,
                        'itineraries'            => $trip['itineraries'],
                        'tripType'              => $trip['type'],
                        'hours'              => $trip['hours'],
                        'minutes'              => $trip['minutes'],
                        'breadcrumbs'            => $breadcrumbs,
                        'breadcrumb_settings'    => $breadcrumb_settings,
                        'tripTitle'              => $trip['title'],
                        'durationType'           => $trip['duration_type'],
                        'itinerary_title'        => $trip['itinerary_title'],
                        'tripDescription'        => $trip['description'],
                        'tripInfos'              => $savedInfos,
                        'pricing'                => $trip['pricing'],
                        'galleries'              => $trip['galleries'],
                        'slide_galleries'        => $trip['slide_galleries'],
                        'hasIncludeExcludes'     => $trip['hasIncludeExcludes'],
                        'includeExcludes'        => $trip['includeExcludes'],
                        'map'                    => $trip['map'],
                        'faq_section_title'      => $trip['faq_section_title'],
                        'faqs'                   => $trip['faqs'],
                        'other_info'             => $trip['other_info'],
                        'dates'                  => $trip['dates'],
                        'cutOfDetail'            => $trip['cutOfDetail'],
                        'groupDiscounts'         => $trip['groupDiscounts'],
                        'currency'               => $currency,
                        'highlight'              => $highlight,
                        'navigations'            => $agency->navigationMenuProvider(),
                        "seoMataHeaders"         => $seoMataHeaders,
                        "inquiryFormInfo"         => $inquiryFormInfo,
                        "related_trips"         => $related_trips,
                        "formId"                => $formId,
                        "preview"               => true,
                        "tripadvisor_reviews"    => $tripadvisor_reviews,
                        "google_reviews"         => $google_reviews,
                        "trustpilot_reviews"     => $trustpilot_reviews,
                        "review_label"           => $review_label,
                        "soldOutFormInfo"        => $soldOutFormInfo,
                        "soldOutFormId"          => $soldOutFormId,
                        "siteKey"                => $siteKey,
                    ]);
                }
            }
        }
        abort(404);
    }


    private function getTripInfo($type, $trip)
    {
        switch ($type) {
            case 'Duration':
                return $trip->duration_value_day . ' ' . $trip->duration_type . ($trip->duration_value_day > 1 ? 's' : '');
                break;
            case 'Age Range':
                return $trip->age_range;
                break;
            case 'Destination':
                return $trip->destinations->pluck('name')->toArray();
                break;
            case 'Activities':
                return $trip->activities->pluck('name')->toArray();
                break;
            case 'Difficulty':
                return $trip->difficultyLevel ? $trip->difficultyLevel->title : null;
                break;
            case 'Group Size':
                return count($trip->prices) ? [$trip->prices->first()->min_pax, $trip->prices->first()->max_pax ?: 'Unlimited'] : null;
                break;
            default:
                return null;
                break;
        }
    }

    private function getTripInfoLink($type, $trip, $destination_slug, $activity_slug, $home_page_url)
    {
        switch ($type) {
            case 'Destination':
                return $trip->destinations->map(function ($destination) use ($destination_slug, $home_page_url) {
                    return $home_page_url . '/' . $destination_slug . '/' . $destination->slug . '/';
                });
                break;
            case 'Activities':
                return $trip->activities->map(function ($activity) use ($activity_slug, $home_page_url) {
                    return $home_page_url . '/' . $activity_slug . '/' . $activity->slug . '/';
                });
                break;
            default:
                return '#';
                break;
        }
    }

    public function getFormIdAndData($form)
    {
        $formInfo = [];
        $formId = null;
        if ($form) {
            $customForm = $this->formService->showClient($form);
            // Sending the custom form id to the frontend
            $customFormData = CustomForm::with('fields')->find($form->custom_form_id);
            $formId = $customFormData && $customFormData->fields && count($customFormData->fields) > 0 ? $customFormData->fields->first()->id : null;
            if ($customForm) {
                $formInfo = $customForm;
            }
        }
        return [
            'formInfo' => $formInfo,
            'formId' => $formId
        ];
    }
}
