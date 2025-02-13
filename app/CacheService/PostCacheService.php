<?php

namespace App\CacheService;

use App\Models\Post;
use App\Services\BuilderFrontendService;
use App\Services\GalleryService;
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
        if($model){
            $this->resetCache($model);
            $this->cacheSinglePost($model);
            $this->cacheAllPosts($model->agency_id);
        }
    }

    /**
     * Cache a single post.
     *
     * @param  $model
     * @return void
     */
    public function cacheSinglePost($model): void
    {
        if($model){
            $model                 = $this->postService->loadRelations($model);
            $model->previousPost   = $this->getPreviousPost($model);
            $model->nextPost       = $this->getNextPost($model);
            $model->relatedPosts   = $this->getRelatedPosts($model);
            $model->seoMetaHeaders = $this->postService->seoMetaHeader($model);
            $this->redisService->set($model->slug, $model);
        }
    }

    /**
     * Get the previous post.
     *
     * @param  $model
     * @return Post|null
     */
    protected function getPreviousPost($model): ?Post
    {
        return Post::query()
            ->wherePublished(true)
            ->where('agency_id', $model->agency_id)
            ->where("created_at", "<", $model->created_at)
            ->latest("created_at")
            ->first();
    }

    /**
     * Get the next post.
     *
     * @param  $model
     * @return Post|null
     */
    protected function getNextPost($model): ?Post
    {
        return Post::query()
            ->wherePublished(true)
            ->where('agency_id', $model->agency_id)
            ->where("created_at", ">", $model->created_at)
            ->oldest("created_at")
            ->first();
    }

    /**
     * Get related posts.
     *
     * @param  $model
     * @return \Illuminate\Support\Collection
     */
    protected function getRelatedPosts($model)
    {
        return Post::query()
            ->wherePublished(true)
            ->where('agency_id', $model->agency_id)
            ->withWhereHas('postCategories', function ($q) use ($model) {
                $q->whereIn('post_categories.id', $model->postCategories->pluck('id'));
            })
            ->where('posts.id', '!=', $model->id)
            ->latest('created_at')
            ->limit(6)
            ->get()
            ->map(function ($post) {
                $post->featured_image = $post->galleries->count() ? GalleryService::getFullStorageImagePath($post->galleries->first()->full_path) : null;

                return $post;
            });
    }

    /**
     * Cache all posts with pagination.
     *
     * @param  int  $agencyId
     * @return void
     */
    public function cacheAllPosts(int $agencyId): void
    {
        $paginated_posts = Post::with(["galleries", "postCategories:id,parent_id,title,slug", "author"])
            ->where('agency_id', $agencyId)
            ->wherePublished(true)
            ->latest()
            ->paginate(config('travel-sass.search_per_page'));

        $this->redisService->set('paginated_posts_'.(request('page') ?? 1), $paginated_posts);
        $posts = collect($paginated_posts->items())->map(function ($post) {
            $description             = json_decode($post->description, true);
            $post->blocks            = is_array($description) ? ($description["blocks"] ?? []) : [];
            $post->short_description = strip_tags(substr(collect($post->blocks)->where("type",
                "paragraph")->first()["data"]["text"] ?? "", 0, 120));
            $post->featured_image    = $post->galleries->count() ? BuilderFrontendService::getFeaturedImage($post->galleries->first()) : null;
            return $post;
        });

        $this->redisService->set("posts_".(request('page') ?? 1), $posts);
    }

    /**
     * Reset the cache for a given post.
     *
     * @param  $model
     * @return void
     */
    public function resetCache($model): void
    {
        if($model){
            $this->redisService->delete($model->slug);
            $this->redisService->flushAll('paginated_posts');
            $this->redisService->flushAll('posts');
            $this->redisService->flushAll('homepage-post-list');
            $this->cacheAllPosts($model->agency_id);
        }
    }
}
