<?php

namespace App\CacheService;

use App\Http\Resources\Frontend\TripResource;
use App\Models\RatingReview;
use App\Models\Trip;
use App\Models\TripPrice;
use App\Services\Redis\Agency\RedisService;
use App\Services\Tour\TourService;
use App\Services\TripDate\NextDepartureService;
use App\Traits\AgencyHomePage;
use App\Traits\ValidatesClassName;
use Illuminate\Support\Facades\Log;

class TripCacheService extends BaseCacheService
{
    use ValidatesClassName, AgencyHomePage;
    protected $redisService;
    protected $tourService;
    protected $model = Trip::class;

    public function __construct()
    {
        parent::__construct();
        $this->redisService = new RedisService();
        $this->tourService = new TourService();
    }

    /**
     * Update the Redis cache for a given tour.
     *
     * @param $tour
     * @return void
     */
    public function updateCache($tour): void
    {
        try {
            $this->redisService->flushAll("homepage-tour-list");
            $tourDetails = $this->tourService->tripDetail($tour);
            if ($tourDetails) {
                try{
                    $trip = (new TripResource($tourDetails))->resolve();
                    $this->redisService->set("tours-$tour->slug", $trip);
                    $this->tripMinMaxPrice($tourDetails->agency_id);
                    $this->nextDepartures($tourDetails);
                    $this->separateRelations($tourDetails);
                    $this->pagable($tour);
                    $this->seoMetaHeader($tourDetails);
                    $this->faqSchemas($tourDetails);
                    $this->relatedTours($tour);
                    $this->userTripInfo($tour);
                    $this->customTripInfo($tour);
                    $this->durationValueDay($tour->agency_id);
                    $this->agencyTripPrice($tour->agency_id);
                    $this->updateReviewCache($tour, $tour->agency);
                }catch(\Exception $e){
                    Log::error('Error updating cache: ' . $e->getMessage(), ['exception' => $e]);
                }
                $this->updatePackageCache($tour);
            }
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            $this->resetCache($tour);
        }
    }
    private function updatePackageCache(Trip $tour)
    {
        $agency_path = $this->useAgencyHomePage();

        $tour->packages = $tour->packages->map(function ($package) use ($agency_path) {
//            $package->highlights = $package->highlights ? json_decode($package->highlights, false, 512, JSON_THROW_ON_ERROR) : null;
//            $package->description = $package->description ? json_decode($package->description, false, 512, JSON_THROW_ON_ERROR) : null;

            $package->galleries = $package->galleries?->map(function ($gallery) use ($agency_path) {
                $thumbnail_image = null;
                if (data_get($gallery, 'pivot.thumbnail_path')) {
                    $thumbnail_image = $agency_path.'/'.($gallery->pivot->thumbnail_path);
                } else {
                    if ($gallery->image) {
                        $thumbnail_image = $agency_path.'/'.$gallery->full_path;
                    }
                }
                $mobileThumbnail = null;
                if ($gallery->mobile_thumbnail) {
                    $mobileThumbnail = $agency_path.'/'.$gallery->mobile_thumbnail;
                }
                return [
                    'id'               => $gallery->id,
                    'image'            => $gallery->image ? $agency_path.'/'.$gallery->full_path : null,
                    'image_title'      => $gallery->title,
                    'image_caption'    => $gallery->caption,
                    'image_width'      => $gallery->width,
                    'image_height'     => $gallery->height,
                    'thumbnail_image'  => $thumbnail_image,
                    'mobile_thumbnail' => $mobileThumbnail,
                ];
            });
            return $package;
        });
        $this->redisService->set("$tour->slug-packages", $tour->packages);
    }
    public function agencyTripPrice($agencyID = '')
    {
        if ($agencyID) {
            $prices = TripPrice::whereHas(
                'Trip',
                function ($query) use ($agencyID) {
                    $query->whereAgencyId($agencyID);
                    $query->where('is_published', true);
                }
            )
                ->selectRaw('MAX(CAST(selling_price AS DECIMAL(10, 2))) AS maxPrice, MIN(CAST(selling_price AS DECIMAL(10, 2))) AS minPrice')
                ->where('is_default', true)
                ->first();
            $this->redisService->set('trip-prices', $prices);
        }
    }
    public function nextDepartures($tour): void
    {
        $pricing   = $tour->prices->where('is_default', 1)->first();

        $dates = $pricing ? NextDepartureService::setDuration($tour->duration_value_day, $tour->duration_type)
            ->setBufferTime($tour->buffer_time)
            ->setTripSlug($tour->slug)
            ->queryDomain($tour->agency_id)
            ->setDefaultPriceCategoryId($pricing->trip_price_category_id)
            ->dates($tour->id, 3) : '';

        $this->redisService->set("$tour->slug-next-departures", $dates);
    }
    public function separateRelations($tour): void
    {
        $this->redisService->set("$tour->slug-seo-setting", $tour->seoSetting);
        $this->redisService->set("$tour->slug-seo-social-setting", $tour->seoSocialSetting);
        $this->redisService->set("$tour->slug-faqs", $tour->faqs);
        $this->redisService->set("$tour->slug-galleries", $tour->galleries);
        $this->redisService->set("$tour->slug-map", $tour->map);
        $this->redisService->set("$tour->slug-itineraries", $tour->itineraries);
        $this->redisService->set("$tour->slug-include-excludes", $tour->include_excludes);
        $this->redisService->set("$tour->slug-prices", $tour->prices);
        $this->redisService->set("$tour->slug-cut-of-detail", $tour->cutOfDetail);
        $this->redisService->set("$tour->slug-destinations", $tour->destinations);
        $this->redisService->set("$tour->slug-activities", $tour->activities);
        $this->redisService->set("$tour->slug-difficulty-level", $tour->difficultyLevel);
        $this->redisService->set("$tour->slug-default-image", $tour->defaultImage);
        $this->redisService->set("$tour->slug-default-price", $tour->defaultPrice);
        $this->redisService->set("$tour->slug-review", $tour->ratingReviews);
    }

