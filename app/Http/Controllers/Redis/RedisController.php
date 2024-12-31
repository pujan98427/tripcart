<?php

namespace App\Http\Controllers\Redis;

use App\Http\Controllers\Controller;
// use App\Services\Redis\RedisService;
// use App\Services\Redis\Client\RedisService;
use App\Services\Redis\Agency\RedisService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redis;

class RedisController extends Controller
{
    protected $redisService;

    public function __construct(RedisService $redisService)
    {
        $this->redisService = $redisService;
    }

    public function example()
    {
        return $this->redisService->get('manaslu_circuit_trek_related_tours');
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
}
