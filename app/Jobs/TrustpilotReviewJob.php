<?php

namespace App\Jobs;

use App\Enums\ReviewType;
use App\Models\Review;
use App\Models\RatingReview;
use Illuminate\Support\Str;
use App\Services\TrustpilotRatingRetrivalService;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class TrustpilotReviewJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public $businessId;
    public $rapidapikey;
    public $total_pages;
    public $page;
    public $agency;
    public function __construct($businessId, $rapidapikey, $total_pages, $page, $agency)
    {
        $this->businessId = $businessId;
        $this->rapidapikey = $rapidapikey;
        $this->total_pages = $total_pages;
        $this->page = $page;
        $this->agency = $agency;
    }
    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $allReviews = [];
        $total_pages = $this->total_pages;
        $result = TrustpilotRatingRetrivalService::fetchTrustpilotReviews($this->businessId, $this->rapidapikey, $this->page);
        if ($result) {
            $allReviews = $result['data'];
        }
        //add this reviews to the database
        if ($allReviews) {
            $trustpilot_reviews = $allReviews;
            foreach ($trustpilot_reviews as $trustpilot_review) {
                if (array_key_exists("consumer_image", $trustpilot_review)) {
                    $image = $trustpilot_review["consumer_image"];
                }else{
                    $imgName = Str::substr($trustpilot_review["consumer_name"], 0, 1);
                    $image = "https://ui-avatars.com/api/?name=$imgName&size=40&rounded=true&background=EAECF0&color=556575";
                }
                $ratingReview = RatingReview::updateOrCreate([
                    'type' => ReviewType::TRUSTPILOT,
                    'agency_id' => $this->agency->id,
                    'username' => $trustpilot_review['consumer_name'],
                    'title' => $trustpilot_review['review_title'],
                    'review_time' => Carbon::parse($trustpilot_review["review_time"]),
                ],[
                    'rating' => $trustpilot_review['review_rating'],
                    'title' => $trustpilot_review['review_title'],
                    'description' => $trustpilot_review['review_text'],
                    'user_avatar' => $image,
                    'review_time' => Carbon::parse($trustpilot_review["review_time"]),
                ]);
            }
        }
        $this->page++;
        if ($this->page <= $total_pages) {
            // sleep(180);
            TrustpilotReviewJob::dispatch($this->businessId, $this->rapidapikey, $total_pages, $this->page, $this->agency);
        }
    }
}