    public function pagable($tour): void
    {
        $pagable = $this->tourService->pagable($tour);
        $this->redisService->set("$tour->slug-pagable", $pagable);
    }

    public function seoMetaHeader($tour): void
    {
        $seoMetaHeader = $this->tourService->seoMetaHeader($tour);
        $this->redisService->set("$tour->slug-seo-meta-header", $seoMetaHeader);
    }

    public function faqSchemas($tour): void
    {
        $faqSchemas = $this->tourService->faqSchemas($tour);
        $this->redisService->set("$tour->slug-faq-schemas", $faqSchemas);
    }

    public function relatedTours($tour): void
    {
        $relatedTours = $this->tourService->relatedTours($tour);
        foreach ($relatedTours as $relatedTour) {
            $tours = $relatedTours
            ->where('id', '!=', $relatedTour->id)
            ->take(6);
            $this->redisService->set("$relatedTour->slug-related-tours", $tours);
        }
    }
    public function userTripInfo($tour): void
    {
        $userTripInfo = $this->tourService->userTripInfo($tour);
        $this->redisService->set("$tour->slug-user-trip-info", $userTripInfo);
    }
    public function customTripInfo($tour): void
    {
        $customTripInfo = $this->tourService->customTripInfo($tour);
        $this->redisService->set("$tour->slug-custom-trip-info", $customTripInfo);
    }
    public function durationValueDay($agency_id): void
    {
        $durations = Trip::query()
            ->where('agency_id', $agency_id)
            ->where('duration_value_day', '<>', null)
            ->where('is_published', true)
            ->select('duration_value_day')
            ->orderBy('duration_value_day')
            ->groupBy('duration_value_day')
            ->get()
            ->pluck('duration_value_day');
        $this->redisService->set("duration_days_value", $durations);
    }
    public function tripMinMaxPrice($agency_id): void
    {
        $prices = TripPrice::whereHas(
            'Trip',
            function ($query) use ($agency_id) {
                $query->whereAgencyId($agency_id);
                $query->where('is_published', true);
            }
        )
            ->selectRaw('MAX(CAST(selling_price AS DECIMAL(10, 2))) AS maxPrice, MIN(CAST(selling_price AS DECIMAL(10, 2))) AS minPrice')
            ->where('is_default', true)
            ->first();
        $this->redisService->set("trip-min-max-price", $prices);
    }

