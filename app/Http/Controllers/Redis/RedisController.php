<?php

namespace App\Http\Controllers\Redis;

use App\Http\Controllers\Controller;
// use App\Services\Redis\RedisService;
// use App\Services\Redis\Client\RedisService;
use App\Services\Redis\Agency\RedisService;
use Illuminate\Http\Request;

class RedisController extends Controller
{
    protected $redisService;

    public function __construct(RedisService $redisService)
    {
        $this->redisService = $redisService;
    }

    public function example()
    {
        return $this->redisService->get('everest_base_camp_trek1');
        return $this->redisService->ping();
        // return $this->redisService->getClusterInfo();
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
}
