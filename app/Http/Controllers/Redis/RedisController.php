<?php

namespace App\Http\Controllers\Redis;

use App\Http\Controllers\Controller;
use App\Http\Resources\RatingReviewResource;
use App\Models\RatingReview;
// use App\Services\Redis\RedisService;
// use App\Services\Redis\Client\RedisService;
use App\Services\Redis\Agency\RedisService;

class RedisController extends Controller
{
    protected $redisService;

    public function __construct(RedisService $redisService)
    {
        $this->redisService = $redisService;
    }

    public function example()
    {
        return $this->getReviews();
        // return $this->redisService->get('agency');
        // $redis = Redis::connection('redis');
        // dd($redis);
        // return $this->redisService->ping();
        // Redis::set('example_key', 'example_value');
        // dd(Redis::get('example_key'));
        return $this->redisService->exists('example_key');
        // Set a value
        $this->redisService->set('example_key', 'example_value', 3600);
        // Delete a key
        // $this->redisService->delete('example_key');
        // return $this->redisService->getRedisInfo('Keyspace');
        return response()->json([
            'value' => $this->redisService->get('example_key'),
            'ttl' => $this->redisService->ttl('example_key'),
            'exists' => $this->redisService->exists('example_key')
        ]);
    }

    public function getReviews()
    {
        $page = request()->input('page', 1);
        $perPage = 10;

        $reviews = RatingReview::query()
            ->with(['images', 'trips'])
            ->where(['agency_id' => agency('id'), 'type' => 'google'])
            ->orderBy('review_time', 'desc')
            ->paginate($perPage, ['*'], 'page', $page);

        $nextPage = $reviews->currentPage() + 1;
        $hasMorePages = $reviews->hasMorePages();
        $averageRating = ceil(RatingReview::average('rating') * 10) / 10;
        return response()->json([
            'reviews' => RatingReviewResource::collection($reviews),
            'next_page' => $hasMorePages ? $nextPage : null,
            'has_more_pages' => $hasMorePages,
            'average_rating' => $averageRating
        ]);
    }
}
