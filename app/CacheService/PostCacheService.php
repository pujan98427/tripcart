<?php

namespace App\CacheService;

use App\Models\Post;
use App\Services\BuilderFrontendService;
use App\Services\GalleryService;
use App\Services\Redis\Agency\RedisService;
use App\Services\Redis\PostService;
use App\Traits\ValidatesClassName;
use Illuminate\Support\Facades\Artisan;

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
     * @param  $post
     * @return void
     */
    public function updateCache($post): void
    {
        if($post){
            Artisan::call('app:generate-sitemap',['agencyId'=>$post->agency_id]);
            $this->resetCache($post);
            $this->cacheSinglePost($post);
            $this->cacheAllPosts($post->agency_id);
        }
    }

    /**
     * Cache a single post.
     *
     * @param  $post
     * @return void
     */
    public function cacheSinglePost($post): void
    {
        if($post){
            $post                 = $this->postService->loadRelations($post);
            $post->previousPost   = $this->getPreviousPost($post);
            $post->nextPost       = $this->getNextPost($post);
            $post->relatedPosts   = $this->getRelatedPosts($post);
            $post->seoMetaHeaders = $this->postService->seoMetaHeader($post);
            $this->redisService->set("posts-$post->slug", $post);
        }
    }

    /**
     * Get the previous post.
     *
     * @param  $post
     * @return Post|null
     */
    protected function getPreviousPost($post): ?Post
    {
        return Post::query()
            ->wherePublished(true)
            ->where('agency_id', $post->agency_id)
            ->where("created_at", "<", $post->created_at)
            ->latest("created_at")
            ->first();
    }

    /**
     * Get the next post.
     *
     * @param  $post
     * @return Post|null
     */
    protected function getNextPost($post): ?Post
    {
        return Post::query()
            ->wherePublished(true)
            ->where('agency_id', $post->agency_id)
            ->where("created_at", ">", $post->created_at)
            ->oldest("created_at")
            ->first();
    }

    /**
     * Get related posts.
     *
     * @param  $post
     * @return \Illuminate\Support\Collection
     */
    protected function getRelatedPosts($post)
    {
        return Post::query()
            ->wherePublished(true)
            ->where('agency_id', $post->agency_id)
            ->withWhereHas('postCategories', function ($q) use ($post) {
                $q->whereIn('post_categories.id', $post->postCategories->pluck('id'));
            })
            ->where('posts.id', '!=', $post->id)
            ->orderByRaw('CASE WHEN is_sticky = 1 THEN 0 ELSE 1 END, published_on DESC')
            ->limit(3)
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
        $blogUrl = (userAgency()??agency())->seo->post;
        $paginated_posts = Post::with(["galleries", "postCategories:id,parent_id,title,slug", "author"])
            ->where('agency_id', $agencyId)
            ->wherePublished(true)
            ->orderByRaw('CASE WHEN is_sticky = 1 THEN 0 ELSE 1 END, published_on DESC')
            ->paginate(config('travel-sass.search_per_page'))->withPath($blogUrl);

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
     * @param  $post
     * @return void
     */
    public function resetCache($post): void
    {
        if($post){
            $this->redisService->delete("posts-$post->slug");
            $this->redisService->flushAll('paginated_posts');
            $this->redisService->flushAll('posts');
            $this->redisService->flushAll('homepage-post-list');
            $this->cacheAllPosts($post->agency_id);
        }
    }
}
