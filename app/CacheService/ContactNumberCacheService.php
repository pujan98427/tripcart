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
     * @param  $contactNumber
     * @return void
     */
    public function updateCache($contactNumber): void
    {
        $this->redisService->set('contact-numbers', $this->getContactNumbers($contactNumber));
    }

    /**
     * Reset the cache for a given post.
     *
     * @param  $contactNumber
     * @return void
     */
    public function resetCache($contactNumber): void
    {
        $this->redisService->delete('contact-numbers');
    }

    private function getContactNumbers($contactNumber)
    {
        return ContactNumber::query()
            ->where('agency_id', $contactNumber->agency_id)
            ->get();
    }
}
