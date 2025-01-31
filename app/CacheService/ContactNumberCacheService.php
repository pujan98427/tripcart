<?php

namespace App\CacheService;

use App\Models\ContactNumber;
use App\Models\Post;
use App\Services\BuilderFrontendService;
use App\Services\GalleryService;
use App\Services\Redis\Agency\RedisService;
use App\Services\Redis\PostService;
use App\Traits\ValidatesClassName;

class ContactNumberCacheService extends BaseCacheService
{
    use ValidatesClassName;

    protected RedisService $redisService;
    protected string $model = ContactNumber::class;

    public function __construct()
    {
        parent::__construct();
        $this->redisService = new RedisService();
    }

    /**
     * Update the Redis cache for a given post.
     *
     * @param  $model
     * @return void
     */
    public function updateCache($model): void
    {
        $this->redisService->set('contact-numbers', $this->getContactNumbers($model));
    }

    /**
     * Reset the cache for a given post.
     *
     * @param  $model
     * @return void
     */
    public function resetCache($model): void
    {
        $this->redisService->delete('contact-numbers');
    }

    private function getContactNumbers($model)
    {
        return ContactNumber::query()
            ->where('agency_id', $model->agency_id)
            ->get();
    }
}
