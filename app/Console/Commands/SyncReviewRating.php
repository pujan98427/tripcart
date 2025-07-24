<?php

namespace App\Console\Commands;

use App\Enums\ReviewType;
use App\Models\Agency;
use App\Models\RatingReview;
use App\Models\RatingReviewImage;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SyncReviewRating extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:sync-review-rating {agency_id? : The ID of the agency (optional)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync review ratings for a specific agency or for all agencies if no agency_id is provided';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $agencyId = $this->argument('agency_id');

        $this->info("################################# Starting Review Sync Operation #################################");

        if ($agencyId) {
            $this->syncReviewsForAgency($agencyId);
        } else {
            $this->syncReviewsForAllAgencies();
        }

        $this->info("################################# Review Sync Operation Completed #################################");
    }

    private function syncReviewsForAgency($agencyId)
    {
        $agency = Agency::find($agencyId);
        if (!$agency) {
            $this->error("Agency with ID {$agencyId} not found for review sync.");
            return 1;
        }
        $this->processSyncForAgency($agency);
    }

    private function syncReviewsForAllAgencies()
    {
        $agency = Agency::first();
        $this->processSyncForAgency($agency);
    }

    private function processSyncForAgency($agency)
    {
        $this->info("************************************* Syncing reviews for agency: {$agency->title} *************************************");
        $this->syncGoogleReviews($agency);
        $this->syncTripadvisorReviews($agency);
        $this->syncTrustpilotReviews($agency);
        $this->info("************************************* Review sync operation completed for agency: {$agency->title} *************************************");
    }

    private function syncGoogleReviews($agency)
    {
        if ($agency->review->show_google_review) {
            $this->info("***************** Syncing google reviews for agency: {$agency->title} ******************");
            $this->fetchGoogleReviews($agency);
            $this->info("***************** Google reviews synced for agency: {$agency->title} ******************");
        }
    }

    private function syncTripadvisorReviews($agency)
    {
        if ($agency->review->show_tripadvisor_review) {
            $this->info("***************** Syncing tripadvisor reviews for agency: {$agency->title} ******************");
            $this->fetchTripadvisorReviews($agency);
            $this->info("***************** Tripadvisor reviews synced for agency: {$agency->title} ******************");
        }
    }

    private function syncTrustpilotReviews($agency)
    {
        if ($agency->review->show_trustpilot_review) {
            $this->info("***************** Syncing trustpilot reviews for agency: {$agency->title} ******************");
            $this->fetchTrustpilotReviews($agency);
            $this->info("***************** Trustpilot reviews synced for agency: {$agency->title} ******************");
        }
    }

    private function fetchGoogleReviews($agency)
    {
        try {
            if ($agency->review->show_google_review) {
                $this->info("******** Fetching google reviews for agency: {$agency->title} ********");
                $placeID = $agency->review->google_place_id;
                $limit = 20;
                $cursor = null;
                $googleReviewStatus = DB::table('google_review_status')->where('agency_id', $agency->id)->where('place_id', $placeID)->first();
                if($googleReviewStatus){
                    if($googleReviewStatus->is_completed){
                        $this->info("******** Google reviews already fetched for agency: {$agency->title} ********");
                        return;
                    }
                    $cursor = $googleReviewStatus->cursor;
                    $limit = $googleReviewStatus->limit;
                }
                $client = new \GuzzleHttp\Client();
                $response = $client->request('GET', 'https://maps-data.p.rapidapi.com/reviews.php', [
                    'headers' => [
                        'x-rapidapi-key' => $agency->review->rapid_api_key,
                        'x-rapidapi-host' => 'maps-data.p.rapidapi.com'
                    ],
                    'query' => [
                        'place_id' => $placeID,
                        'limit' => $limit,
                        'cursor' => $cursor
                    ]
                ]);
                $result = json_decode($response->getBody(), true);
                if($result && isset($result['data']['reviews'])){
                    $reviews = $result['data']['reviews'];
                    if($reviews){
                        foreach ($reviews as $google_review) {
                            $ratingReview = RatingReview::updateOrCreate([
                                'type' => ReviewType::GOOGLE,
                                'agency_id' => $agency->id,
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
                        $reviewCount = count($reviews);
                        $totalReviews = $result['data']['review_count'];
                        $remainingReviews = (int)$totalReviews - $reviewCount;
                        $cursor = $reviews[$reviewCount - 1]['review_cursor'];
                        if($googleReviewStatus){
                            $remainingReviews = (int)$googleReviewStatus->remaining_reviews - $reviewCount;
                            DB::table('google_review_status')->where('agency_id', $agency->id)->where('place_id', $placeID)->update([
                                'is_completed' => $remainingReviews > 0 ? false : true,
                                'remaining_reviews' => $remainingReviews,
                                'total_reviews' => $totalReviews,
                                'limit' => $limit,
                                'cursor' => $cursor,
                                'updated_at' => now(),
                            ]);
                        }else{
                            $remainingReviews = (int)$totalReviews - $limit;
                            DB::table('google_review_status')->insert([
                                'agency_id' => $agency->id,
                                'is_completed' => $remainingReviews > 0 ? false : true,
                                'place_id' => $placeID,
                                'limit' => $limit,
                                'cursor' => $cursor,
                                'total_reviews' => $totalReviews,
                                'remaining_reviews' => $remainingReviews,
                                'updated_at' => now(),
                                'created_at' => now(),
                            ]);
                        }
                    }
                }
                
                $this->info("******** Google reviews fetched for agency: {$agency->title} ********");
            }
        } catch (\Exception $e) {
            Log::error("******** Error fetching google reviews for agency: {$agency->title} ********", ['error' => $e->getMessage()]);
        }
    }

    private function fetchTripadvisorReviews($agency)
    {
        if ($agency->review->show_tripadvisor_review) {
            $this->info("******** Fetching tripadvisor reviews for agency: {$agency->title} ********");
            $this->info("******** Tripadvisor reviews fetched for agency: {$agency->title} ********");
        }
    }

    private function fetchTrustpilotReviews($agency)
    {
        if ($agency->review->show_trustpilot_review) {
            $this->info("******** Fetching trustpilot reviews for agency: {$agency->title} ********");
            $this->info("******** Trustpilot reviews fetched for agency: {$agency->title} ********");
        }
    }
}
