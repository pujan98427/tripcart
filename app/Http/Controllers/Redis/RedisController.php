<?php

namespace App\Http\Controllers\Redis;

use App\Http\Controllers\Controller;
use App\Services\Redis\CacheService;
use Illuminate\Http\Request;

class RedisController extends Controller
{
    protected $cacheService;

    public function __construct(CacheService $cacheService)
    {
        $this->cacheService = $cacheService;
    }

    public function example()
    {
        // Set a value
        $this->cacheService->set('example_key', 'example_value', 3600);

        // Get a value
        $value = $this->cacheService->get('example_key');

        // Check TTL
        $ttl = $this->cacheService->ttl('example_key');

        // Check existence
        $exists = $this->cacheService->exists('example_key');

        // Delete a key
        $this->cacheService->delete('example_key');

        return response()->json([
            'value' => $value,
            'ttl' => $ttl,
            'exists' => $exists
        ]);
    }
}
