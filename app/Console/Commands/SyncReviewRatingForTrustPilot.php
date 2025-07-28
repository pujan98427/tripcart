<?php

namespace App\Console\Commands;

use App\Enums\ReviewType;
use App\Models\Agency;
use App\Models\ConsoleEventStatus;
use App\Models\RatingReview;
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
    protected $description = 'Sync review ratings for Trustpilot for a specific agency or for all agencies if no agency_id is provided';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $agencyId = $this->argument('agency_id');

        Log::info(str_repeat('#', 15) . ' Starting Trustpilot Review Sync Operation ' . str_repeat('#', 15));

        if ($agencyId) {
            $this->syncReviewsForAgency($agencyId);
        } else {
            $this->syncReviewsForAllAgencies();
        }

        Log::info(str_repeat('#', 15) . ' Trustpilot Review Sync Operation Completed ' . str_repeat('#', 15));
    }

    private function syncReviewsForAgency($agencyId)
    {
        $agency = Agency::find($agencyId);
        if (!$agency) {
            Log::error("Agency with ID {$agencyId} not found for Trustpilot review sync.");
            return 1;
        }
        $this->processSyncForAgency($agency);
    }

    private function syncReviewsForAllAgencies()
    {
        $processAgency = $this->getNextAgencyForSync();

        if (empty($processAgency['agency_id'])) {
            Log::error("No agencies found for Trustpilot review sync.");
            return;
        }

        $agency = Agency::find($processAgency['agency_id']);

        if (!$agency) {
            Log::error("Agency with ID {$processAgency['agency_id']} not found for Trustpilot review sync.");
            return;
        }

        $this->processSyncForAgency($agency);

        if($processAgency['next_target']){
            ConsoleEventStatus::updateOrCreate(
                [
                    'event_flag' => 'sync_review_rating_for_trustpilot',
                    'event_date' => Carbon::now()->format('Y-m-d')
                ],
                [
                'event_max_id' => $processAgency['next_target']
                ]
            );
        }
    }

    private function getNextAgencyForSync()
    {
        $today = Carbon::now()->format('Y-m-d');
        $yesterday = Carbon::now()->subDay()->format('Y-m-d');

        $eventStatus = ConsoleEventStatus::where([
            'event_flag' => 'sync_review_rating_for_trustpilot',
            'event_date' => $today
        ])->first();

        if (!$eventStatus) {
            $eventStatus = ConsoleEventStatus::where([
                'event_flag' => 'sync_review_rating_for_trustpilot',
                'event_date' => $yesterday
            ])->first();
        }

        $targetId = null;
        if ($eventStatus) {
            $maxReviewStatusId = DB::table('trust_pilot_review_status')->where('is_completed', false)->max('id');
            $eventMaxId = $eventStatus->event_max_id ?? $maxReviewStatusId;
            $targetId = $eventMaxId <= $maxReviewStatusId ? $eventMaxId : null;
        }

        $query = DB::table('trust_pilot_review_status')->where('is_completed', false)->select('id', 'agency_id');
        if ($targetId !== null) {
            $query->where('id', $targetId);
        }
        $result = $query->first();
        if ($result) {
            $targetId = (int)$result->id + 1;
        }
        return [
            'agency_id' => $result?->agency_id ?? '',
            'next_target' => $targetId,
        ];
    }

    private function processSyncForAgency($agency)
    {
        Log::info(str_repeat('*', 37) . " Syncing Trustpilot reviews for agency: {$agency->title} " . str_repeat('*', 37));
        $this->syncTrustpilotReviews($agency);
        Log::info(str_repeat('*', 37) . " Trustpilot reviews sync operation completed for agency: {$agency->title} " . str_repeat('*', 37));
    }

    private function syncTrustpilotReviews($agency)
    {
        if (!empty($agency->review) && $agency->review->show_trustpilot_review) {
            Log::info(str_repeat('*', 17) . " Syncing Trustpilot reviews for agency: {$agency->title} " . str_repeat('*', 17));
            $this->fetchTrustpilotReviews($agency);
            Log::info(str_repeat('*', 17) . " Trustpilot reviews synced for agency: {$agency->title} " . str_repeat('*', 17));
        }
    }

    private function fetchTrustpilotReviews($agency)
    {
        try {
            if (empty($agency->review) || !$agency->review->show_trustpilot_review) {
                return;
            }

            Log::info(str_repeat('*', 8) . " Fetching Trustpilot reviews for agency: {$agency->title} " . str_repeat('*', 8));
            $page = 1;
            $regex = '/trustpilot\.com\/review\/([^\/\?]+)/i';
            preg_match($regex, $agency->review->trustpilot_business_url, $matches);

            if (empty($matches)) {
                Log::error("******** Invalid Trustpilot URL for agency: {$agency->title} ********");
                return;
            }

            $businessId = $matches[1] ?? null;
            $trustpilotReviewStatus = DB::table('trust_pilot_review_status')
                ->where('agency_id', $agency->id)
                ->where('business_id', $businessId)
                ->first();

            if ($trustpilotReviewStatus) {
                if ($trustpilotReviewStatus->is_completed) {
                    Log::error("******** Trustpilot reviews already fetched for agency: {$agency->title} ********");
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

            if ($result && isset($result['data']['reviews']) && is_array($result['data']['reviews'])) {
                $reviews = $result['data']['reviews'];
                if (!empty($reviews)) {
                    foreach ($reviews as $trustpilot_review) {
                        $image = !empty($trustpilot_review["consumer_image"])
                            ? $trustpilot_review["consumer_image"]
                            : "https://ui-avatars.com/api/?name=" . urlencode(Str::substr($trustpilot_review["consumer_name"] ?? "", 0, 1)) . "&size=40&rounded=true&background=EAECF0&color=556575";

                        RatingReview::updateOrCreate([
                            'type' => ReviewType::TRUSTPILOT,
                            'agency_id' => $agency->id,
                            'username' => $trustpilot_review['consumer_name'] ?? "",
                            'title' => $trustpilot_review['review_title'] ?? "",
                            'review_time' => Carbon::parse($trustpilot_review["review_time"]),
                        ], [
                            'rating' => $trustpilot_review['review_rating'],
                            'title' => $trustpilot_review['review_title'] ?? "",
                            'description' => $trustpilot_review['review_text'] ?? "",
                            'user_avatar' => $image,
                            'review_time' => Carbon::parse($trustpilot_review["review_time"]),
                        ]);
                    }

                    $totalReviews = $result['data']['total_reviews'] ?? count($reviews);
                    $totalPages = ceil($totalReviews / 20);
                    $remainingPages = (int)$totalPages - (int)$page;

                    if ($trustpilotReviewStatus) {
                        DB::table('trust_pilot_review_status')
                            ->where('agency_id', $agency->id)
                            ->where('business_id', $businessId)
                            ->update([
                                'is_completed' => $remainingPages > 0 ? false : true,
                                'current_page' => $page,
                                'total_pages' => $totalPages,
                                'remaining_pages' => $remainingPages,
                                'updated_at' => now(),
                            ]);
                    } else {
                        DB::table('trust_pilot_review_status')->insert([
                            'agency_id' => $agency->id,
                            'is_completed' => $remainingPages > 0 ? false : true,
                            'business_id' => $businessId,
                            'current_page' => $page,
                            'total_pages' => $totalPages,
                            'remaining_pages' => $remainingPages,
                            'updated_at' => now(),
                            'created_at' => now(),
                        ]);
                    }
                    Log::info(str_repeat('*', 8) . " Trustpilot reviews fetched for agency: {$agency->title} " . str_repeat('*', 8));
                }
            }
        } catch (\Exception $e) {
            Log::error("******** Error fetching Trustpilot reviews for agency: {$agency->title} ********", [
                'error' => $e->getMessage()
            ]);
        }
    }
}
