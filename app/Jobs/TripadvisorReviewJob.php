<?php

namespace App\Jobs;

use App\Enums\ReviewType;
use App\Models\RatingReview;
use App\Models\RatingReviewImage;
use App\Services\TripadvisorRatingRetrivalService;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class TripadvisorReviewJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public $pageId;
    public $rapidapikey;
    public $remainingReviews;
    public $tripadvisor_offset;
    public $agency;
    public function __construct($pageId, $rapidapikey, $remainingReviews, $tripadvisor_offset, $agency)
    {
        $this->pageId = $pageId;
        $this->rapidapikey = $rapidapikey;
        $this->remainingReviews = $remainingReviews;
        $this->tripadvisor_offset = $tripadvisor_offset;
        $this->agency = $agency;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $allReviews = [];
        $limit = 20;
        $allReviews = [];
        $result = TripadvisorRatingRetrivalService::fetchTripAdvisorReviews($this->pageId, $this->rapidapikey, $this->tripadvisor_offset, $limit);
        if ($result) {
            $allReviews = $result['data'];  
        }
        if ($allReviews) {
            $tripadvisor_reviews = $allReviews;
            foreach ($tripadvisor_reviews as $tripadvisor_review) {
                $ratingReview = RatingReview::updateOrCreate([
                    'type' => ReviewType::TRIPADVISOR,
                    'agency_id' => $this->agency->id,
                    'username' => $tripadvisor_review["user"]["name"] ? $tripadvisor_review["user"]["name"] : $tripadvisor_review["user"]["username"],
                    'title' => $tripadvisor_review['title'],
                    'description' => $tripadvisor_review['text'],
                    'review_time' => Carbon::parse($tripadvisor_review["published_date"]),
                ],[
                    'rating' => $tripadvisor_review['rating'],
                    'user_avatar' => $tripadvisor_review["user"]["avatar"]["small"]["url"],
                    'review_time' => Carbon::parse($tripadvisor_review["published_date"]),
                ]);
                if (array_key_exists("photos", $tripadvisor_review)) {
                    foreach ($tripadvisor_review["photos"] as $photo) {
                        if ($photo && array_key_exists("images", $photo) && array_key_exists("large", $photo["images"])) {
                            RatingReviewImage::updateOrCreate([
                                'rating_review_id' => $ratingReview->id,
                                'image_path' => $photo["images"]["large"]["url"]
                            ],[
                                'rating_review_id' => $ratingReview->id,
                                'image_path' => $photo["images"]["large"]["url"]
                            ]);
                        }
                    }
                }
            }
        }
        $this->tripadvisor_offset += $limit;
        $this->remainingReviews = $this->remainingReviews - count($allReviews);
        if ($this->remainingReviews > 0) {
            // sleep(180);
            TripadvisorReviewJob::dispatch($this->pageId, $this->rapidapikey, $this->remainingReviews, $this->tripadvisor_offset, $this->agency);
        }
    }
}
