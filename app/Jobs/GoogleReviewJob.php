<?php

namespace App\Jobs;

use App\Enums\ReviewType;
use App\Models\RatingReview;
use App\Models\RatingReviewImage;
use App\Models\Review;
use App\Services\GoogleRatingRetrivalService;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class GoogleReviewJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public $placeId;
    public $rapidapikey;
    public $remainingReviews;
    public $cursor;
    public $agency;
    public function __construct($placeId, $rapidapikey, $remainingReviews, $cursor, $agency)
    {
        $this->placeId = $placeId;
        $this->rapidapikey = $rapidapikey;
        $this->remainingReviews = $remainingReviews;
        $this->cursor = $cursor;
        $this->agency = $agency;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $allReviews = [];
        $cursor = $this->cursor;
        $limit = 20;
        $result = GoogleRatingRetrivalService::fetchGoogleReviews($this->placeId, $this->rapidapikey, $cursor);
        if ($result) {
            $allReviews = $result['data'];
        }
        //add this reviews to the database
        if ($allReviews) {
            $google_reviews = $allReviews;
            foreach ($google_reviews as $google_review) {
                $ratingReview = RatingReview::updateOrCreate([
                    'type' => ReviewType::GOOGLE,
                    'agency_id' => $this->agency->id,
                    'username' => $google_review['user_name'],
                    'description' => $google_review['review_text'],
                    'review_time' => Carbon::createFromTimestamp($google_review["review_timestamp"] / 1000000)->format("Y-m-d H:i:s"),
                ],
                [
                    'rating' => $google_review['review_rate'],
                    'title' => null,
                    'user_avatar' => $google_review['user_avatar'] ?? null,
                    'review_time' => Carbon::createFromTimestamp($google_review["review_timestamp"] / 1000000)->format("Y-m-d H:i:s"),
                ]);
                if (array_key_exists("review_photos", $google_review)) {
                    foreach ($google_review["review_photos"] as $photo) {
                        RatingReviewImage::updateOrCreate([
                            'rating_review_id' => $ratingReview->id,
                            'image_path' => $photo,
                        ],[
                            'rating_review_id' => $ratingReview->id,
                            'image_path' => $photo,
                        ]);
                    }
                }
            }
        }
        $cursor = $result['cursor'];
        $this->remainingReviews = $this->remainingReviews - count($allReviews);
        if ($this->remainingReviews > 0) {
            // sleep(180);
            GoogleReviewJob::dispatch($this->placeId, $this->rapidapikey, $this->remainingReviews, $cursor, $this->agency);
        }
    }
}
