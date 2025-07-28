<?php

namespace App\Console\Commands;

use App\Enums\ReviewType;
use App\Models\Agency;
use App\Models\ConsoleEventStatus;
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
    protected $description = 'Sync review ratings for Tripadvisor for a specific agency or for all agencies if no agency_id is provided';

    /**
     * Number of reviews to fetch per request.
     *
     * @var int
     */
    private $tripadvisorReviewLimit = 20;

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $agencyId = $this->argument('agency_id');

        Log::info(str_repeat('#', 15) . ' Starting Tripadvisor Review Sync Operation ' . str_repeat('#', 15));

        if ($agencyId) {
            $this->syncReviewsForAgency($agencyId);
        } else {
            $this->syncReviewsForAllAgencies();
        }

        Log::info(str_repeat('#', 15) . ' Tripadvisor Review Sync Operation Completed ' . str_repeat('#', 15));
    }

    private function syncReviewsForAgency($agencyId)
    {
        $agency = Agency::find($agencyId);
        if (!$agency) {
            Log::error("Agency with ID {$agencyId} not found for Tripadvisor review sync.");
            return 1;
        }
        $this->processSyncForAgency($agency);
    }

    private function syncReviewsForAllAgencies()
    {
        $processAgency = $this->getNextAgencyForSync();

        if (empty($processAgency['agency_id'])) {
            Log::error("No agencies found for Tripadvisor review sync.");
            return;
        }

        $agency = Agency::find($processAgency['agency_id']);

        if (!$agency) {
            Log::error("Agency with ID {$processAgency['agency_id']} not found for Tripadvisor review sync.");
            return;
        }

        $this->processSyncForAgency($agency);
        if($processAgency['next_target']){
            ConsoleEventStatus::updateOrCreate(
                [
                    'event_flag' => 'sync_review_rating_for_tripadvisor',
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
            'event_flag' => 'sync_review_rating_for_tripadvisor',
            'event_date' => $today
        ])->first();

        if (!$eventStatus) {
            $eventStatus = ConsoleEventStatus::where([
                'event_flag' => 'sync_review_rating_for_tripadvisor',
                'event_date' => $yesterday
            ])->first();
        }

        $targetId = null;
        if ($eventStatus) {
            $maxReviewStatusId = DB::table('trip_advisor_review_status')->where('is_completed', false)->max('id');
            $eventMaxId = $eventStatus->event_max_id ?? $maxReviewStatusId;
            $targetId = $eventMaxId <= $maxReviewStatusId ? $eventMaxId : null;
        }

        $query = DB::table('trip_advisor_review_status')->where('is_completed', false)->select('id', 'agency_id');
        if ($targetId) {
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
        Log::info(str_repeat('*', 37) . " Syncing Tripadvisor reviews for agency: {$agency->title} " . str_repeat('*', 37));
        $this->syncTripadvisorReviews($agency);
        Log::info(str_repeat('*', 37) . " Tripadvisor reviews sync operation completed for agency: {$agency->title} " . str_repeat('*', 37));
    }

    private function syncTripadvisorReviews($agency)
    {
        if (!empty($agency->review) && $agency->review->show_tripadvisor_review) {
            Log::info(str_repeat('*', 17) . " Syncing Tripadvisor reviews for agency: {$agency->title} " . str_repeat('*', 17));
            $this->fetchTripadvisorReviews($agency);
            Log::info(str_repeat('*', 17) . " Tripadvisor reviews synced for agency: {$agency->title} " . str_repeat('*', 17));
        }
    }

    private function fetchTripadvisorReviews($agency)
    {
        try {
            if (empty($agency->review) || !$agency->review->show_tripadvisor_review) {
                return;
            }

            Log::info(str_repeat('*', 8) . " Fetching Tripadvisor reviews for agency: {$agency->title} " . str_repeat('*', 8));
            $offset = 0;
            $limit = $this->tripadvisorReviewLimit;

            // Use regex to extract page id information of the Tripadvisor URL
            $regex = '/tripadvisor\.[^\/]+\/(?:.*?)-(d\d+)-[^\/]*\.html/i';
            preg_match($regex, $agency->review->tripadvisor_business_url, $matches);

            if (empty($matches)) {
                Log::error("******** Invalid Tripadvisor URL for agency: {$agency->title} ********");
                return;
            }

            // Extract the page ID from the URL and remove the 'd' prefix
            $pageId = isset($matches[1]) ? ltrim($matches[1], 'd') : null;
            $rapidApiKey = $agency->review->rapid_api_key;

            $reviewStatus = DB::table('trip_advisor_review_status')
                ->where('agency_id', $agency->id)
                ->where('location_id', $pageId)
                ->first();

            if ($reviewStatus) {
                if ($reviewStatus->is_completed) {
                    Log::error("******** Tripadvisor reviews already fetched for agency: {$agency->title} ********");
                    return;
                }
                $offset = $reviewStatus->offset;
            }

            $client = new \GuzzleHttp\Client();
            $response = $client->request('GET', 'https://tripadvisor.p.rapidapi.com/reviews/list', [
                'query' => [
                    'location_id' => $pageId,
                    'offset' => $offset,
                    'limit' => $limit
                ],
                'headers' => [
                    'x-rapidapi-key' => $rapidApiKey,
                    'x-rapidapi-host' => 'travel-advisor.p.rapidapi.com'
                ]
            ]);

            $result = json_decode($response->getBody(), true);

            if ($result && isset($result['data']) && is_array($result['data'])) {
                $reviews = $result['data'];
                if (!empty($reviews)) {
                    foreach ($reviews as $review) {
                        $username = $review["user"]["username"] ?? $review["user"]["name"] ?? "";
                        $avatar = $review["user"]["avatar"]["small"]["url"] ?? null;
                        $reviewTime = isset($review["published_date"]) ? Carbon::parse($review["published_date"]) : null;

                        $ratingReview = RatingReview::updateOrCreate([
                            'type' => ReviewType::TRIPADVISOR,
                            'agency_id' => $agency->id,
                            'username' => $username,
                            'title' => $review['title'],
                            'description' => $review['text'],
                            'review_time' => $reviewTime,
                        ], [
                            'rating' => $review['rating'],
                            'user_avatar' => $avatar,
                            'review_time' => $reviewTime,
                        ]);

                        if (!empty($review["photos"])) {
                            foreach ($review["photos"] as $photo) {
                                $imageUrl = $photo["images"]["large"]["url"] ?? null;
                                if ($imageUrl) {
                                    RatingReviewImage::updateOrCreate([
                                        'rating_review_id' => $ratingReview->id,
                                        'image_path' => $imageUrl
                                    ], [
                                        'rating_review_id' => $ratingReview->id,
                                        'image_path' => $imageUrl
                                    ]);
                                }
                            }
                        }
                    }

                    $reviewCount = count($reviews);
                    $totalReviews = $result['paging']['total_results'] ?? $reviewCount;
                    $offset += $limit;

                    if ($reviewStatus) {
                        $remainingReviews = (int)$reviewStatus->remaining_reviews - $reviewCount;
                        DB::table('trip_advisor_review_status')
                            ->where('agency_id', $agency->id)
                            ->where('location_id', $pageId)
                            ->update([
                                'is_completed' => $remainingReviews > 0 ? false : true,
                                'remaining_reviews' => $remainingReviews,
                                'total_reviews' => $totalReviews,
                                'limit' => $limit,
                                'offset' => $offset,
                                'updated_at' => now(),
                            ]);
                    } else {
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

            Log::info(str_repeat('*', 8) . " Tripadvisor reviews fetched for agency: {$agency->title} " . str_repeat('*', 8));
        } catch (\Exception $e) {
            Log::error("******** Error fetching Tripadvisor reviews for agency: {$agency->title} ********", [
                'error' => $e->getMessage()
            ]);
        }
    }
}
