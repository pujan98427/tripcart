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

class SyncReviewRatingForGoogle extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:sync-review-rating-for-google {agency_id? : The ID of the agency (optional)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync review ratings for Google for a specific agency or for all agencies if no agency_id is provided';

    /**
     * Number of reviews to fetch per request.
     *
     * @var int
     */
    private $googleReviewLimit = 20;

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $agencyId = $this->argument('agency_id');

        Log::info(str_repeat('#', 15) . ' Starting Google Review Sync Operation ' . str_repeat('#', 15));

        if ($agencyId) {
            $this->syncReviewsForAgency($agencyId);
        } else {
            $this->syncReviewsForAllAgencies();
        }

        Log::info(str_repeat('#', 15) . ' Google Review Sync Operation Completed ' . str_repeat('#', 15));
    }

    private function syncReviewsForAgency($agencyId)
    {
        $agency = Agency::find($agencyId);

        if (!$agency) {
            Log::error("Agency with ID {$agencyId} not found for Google review sync.");
            return 1;
        }

        $this->processSyncForAgency($agency);
    }

    private function syncReviewsForAllAgencies()
    {
        $processAgency = $this->getNextAgencyForSync();

        if (empty($processAgency['agency_id'])) {
            Log::error("No agencies found for Google review sync.");
            return;
        }

        $agency = Agency::find($processAgency['agency_id']);

        if (!$agency) {
            Log::error("Agency with ID {$processAgency['agency_id']} not found for Google review sync.");
            return;
        }

        $this->processSyncForAgency($agency);
        if($processAgency['next_target']){
            ConsoleEventStatus::updateOrCreate(
                [
                    'event_flag' => 'sync_review_rating_for_google',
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
            'event_flag' => 'sync_review_rating_for_google',
            'event_date' => $today
        ])->first();

        if (!$eventStatus) {
            $eventStatus = ConsoleEventStatus::where([
                'event_flag' => 'sync_review_rating_for_google',
                'event_date' => $yesterday
            ])->first();
        }

        $targetId = null;
        if ($eventStatus) {
            $maxReviewStatusId = DB::table('google_review_status')->where('is_completed', false)->max('id');
            $eventMaxId = $eventStatus->event_max_id ?? $maxReviewStatusId;
            $targetId = $eventMaxId <= $maxReviewStatusId ? $eventMaxId : null;
        }

        $query = DB::table('google_review_status')->where('is_completed', false)->select('id', 'agency_id');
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
        Log::info(str_repeat('*', 37) . " Syncing Google reviews for agency: {$agency->title} " . str_repeat('*', 37));
        $this->syncGoogleReviews($agency);
        Log::info(str_repeat('*', 37) . " Google reviews sync operation completed for agency: {$agency->title} " . str_repeat('*', 37));
    }

    private function syncGoogleReviews($agency)
    {
        if (!empty($agency->review) && $agency->review->show_google_review) {
            Log::info(str_repeat('*', 17) . " Syncing Google reviews for agency: {$agency->title} " . str_repeat('*', 17));
            $this->fetchGoogleReviews($agency);
            Log::info(str_repeat('*', 17) . " Google reviews synced for agency: {$agency->title} " . str_repeat('*', 17));
        }
    }

    private function fetchGoogleReviews($agency)
    {
        try {
            if (empty($agency->review) || !$agency->review->show_google_review) {
                return;
            }

            Log::info(str_repeat('*', 8) . " Fetching Google reviews for agency: {$agency->title} " . str_repeat('*', 8));

            $placeID = $agency->review->google_place_id;
            $limit = $this->googleReviewLimit;
            $cursor = null;

            $googleReviewStatus = DB::table('google_review_status')
                ->where('agency_id', $agency->id)
                ->where('place_id', $placeID)
                ->first();

            if ($googleReviewStatus) {
                if ($googleReviewStatus->is_completed) {
                    Log::error(str_repeat('*', 8) . " Google reviews already fetched for agency: {$agency->title} " . str_repeat('*', 8));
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

            if ($result && isset($result['data']['reviews'])) {
                $reviews = $result['data']['reviews'];
                if (!empty($reviews)) {
                    foreach ($reviews as $google_review) {
                        $reviewTime = isset($google_review["review_timestamp"])
                            ? Carbon::createFromTimestamp($google_review["review_timestamp"] / 1000000)->format("Y-m-d H:i:s")
                            : null;

                        $ratingReview = RatingReview::updateOrCreate(
                            [
                                'type' => ReviewType::GOOGLE,
                                'agency_id' => $agency->id,
                                'username' => $google_review['user_name'] ?? '',
                                'description' => $google_review['review_text'] ?? '',
                                'review_time' => $reviewTime,
                            ],
                            [
                                'rating' => $google_review['review_rate'] ?? null,
                                'title' => null,
                                'user_avatar' => $google_review['user_avatar'] ?? null,
                                'review_time' => $reviewTime,
                            ]
                        );

                        if (!empty($google_review["review_photos"])) {
                            foreach ($google_review["review_photos"] as $photo) {
                                RatingReviewImage::updateOrCreate(
                                    [
                                        'rating_review_id' => $ratingReview->id,
                                        'image_path' => $photo,
                                    ],
                                    [
                                        'rating_review_id' => $ratingReview->id,
                                        'image_path' => $photo,
                                    ]
                                );
                            }
                        }
                    }

                    $reviewCount = count($reviews);
                    $totalReviews = $result['data']['review_count'] ?? 0;
                    $cursor = $reviews[$reviewCount - 1]['review_cursor'] ?? null;

                    if ($googleReviewStatus) {
                        $remainingReviews = (int)$googleReviewStatus->remaining_reviews - $reviewCount;
                        DB::table('google_review_status')
                            ->where('agency_id', $agency->id)
                            ->where('place_id', $placeID)
                            ->update([
                                'is_completed' => $remainingReviews > 0 ? false : true,
                                'remaining_reviews' => $remainingReviews,
                                'total_reviews' => $totalReviews,
                                'limit' => $limit,
                                'cursor' => $cursor,
                                'updated_at' => now(),
                            ]);
                    } else {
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

            Log::info(str_repeat('*', 8) . " Google reviews fetched for agency: {$agency->title} " . str_repeat('*', 8));
        } catch (\Exception $e) {
            Log::error("******** Error fetching Google reviews for agency: {$agency->title} ********", [
                'error' => $e->getMessage()
            ]);
        }
    }
}
