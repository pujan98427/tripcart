<?php

namespace App\CacheService;

use App\Models\PostCategory;
use App\Services\Redis\Agency\RedisService;
use App\Traits\ValidatesClassName;
use Illuminate\Support\Facades\Log;

class PostCategoryCacheService extends BaseCacheService
{
    use ValidatesClassName;

    protected RedisService $redisService;
    protected PostCacheService $postCacheService;
    protected string $model = PostCategory::class;

    public function __construct()
    {
        parent::__construct();
        $this->redisService = new RedisService();
        $this->postCacheService = new PostCacheService();
    }

    /**
     * Update the Redis cache for a given post category.
     *
     * @param  $postCategory
     * @return void
     */
    public function updateCache($postCategory): void
    {
        $loadPosts = $postCategory->load(['posts']);
        if ($posts = $loadPosts->posts) {            
            foreach ($posts as $post) {
                $this->postCacheService->updateCache($post);
            }
        }
    }

    /**
     * Reset the cache for a given post category.
     *
     * @param  $postCategory
     * @return void
     */
    public function resetCache($postCategory): void {}
}
