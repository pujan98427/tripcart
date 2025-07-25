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
class SyncReviewRatingForTrustPilot extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:sync-review-rating-for-trustpilot {agency_id? : The ID of the agency (optional)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync review ratings for trustpilot for a specific agency or for all agencies if no agency_id is provided';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $agencyId = $this->argument('agency_id');

        $this->info("################################# Starting Trustpilot Review Sync Operation #################################");

        if ($agencyId) {
            $this->syncReviewsForAgency($agencyId);
        } else {
            $this->syncReviewsForAllAgencies();
        }

        $this->info("################################# Trustpilot Review Sync Operation Completed #################################");
    }

    private function syncReviewsForAgency($agencyId)
    {
        $agency = Agency::find($agencyId);
        if (!$agency) {
            $this->error("Agency with ID {$agencyId} not found for trustpilot review sync.");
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
        $this->info("************************************* Syncing trustpilot reviews for agency: {$agency->title} *************************************");
        $this->syncTrustpilotReviews($agency);
        $this->info("************************************* Trustpilot reviews sync operation completed for agency: {$agency->title} *************************************");
    }

    private function syncTrustpilotReviews($agency)
    {
        if ($agency->review->show_trustpilot_review) {
            $this->info("***************** Syncing trustpilot reviews for agency: {$agency->title} ******************");
            $this->fetchTrustpilotReviews($agency);
            $this->info("***************** Trustpilot reviews synced for agency: {$agency->title} ******************");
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
                        $this->info("******** Trustpilot reviews fetched for agency: {$agency->title} ********");
                    }
                }
            }
        }catch(\Exception $e){
            Log::error("******** Error fetching trustpilot reviews for agency: {$agency->title} ********", ['error' => $e->getMessage()]);
        }
    }
}