    public function updateReviewCache($tour,$agency): void
    {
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
        $trip_slug = $tour['slug'] ?? $tour->slug;
        if ($review = $agency->review) {
            $reviewTypes = [];
            if ((bool) $review->show_tripadvisor_review) {
                $reviewTypes[] = 'tripadvisor';
            }
            if ((bool) $review->show_google_review) {
                $reviewTypes[] = 'google';
            }
            if ((bool) $review->show_trustpilot_review) {
                $reviewTypes[] = 'trustpilot';
            }
            $review_label = $review->review_label;
            $trip_id = $tour['id'] ?? $tour->id;
            $show_review = $tour['show_review'] ?? $tour->show_review;
            $tripReviews = RatingReview::where('agency_id', $agency->id)->where('disable_review', false)->with('images')->whereHas('trips', function ($query) use ($trip_id) {
                $query->where('trip_id', $trip_id);
            })->whereIn('type', $reviewTypes)->orderBy('review_time', 'desc')->get();
            $show_google_review = $review->show_google_review;
            $show_tripadvisor_review = $review->show_tripadvisor_review;
            $show_trustpilot_review = $review->show_trustpilot_review;
            if ($show_review) {
                if ($tripReviews->count() > 0) {
                    if ((bool) $review->show_tripadvisor_review) {
                        $tripadvisor_reviews = RatingReview::where('agency_id', $agency->id)->where('disable_review', false)->with('images')->whereHas('trips', function ($query) use ($trip_id) {
                            $query->where('trip_id', $trip_id);
                        })->where('type', 'tripadvisor')->orderBy('review_time', 'desc')->get();
                    }
                    if ((bool) $review->show_google_review) {
                        $google_reviews = RatingReview::where('agency_id', $agency->id)->where('disable_review', false)->with('images')->whereHas('trips', function ($query) use ($trip_id) {
                            $query->where('trip_id', $trip_id);
                        })->where('type', 'google')->orderBy('review_time', 'desc')->get();
                    }
                    if ((bool) $review->show_trustpilot_review) {
                        $trustpilot_reviews = RatingReview::where('agency_id', $agency->id)->where('disable_review', false)->with('images')->whereHas('trips', function ($query) use ($trip_id) {
                            $query->where('trip_id', $trip_id);
                        })->where('type', 'trustpilot')->orderBy('review_time', 'desc')->get();
                    }
                }else{
                    if ((bool) $review->show_tripadvisor_review) {
                        $tripadvisor_reviews = RatingReview::where('agency_id', $agency->id)->where('disable_review', false)->with('images')->where('type', 'tripadvisor')->orderBy('review_time', 'desc')->get();
                    }
                    if ((bool) $review->show_google_review) {
                        $google_reviews = RatingReview::where('agency_id', $agency->id)->where('disable_review', false)->with('images')->where('type', 'google')->orderBy('review_time', 'desc')->get();
                    }
                    if ((bool) $review->show_trustpilot_review) {
                        $trustpilot_reviews = RatingReview::where('agency_id', $agency->id)->where('disable_review', false)->with('images')->where('type', 'trustpilot')->orderBy('review_time', 'desc')->get();
                    }
                }

                if ($tripadvisor_reviews && $tripadvisor_reviews->count()) {
                    $average_rating = 0;
                    $best_tripadvisor_rating  = $tripadvisor_reviews->max('rating');
                    $worst_tripadvisor_rating = $tripadvisor_reviews->min('rating');
                    $average_rating = $tripadvisor_reviews->avg('rating');
                    $rating_schemas_tripadvisor = [];
                    foreach ($tripadvisor_reviews as $reviewdata) {
                        $rating                       = (int) $reviewdata->rating;
                        $rating_schemas_tripadvisor[] = [
                            '@type'         => "Review",
                            "reviewBody"    => $reviewdata->description,
                            'author'        => [
                                '@type' => "Person",
                                'name'  => $reviewdata->username,
                            ],
                            'datePublished' => $reviewdata->review_time->format("Y-m-d"),
                            'reviewRating'  => [
                                '@type'       => "Rating",
                                'ratingValue' => $rating,
                            ],
                            "publisher"=> [
                                "@type" => "Organization",
                                "name"  => $agency->title
                            ]
                        ];
                    }
                    $tripadvisor_reviews = [
                        'reviews'        => $tripadvisor_reviews,
                        'best_rating'    => $best_tripadvisor_rating,
                        'worst_rating'   => $worst_tripadvisor_rating,
                        'review_count'   => $tripadvisor_reviews->count(),
                        'review_link'    => $review->tripadvisor_business_url?str_replace(" ","", $review->tripadvisor_business_url):null,
                        'average_rating' => round($average_rating, 1),
                        'rating_schemas' => $rating_schemas_tripadvisor
                    ];
                    if ($tripadvisor_reviews) {
                        $review_count   += $tripadvisor_reviews['review_count'];
                        $best_rating    = $tripadvisor_reviews['best_rating'];
                        $worst_rating   = $tripadvisor_reviews['worst_rating'];
                        $rating_value   += ($tripadvisor_reviews['average_rating'] * $tripadvisor_reviews['review_count']);
                        $rating_schemas = array_merge($rating_schemas, $tripadvisor_reviews['rating_schemas']);
                    }

                }else{
                    $tripadvisor_reviews = null;
                }

                if ($google_reviews && $google_reviews->count() > 0) {
                    $average_rating = $google_reviews->avg('rating');
                    $best_google_rating  = $google_reviews->max('rating');
                    $worst_google_rating = $google_reviews->min('rating');
                    $rating_schemas_google = [];
                    foreach ($google_reviews as $reviewdata) {
                        $rating = (int) $reviewdata->rating;
                        $rating_schemas_google[] = [
                            '@type'         => "Review",
                            'author'        => [
                                '@type' => "Person",
                                'name'  => $reviewdata->username
                            ],
                            'datePublished' => $reviewdata->review_time->format("Y-m-d"),
                            "reviewBody"    => $reviewdata->description,
                            "name"          => $reviewdata->title,
                            'reviewRating'  => [
                                '@type'       => "Rating",
                                'ratingValue' => $rating,
                            ],
                        ];
                    }
                    $google_reviews = [
                        'reviews'        => $google_reviews,
                        'best_rating'    => $best_google_rating,
                        'worst_rating'   => $worst_google_rating,
                        'review_count'   => $google_reviews->count(),
                        'review_link'    => "https://www.google.com/maps/search/?api=1&query=Google&query_place_id=$review->google_place_id",
                        'average_rating' => round($average_rating, 1),
                        'rating_schemas' => $rating_schemas_google
                    ];
                    if ($google_reviews) {
                        $review_count   += $google_reviews['review_count'];
                        $best_rating    = $google_reviews['best_rating'] > $best_rating ? $google_reviews['best_rating'] : $best_rating;
                        $worst_rating   = $google_reviews['worst_rating'] < $worst_rating ? $google_reviews['worst_rating'] : $worst_rating;
                        $rating_value   += ($google_reviews['average_rating'] * $google_reviews['review_count']);
                        $rating_schemas = array_merge($rating_schemas, $google_reviews['rating_schemas']);
                    }
                }else{
                    $google_reviews = null;
                }
                if ($trustpilot_reviews && $trustpilot_reviews->count() > 0) {
                    $average_rating = $trustpilot_reviews->avg('rating');
                    $best_trustpilot_rating  = $trustpilot_reviews->max('rating');
                    $worst_trustpilot_rating = $trustpilot_reviews->min('rating');
                    $rating_schemas_trustpilot = [];
                    foreach ($trustpilot_reviews as $reviewdata) {
                        $rating = (int) $reviewdata->rating;
                        $rating_schemas_trustpilot[] = [
                            '@type'         => "Review",
                            'author'        => [
                                '@type' => "Person",
                                'name'  => $reviewdata->username
                            ],
                            'datePublished' => $reviewdata->review_time->format("Y-m-d"),
                            "reviewBody"    => $reviewdata->description,
                            "name"          => $reviewdata->title,
                            'reviewRating'  => [
                                '@type'       => "Rating",
                                'ratingValue' => $rating,
                            ],
                        ];
                    }
                    $trustpilot_reviews = [
                        'reviews'        => $trustpilot_reviews,
                        'best_rating'    => $best_trustpilot_rating,
                        'worst_rating'   => $worst_trustpilot_rating,
                        'review_count'   => $trustpilot_reviews->count(),
                        'review_link'    => $review->trustpilot_business_url?str_replace(" ","", $review->trustpilot_business_url):null,
                        'average_rating' => round($average_rating, 1),
                        'rating_schemas' => $rating_schemas_trustpilot
                    ];
                    if ($trustpilot_reviews) {
                        $review_count   += $trustpilot_reviews['review_count'];
                        $best_rating    = $trustpilot_reviews['best_rating'] > $best_rating ? $trustpilot_reviews['best_rating'] : $best_rating;
                        $worst_rating   = $trustpilot_reviews['worst_rating'] < $worst_rating ? $trustpilot_reviews['worst_rating'] : $worst_rating;
                        $rating_value   += ($trustpilot_reviews['average_rating'] * $trustpilot_reviews['review_count']);
                        $rating_schemas = array_merge($rating_schemas, $trustpilot_reviews['rating_schemas']);
                    }
                }else{
                    $trustpilot_reviews = null;
                }
            }
        }
        $this->redisService->set(
            "$trip_slug-review",
            [
                "review_label"        => $review_label,
                "tripadvisor_reviews" => $tripadvisor_reviews,
                "google_reviews"      => $google_reviews,
                "trustpilot_reviews"  => $trustpilot_reviews,
                "review_count"        => $review_count,
                "rating_value"        => $review_count > 0 ? $rating_value / $review_count : 0,
                "best_rating"         => $best_rating,
                "worst_rating"        => $worst_rating,
                "rating_schemas"      => $rating_schemas
            ]
        );
    }

