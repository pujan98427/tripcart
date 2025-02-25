<?php

namespace App\Jobs;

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
    public function __construct($placeId, $rapidapikey, $remainingReviews, $cursor)
    {
        $this->placeId = $placeId;
        $this->rapidapikey = $rapidapikey;
        $this->remainingReviews = $remainingReviews;
        $this->cursor = $cursor;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $allReviews = [];
            $cursor = $this->cursor;
            $limit = 20;
            $maxReviews = $this->remainingReviews;
            do {
                $client = new \GuzzleHttp\Client();
                $response = $client->request('GET', 'https://maps-data.p.rapidapi.com/reviews.php', [
                    'headers' => [
                        'x-rapidapi-key' => $this->rapidapikey,
                        'x-rapidapi-host' => 'maps-data.p.rapidapi.com'
                    ],
                    'query' => [
                        'place_id' => $this->placeId,
                        'limit' => $limit,
                        'cursor' => $cursor
                    ]
                ]);
                $result = json_decode($response->getBody(), true);
                $cursor = $result['data']['reviews'][count($result['data']['reviews']) - 1]['review_cursor'];
                if ($totalReviews > $maxReviews) {
                    //queue the remaining reviews and save
                    $remainingReviews = $totalReviews - $maxReviews;
                    GoogleReviewJob::dispatch($this->placeId, $this->rapidapikey, $remainingReviews, $cursor);
                }

                if (!empty($result['data']['reviews'])) {
                    $allReviews = array_merge($allReviews, $result['data']['reviews']);
                }
            } while (!empty($result['data']['reviews']) && count($allReviews) < $maxReviews);
        return ['data' => $allReviews];
    }
}
