<?php

namespace App\CacheService;

use App\Models\Post;
use App\Services\BuilderFrontendService;
use App\Services\Redis\Agency\RedisService;
use App\Services\Redis\PostService;
use App\Traits\ValidatesClassName;

class PostCacheService extends BaseCacheService
{
    use ValidatesClassName;

    protected RedisService $redisService;
    protected PostService $postService;
    protected string $model = Post::class;

    public function __construct()
    {
        parent::__construct();
        $this->redisService = new RedisService();
        $this->postService  = new PostService();
    }

    /**
     * Update the Redis cache for a given post.
     *
     * @param  $model
     * @return void
     */
    public function updateCache($model): void
    {
        $this->cacheSinglePost($model);
        $this->cacheAllPosts($model->agency_id);
        $this->seoMetaHeader();
    }

    /**
     * Cache a single post.
     *
     * @param  $model
     * @return void
     */
    public function cacheSinglePost($model): void
    {
        $this->redisService->set($model->slug, $model);
        $model = $this->postService->loadRelations($model);
        $this->separateRelations($model);
    }

    /**
     * Cache all posts with pagination.
     *
     * @param  int $agencyId
     * @return void
     */
    public function cacheAllPosts(int $agencyId): void
    {
        $paginated_posts = Post::with(["galleries", "postCategories:id,parent_id,title,slug"])
            ->where('agency_id', $agencyId)
            ->wherePublished(true)
            ->latest()
            ->paginate(config('travel-sass.search_per_page'));

        $this->redisService->set('paginated_posts_'.(request('page') ?? 1), $paginated_posts);
        $posts = collect($paginated_posts->items())->map(function ($post) {
            $description  = json_decode($post->description, true);
            $post->blocks = is_array($description) ? ($description["blocks"] ?? []) : [];
            $post->short_description = strip_tags(substr(collect($post->blocks)->where("type",
                "paragraph")->first()["data"]["text"] ?? "", 0, 120));
            $post->featured_image    = $post->galleries->count() ? BuilderFrontendService::getFeaturedImage($post->galleries->first()) : null;
            return $post;
        });

        $this->redisService->set("posts_".(request('page') ?? 1), $posts);
    }

    /**
     * Separate and cache post relations.
     *
     * @param  $model
     * @return void
     */
    public function separateRelations($model): void
    {
        $this->redisService->set("$model->slug-galleries", $model->galleries->toArray());
        $this->redisService->set("$model->slug-post-categories", $model->postCategories->toArray());
    }

    /**
     * Cache SEO meta header.
     *
     * @return void
     */
    public function seoMetaHeader(): void
    {
        $seoMetaHeader = $this->postService->seoMetaHeader();
        $this->redisService->set("posts-seo-meta-header", $seoMetaHeader);
    }

    /**
     * Reset the cache for a given post.
     *
     * @param  $model
     * @return void
     */
    public function resetCache($model): void
    {
        $this->redisService->delete($model->slug);
        $this->redisService->delete("$model->slug-galleries");
        $this->redisService->delete("$model->slug-post-categories");
        $this->redisService->delete('paginated_posts_*');
        $this->redisService->delete('posts_*');

        $this->seoMetaHeader();
        $this->cacheAllPosts($model->agency_id);
    }
}