    public function resetCache($tour): void
    {
        $this->redisService->delete("tours-$tour->slug");
        $this->redisService->delete("$tour->slug-seo-setting");
        $this->redisService->delete("$tour->slug-seo-social-setting");
        $this->redisService->delete("$tour->slug-faqs");
        $this->redisService->delete("$tour->slug-galleries");
        $this->redisService->delete("$tour->slug-map");
        $this->redisService->delete("$tour->slug-itineraries");
        $this->redisService->delete("$tour->slug-include-excludes");
        $this->redisService->delete("$tour->slug-prices");
        $this->redisService->delete("$tour->slug-packages");
        $this->redisService->delete("$tour->slug-cut-of-detail");
        $this->redisService->delete("$tour->slug-destinations");
        $this->redisService->delete("$tour->slug-activities");
        $this->redisService->delete("$tour->slug-difficulty-level");
        $this->redisService->delete("$tour->slug-default-image");
        $this->redisService->delete("$tour->slug-default-price");
        $this->redisService->delete("$tour->slug-pagable");
        $this->redisService->delete("$tour->slug-seo-meta-header");
        $this->redisService->delete("$tour->slug-faq-schemas");
        $this->redisService->delete("$tour->slug-related-tours");
        $this->redisService->delete("$tour->slug-user-trip-info");
        $this->redisService->delete("$tour->slug-custom-trip-info");
        $this->redisService->delete("$tour->slug-next-departures");
        $this->redisService->delete("$tour->slug-review");
        $this->redisService->delete("$tour->slug-custom-tour-tab");
        $this->redisService->delete("trip-min-max-price");
        $this->redisService->delete("trip-prices");
        $this->redisService->flushAll("homepage-tour-list");
    }
}
