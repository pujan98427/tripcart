<?php

namespace App\CacheService;

use App\Models\Agency;
use App\Services\Redis\Agency\RedisService;
use App\Traits\ValidatesClassName;
use App\Services\Booking\BookingService;
use App\Services\ReviewRetrivalService;
use App\Traits\AgencyHomePage;
use Carbon\Carbon;

class AgencyCacheService extends BaseCacheService
{
    use ValidatesClassName, AgencyHomePage;
    protected $redisService;
    protected $model = Agency::class;

    public function __construct()
    {
        parent::__construct();
        $this->redisService = new RedisService();
    }

    /**
     * Update the Redis cache for a given agency.
     *
     * @param $agency
     * @return void
     */
    public function updateCache($agency): void
    {
        if($agency){
            $agency = $agency->load(['countryDetails', 'agencyValues', "defaultOfManyMenu" => fn($q) => $q->with([
                'menus' => fn($q) => $q->with('submenus.submenus')->whereNull('parent_id')
            ]), "seo", "feature"]);
            $this->redisService->set('agency', $agency);
            $currencyCode = BookingService::getCodeBasedOnSymbol($agency->currency);
            $this->redisService->set('currency', $agency->currency);
            $this->redisService->set('currency-code', $currencyCode);
            $this->redisService->set('seo', $agency->seo);
            $this->redisService->set('breadcrumb-settings', [
                'enabled' => $agency->seo->is_breadcrumb_enabled,
                'separator' => $agency->seo->breadcrumb_separator
            ]);
            $this->redisService->set('home-page-url', $this->useAgencyHomePage($agency));
            $this->redisService->set('feature', $agency->feature);
            $this->updateReviewCache($agency);
        }
    }
    public function updateReviewCache($agency): void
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
        if ($review = $agency->review) {
            $review_label = $review->review_label;
            if ($review && $review->show_tripadvisor_review) {
                //check if the tripadvisor reviews are stored in cache or not, if yes retrieve from cache else retrieve from api and then store in cache
                $review_data = ReviewRetrivalService::fetchTripadvisorReviews(
                    $review->tripadvisor_business_url,
                    $review->rapid_api_key
                );
                //get average rating from the reviews
                $average_rating = 0;
                if (isset($review_data['data'])) {
                    if (count($review_data['data']) > 0) {
                        $average_rating = array_sum(array_column(
                            $review_data['data'],
                            'rating'
                        )) / count($review_data['data']);
                    }
                    $best_tripadvisor_rating  = 0;
                    $worst_tripadvisor_rating = 5;
                    $rating_schemas_tripadvisor = [];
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
                $review_data = ReviewRetrivalService::fetchGoogleReviews(
                    $review->google_place_id,
                    $review->rapid_api_key
                );
                if (isset($review_data['data'])) {
                    $average_rating = 0;
                    if (($review_data['data']['rating']) > 0) {
                        $average_rating = $review_data['data']['rating'];
                    }
                    $best_google_rating  = 0;
                    $worst_google_rating = 5;
                    $rating_schemas_google = [];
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
                $review_data = ReviewRetrivalService::fetchTrustPilotReviews(
                    $review->trustpilot_business_url,
                    $review->rapid_api_key
                );
                //average rating for trust pilot
                $average_rating          = 0;
                $sum_of_ratings          = 0;
                $best_trustpilot_rating  = 0;
                $worst_trustpilot_rating = 5;
                if (isset($review_data['data'])) {
                    $rating_schemas_trustpilot = [];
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
        $this->redisService->set(
            'reviews',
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
    public function resetCache($agency): void {
        $this->redisService->delete('agency');
        $this->redisService->delete('currency');
        $this->redisService->delete('currency-code');
        $this->redisService->delete('seo');
        $this->redisService->delete('breadcrumb-settings');
        $this->redisService->delete('home-page-url');
        $this->redisService->delete('feature');
        $this->redisService->delete('reviews');
    }
}
