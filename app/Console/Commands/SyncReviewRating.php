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

    private $google_review_limit = 20;
    private $tripadvisor_review_limit = 20;
    private $trustpilot_review_limit = 20;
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
                $limit = $this->google_review_limit;
                $cursor = null;
                $googleReviewStatus = DB::table('google_review_status')->where('agency_id', $agency->id)->where('place_id', $placeID)->first();
                if($googleReviewStatus){
                    if($googleReviewStatus->is_completed){
                        $this->error("******** Google reviews already fetched for agency: {$agency->title} ********");
                        return;
                    }
                    $cursor = $googleReviewStatus->cursor;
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
                                'username' => $google_review['user_name'] ?? '',
                                'description' => $google_review['review_text'],
                                'review_time' => Carbon::createFromTimestamp($google_review["review_timestamp"] / 1000000)->format("Y-m-d H:i:s"),
                            ],
                            [
                                'rating' => $google_review['review_rate'],
                                'title' => null,
                                'user_avatar' => $google_review['user_avatar'] ?? null,
                                'review_time' => Carbon::createFromTimestamp($google_review["review_timestamp"] / 1000000)->format("Y-m-d H:i:s"),
                            ]);
                            if (isset($google_review["review_photos"]) && !empty($google_review["review_photos"])) {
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
                            $remainingReviews = (int)$totalReviews - $reviewCount;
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

    private function fetchTrustpilotReviews($agency)
    {
        try{
            if ($agency->review->show_trustpilot_review) {
                $this->info("******** Fetching trustpilot reviews for agency: {$agency->title} ********");
                $page = 1;
                $regex = '/trustpilot\.com\/review\/([^\/\?]+)/i';
                preg_match($regex, $agency->review->trustpilot_business_url, $matches);

                if (empty($matches)) {
                    Log::error("******** Invalid Trustpilot URL for agency: {$agency->title} ********");
                    return;
                }

                $businessId = $matches[1] ?? null;
                $trustpilotReviewStatus = DB::table('trust_pilot_review_status')->where('agency_id', $agency->id)->where('business_id', $businessId)->first();
                if($trustpilotReviewStatus){
                    if($trustpilotReviewStatus->is_completed){
                        $this->error("******** Trustpilot reviews already fetched for agency: {$agency->title} ********");
                        return;
                    }
                    $page = $trustpilotReviewStatus->current_page + 1;
                }
                $client = new \GuzzleHttp\Client();
                $response = $client->request('GET', "https://trustpilot-company-and-reviews-data.p.rapidapi.com/company-reviews?company_domain=$businessId&page=$page", [
                    'headers' => [
                        'x-rapidapi-key' => $agency->review->rapid_api_key,
                        'x-rapidapi-host' => 'trustpilot-company-and-reviews-data.p.rapidapi.com'
                    ]
                ]);

                $result = json_decode($response->getBody(), true);
                if($result && isset($result['data']['reviews'])){
                    $reviews = $result['data']['reviews'];
                    if($reviews){
                        foreach ($reviews as $trustpilot_review) {
                            if (isset($trustpilot_review["consumer_image"]) && !empty($trustpilot_review["consumer_image"])) {
                                $image = $trustpilot_review["consumer_image"];
                            }else{
                                $imgName = Str::substr($trustpilot_review["consumer_name"] ?? "", 0, 1);
                                $image = "https://ui-avatars.com/api/?name=$imgName&size=40&rounded=true&background=EAECF0&color=556575";
                            }
                            $ratingReview = RatingReview::updateOrCreate([
                                'type' => ReviewType::TRUSTPILOT,
                                'agency_id' => $agency->id,
                                'username' => $trustpilot_review['consumer_name'] ?? "",
                                'title' => $trustpilot_review['review_title'] ?? "",
                                'review_time' => Carbon::parse($trustpilot_review["review_time"]),
                            ],[
                                'rating' => $trustpilot_review['review_rating'],
                                'title' => $trustpilot_review['review_title'] ?? "",
                                'description' => $trustpilot_review['review_text'] ?? "",
                                'user_avatar' => $image,
                                'review_time' => Carbon::parse($trustpilot_review["review_time"]),
                            ]);
                        }
                        $totalReviews = $result['data']['total_reviews'];
                        $total_pages = ceil($totalReviews / 20);
                        $remaining_pages = (int)$total_pages - (int)$page;
                        if($trustpilotReviewStatus){
                            DB::table('trust_pilot_review_status')->where('agency_id', $agency->id)->where('business_id', $businessId)->update([
                                'is_completed' => $remaining_pages > 0 ? false : true,
                                'current_page' => $page,
                                'total_pages' => $total_pages,
                                'remaining_pages' => $remaining_pages,
                                'updated_at' => now(),
                            ]);
                        }else{
                            DB::table('trust_pilot_review_status')->insert([
                                'agency_id' => $agency->id,
                                'is_completed' => $remaining_pages > 0 ? false : true,
                                'business_id' => $businessId,
                                'current_page' => $page,
                                'total_pages' => $total_pages,
                                'remaining_pages' => $remaining_pages,
                                'updated_at' => now(),
                                'created_at' => now(),
                            ]);
                        }
                        Log::info([
                            'agency_id' => $agency->id,
                            'is_completed' => $remaining_pages > 0 ? false : true,
                            'business_id' => $businessId,
                            'current_page' => $page,
                            'total_pages' => (int)$total_pages,
                            'remaining_pages' => (int)$remaining_pages,
                        ]);
                        $this->info("******** Trustpilot reviews fetched for agency: {$agency->title} ********");
                    }
                }
            }
        }catch(\Exception $e){
            Log::error("******** Error fetching trustpilot reviews for agency: {$agency->title} ********", ['error' => $e->getMessage()]);
        }
    }
}
