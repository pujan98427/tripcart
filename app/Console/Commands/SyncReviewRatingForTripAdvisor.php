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
use Illuminate\Support\Str;
class SyncReviewRatingForTripAdvisor extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:sync-review-rating-for-tripadvisor {agency_id? : The ID of the agency (optional)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync review ratings for tripadvisor for a specific agency or for all agencies if no agency_id is provided';

    private $tripadvisor_review_limit = 20;
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $agencyId = $this->argument('agency_id');

        $this->info("################################# Starting Tripadvisor Review Sync Operation #################################");

        if ($agencyId) {
            $this->syncReviewsForAgency($agencyId);
        } else {
            $this->syncReviewsForAllAgencies();
        }

        $this->info("################################# Tripadvisor Review Sync Operation Completed #################################");
    }

    private function syncReviewsForAgency($agencyId)
    {
        $agency = Agency::find($agencyId);
        if (!$agency) {
            $this->error("Agency with ID {$agencyId} not found for tripadvisor review sync.");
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
        $this->info("************************************* Syncing tripadvisor reviews for agency: {$agency->title} *************************************");
        $this->syncTripadvisorReviews($agency);
        $this->info("************************************* Tripadvisor reviews sync operation completed for agency: {$agency->title} *************************************");
    }

    private function syncTripadvisorReviews($agency)
    {
        if ($agency->review->show_tripadvisor_review) {
            $this->info("***************** Syncing tripadvisor reviews for agency: {$agency->title} ******************");
            $this->fetchTripadvisorReviews($agency);
            $this->info("***************** Tripadvisor reviews synced for agency: {$agency->title} ******************");
        }
    }

    private function fetchTripadvisorReviews($agency)
    {
        try{
            if ($agency->review->show_tripadvisor_review) {
                $this->info("******** Fetching tripadvisor reviews for agency: {$agency->title} ********");
                $offset = 0;
                $limit = $this->tripadvisor_review_limit;
                // Use regex to extract page id information of the Tripadvisor URL
                $regex = '/tripadvisor\.[^\/]+\/(?:.*?)-(d\d+)-[^\/]*\.html/i';
                preg_match($regex, $agency->review->tripadvisor_business_url, $matches);
                if (empty($matches)) {
                    Log::error("******** Invalid Tripadvisor URL for agency: {$agency->title} ********");
                    return;
                }
                // Extract the page ID from the URL
                $pageId = $matches[1] ?? null;
                // Remove the 'd' prefix from the page ID
                $pageId = substr($pageId, 1);
                $rapidapikey = $agency->review->rapid_api_key;
                $tripadvisorReviewStatus = DB::table('trip_advisor_review_status')->where('agency_id', $agency->id)->where('location_id', $pageId)->first();
                if($tripadvisorReviewStatus){
                    if($tripadvisorReviewStatus->is_completed){
                        $this->error("******** Tripadvisor reviews already fetched for agency: {$agency->title} ********");
                        return;
                    }
                    $offset = $tripadvisorReviewStatus->offset;
                }
                $client = new \GuzzleHttp\Client();
                $response = $client->request('GET', 'https://tripadvisor.p.rapidapi.com/reviews/list', [
                    'query' => [
                        'location_id' => $pageId,
                        'offset' => $offset,
                        'limit' => $limit
                    ],
                    'headers' => [
                        'x-rapidapi-key' => $rapidapikey,
                        'x-rapidapi-host' => 'travel-advisor.p.rapidapi.com'
                    ]
                ]);
                $result = json_decode($response->getBody(), true);
                if($result && isset($result['data'])){
                    $reviews = $result['data'];
                    if($reviews){
                        foreach ($reviews as $tripadvisor_review) {
                            $ratingReview = RatingReview::updateOrCreate([
                                'type' => ReviewType::TRIPADVISOR,
                                'agency_id' => $agency->id,
                                'username' => $tripadvisor_review["user"]["username"] ?? $tripadvisor_review["user"]["name"] ?? "",
                                'title' => $tripadvisor_review['title'],
                                'description' => $tripadvisor_review['text'],
                                'review_time' => Carbon::parse($tripadvisor_review["published_date"]),
                            ],[
                                'rating' => $tripadvisor_review['rating'],
                                'user_avatar' => $tripadvisor_review["user"]["avatar"]["small"]["url"] ?? null,
                                'review_time' => Carbon::parse($tripadvisor_review["published_date"]),
                            ]);
                            if (isset($tripadvisor_review["photos"]) && !empty($tripadvisor_review["photos"])) {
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
                        $reviewCount = count($reviews);
                        $totalReviews = $result['paging']['total_results'];
                        $offset = $offset + $limit;
                        if($tripadvisorReviewStatus){
                            $remainingReviews = (int)$tripadvisorReviewStatus->remaining_reviews - $reviewCount;
                            DB::table('trip_advisor_review_status')->where('agency_id', $agency->id)->where('location_id', $pageId)->update([
                                'is_completed' => $remainingReviews > 0 ? false : true,
                                'remaining_reviews' => $remainingReviews,
                                'total_reviews' => $totalReviews,
                                'limit' => $limit,
                                'offset' => $offset,
                                'updated_at' => now(),
                            ]);
                        }else{
                            $remainingReviews = (int)$totalReviews - $reviewCount;
                            DB::table('trip_advisor_review_status')->insert([
                                'agency_id' => $agency->id,
                                'is_completed' => $remainingReviews > 0 ? false : true,
                                'location_id' => $pageId,
                                'limit' => $limit,
                                'offset' => $offset,
                                'total_reviews' => $totalReviews,
                                'remaining_reviews' => $remainingReviews,
                                'updated_at' => now(),
                                'created_at' => now(),
                            ]);
                        }
                    }
                }
                $this->info("******** Tripadvisor reviews fetched for agency: {$agency->title} ********");
            }
        }catch(\Exception $e){
            Log::error("******** Error fetching tripadvisor reviews for agency: {$agency->title} ********", ['error' => $e->getMessage()]);
        }
    }
}
