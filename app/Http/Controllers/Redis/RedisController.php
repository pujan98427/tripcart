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
        return $this->cacheService->ping();
        // return $this->cacheService->getClusterInfo();
        // Set a value
        $this->cacheService->set('example_key', 'example_value', 3600);
        // Delete a key
        // $this->cacheService->delete('example_key');
        // return $this->cacheService->getRedisInfo('Keyspace');
        return response()->json([
            'value' => $this->cacheService->get('example_key'),
            'ttl' => $this->cacheService->ttl('example_key'),
            'exists' => $this->cacheService->exists('example_key')
        ]);
    }
}
