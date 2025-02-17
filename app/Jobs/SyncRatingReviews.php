<?php

namespace App\Jobs;

use App\Models\Agency;
use App\Models\RatingReview;
use App\Enums\ReviewType;
use App\Models\RatingReviewImage;
use App\Services\ReviewRetrivalService;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SyncRatingReviews implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $agency;

    public function __construct(Agency $agency)
    {
        $this->agency = $agency;
    }

    public function handle(ReviewRetrivalService $reviewService)
    {
        try {
            \DB::beginTransaction();

            // Delete existing rating reviews for the agency
            RatingReview::where('agency_id', $this->agency->id)->delete();

            if ($this->agency->review->show_google_review) {
                $googleReviews = $reviewService->fetchGoogleReviews(
                    $this->agency->review->google_place_id,
                    $this->agency->review->rapid_api_key,
                    true
                );

                if ($googleReviews) {
                    $google_reviews = $googleReviews;
                    foreach ($google_reviews as $reviews) {
                        foreach ($reviews as $google_review) {
                            $ratingReview = RatingReview::create([
                                'type' => ReviewType::GOOGLE,
                                'agency_id' => $this->agency->id,
                                'username' => $google_review['user_name'],
                                'rating' => $google_review['review_rate'],
                                'title' => null,
                                'description' => $google_review['review_text'],
                                'user_avatar' => $google_review['user_avatar'] ?? null,
                                'review_time' => Carbon::createFromTimestamp($google_review["review_timestamp"] / 1000000)->format("Y-m-d H:i:s"),
                            ]);
                            if (array_key_exists("review_photos", $google_review)) {
                                foreach ($google_review["review_photos"] as $photo) {
                                    RatingReviewImage::create([
                                        'rating_review_id' => $ratingReview->id,
                                        'image_path' => $photo,
                                    ]);
                                }
                            }
                        }
                    }
                }
            }

            if ($this->agency->review->show_tripadvisor_review) {
                $tripadvisorReviews = $reviewService->fetchTripadvisorReviews(
                    $this->agency->review->tripadvisor_business_url,
                    $this->agency->review->rapid_api_key,
                    true
                );
                
                if ($tripadvisorReviews) {
                    $tripadvisor_reviews = $tripadvisorReviews['data'];
                    foreach ($tripadvisor_reviews as $tripadvisor_review) {
                        $ratingReview = RatingReview::create([
                            'type' => ReviewType::TRIPADVISOR,
                            'agency_id' => $this->agency->id,
                            'username' => $tripadvisor_review["user"]["name"] ? $tripadvisor_review["user"]["name"] : $tripadvisor_review["user"]["username"],
                            'rating' => $tripadvisor_review['rating'],
                            'title' => $tripadvisor_review['title'],
                            'description' => $tripadvisor_review['text'],
                            'user_avatar' => $tripadvisor_review["user"]["avatar"]["small"]["url"],
                            'review_time' => Carbon::parse($tripadvisor_review["published_date"]),
                        ]);
                        if (array_key_exists("photos", $tripadvisor_review)) {
                            foreach ($tripadvisor_review["photos"] as $photo) {
                                if ($photo && array_key_exists("images", $photo) && array_key_exists("large", $photo["images"])) {
                                    RatingReviewImage::create([
                                        'rating_review_id' => $ratingReview->id,
                                        'image_path' => $photo["images"]["large"]["url"]
                                    ]);
                                }
                            }
                        }
                    }
                }
            }

            if ($this->agency->review->show_trustpilot_review) {
                $trustpilotReviews = $reviewService->fetchTrustPilotReviews(
                    $this->agency->review->trustpilot_business_url,
                    $this->agency->review->rapid_api_key,
                    true
                );
                if ($trustpilotReviews) {
                    $trustpilot_reviews = $trustpilotReviews['data'];
                    foreach ($trustpilot_reviews as $trustpilot_review) {
                        if (array_key_exists("consumer_image", $trustpilot_review)) {
                            $image = $trustpilot_review["consumer_image"];
                        }else{
                            $imgName = Str::substr($trustpilot_review["consumer_name"], 0, 1);
                            $image = "https://ui-avatars.com/api/?name=$imgName&size=40&rounded=true&background=EAECF0&color=556575";
                        }
                        $ratingReview = RatingReview::create([
                            'type' => ReviewType::TRUSTPILOT,
                            'agency_id' => $this->agency->id,
                            'username' => $trustpilot_review['consumer_name'],
                            'rating' => $trustpilot_review['review_rating'],
                            'title' => $trustpilot_review['review_title'],
                            'description' => $trustpilot_review['review_text'],
                            'user_avatar' => $image,
                            'review_time' => Carbon::parse($trustpilot_review["review_time"]),
                        ]);
                    }
                }
            }

            \DB::commit();
        } catch (\Exception $e) {
            \DB::rollBack();
            Log::error('Error syncing rating reviews: ' . $e->getMessage());
            throw $e;
        }
    }
} 