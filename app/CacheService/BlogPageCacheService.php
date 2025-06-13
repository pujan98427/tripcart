<?php

namespace App\CacheService;

use App\Http\Resources\SeoMapper;
use App\Models\BlogPage;
use App\Services\Redis\Agency\RedisService;
use App\Traits\ValidatesClassName;

class BlogPageCacheService extends BaseCacheService
{
    use ValidatesClassName;

    protected RedisService $redisService;
    protected string $model = BlogPage::class;

    public function __construct()
    {
        parent::__construct();
        $this->redisService = new RedisService();
    }

    /**
     * Update the Redis cache for a given post.
     *
     * @param  $blogPage
     * @return void
     */
    public function updateCache($blogPage): void
    {
        $this->cacheSingleBlogPage($blogPage);
    }

    /**
     * Cache a single post.
     *
     * @param  $blogPage
     * @return void
     */
    public function cacheSingleBlogPage($blogPage): void
    {
        $blogPage                 = $this->loadRelations($blogPage);
        $blogPage->seoMetaHeaders = $this->seoMetaHeader($blogPage);
        $this->redisService->set("blog-pages-$blogPage->slug", $blogPage);
    }

    public function loadRelations(BlogPage $page): BlogPage
    {
        return $page->load(["seoSetting", "seoSocialSetting.galleries", "parent:id,slug,title"]);
    }


    public function seoMetaHeader(BlogPage $page)
    {
        $seoMataHeaders       = [];
        $seoMataHeader        = $page->seoSetting ?: new \stdClass();
        if ($page->seoSocialSetting) {
            $seoMataHeader->socialSettings = $page->seoSocialSetting;
            $mapper                        = new SeoMapper();
            $seoMataHeaders                = $mapper->toArray($seoMataHeader);
        }
        return $seoMataHeaders;
    }

    /**
     * Reset the cache for a given post.
     *
     * @param  $blogPage
     * @return void
     */
    public function resetCache($blogPage): void
    {
        $this->redisService->delete("blog-pages-$blogPage->slug");
    }
}
