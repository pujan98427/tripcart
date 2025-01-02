<?php

namespace App\Http\Controllers\Frontend;

use App\CacheService\PostCacheService;
use App\CacheService\TranslationCacheService;
use App\Http\Controllers\Controller;
use App\Models\Agency;
use App\Models\Post;
use App\Models\Translation;
use App\Models\User;
use App\Services\GalleryService;
use App\Services\Redis\Client\RedisService;
use App\Traits\AgencyHomePage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuthorController extends Controller
{
    use AgencyHomePage;
    protected $redisService;
    protected $translationService;

    public function __construct()
    {
        $this->redisService = new RedisService();
        $this->translationService = new TranslationCacheService();
    }

    private RedisService $redisService;
    private PostCacheService $postCacheService;

    public function __construct(RedisService $redisService, PostCacheService $postCacheService)
    {
        $this->redisService     = $redisService;
        $this->postCacheService = $postCacheService;
    }

    public function index(Request $request): View|RedirectResponse
    {
        $username = $request->route('username');
        $author   = User::whereSlug($username)->orWhere("id", $username)->first();

        if (!$author) {
            abort(404);
        }
        $agency              = Agency::with([
            'defaultOfManyMenu' => fn($q) => $q->with([
                'menus' => fn($q) => $q->with('submenus.submenus')->whereNull('parent_id'),
            ]),
        ])->filterByDomain()->first();

        $seo = $agency->user->seo;
        $home_page_url = $this->useAgencyHomePage($agency);
        $breadcrumb_settings = ['enabled' => $seo->is_breadcrumb_enabled, 'separator' => $seo->breadcrumb_separator];
        $translations = $this->redisService->get('translations');
        if (empty($translations)) {
            $this->translationService->setCache($agency);
            $translations = $this->redisService->get('translations');
        }
        $breadcrumbs = [
            [
                'url'   => $home_page_url,
                'label' => $seo->homepage_label ?: 'Home',
            ],
            [
                'url'   => route("agency.blog"),
                'label' => $translations['Blog'] ?? 'Blog',
            ],
            [
                'url'   => "#",
                'label' => $author->full_name ?? $author->slug,
            ],
        ];

        $paginated_posts = $this->redisService->get("paginated_posts_author_{$author->id}_{$agency->id}");
        if (!$paginated_posts) {
            $paginated_posts = Post::with(["galleries", "postCategories:id,parent_id,title,slug"])
                ->where("author_id", $author->id)
                ->wherePublished(true)
                ->where('agency_id', $agency->id)
                ->orderBy('created_at', 'desc')
                ->paginate(config('travel-sass.search_per_page'));
            $this->redisService->set("paginated_posts_author_{$author->id}_{$agency->id}", $paginated_posts);
        }

        $posts = collect($paginated_posts->items())->map(function ($post) use ($agency) {
            $description  = json_decode($post->description, true);
            $post->blocks = is_array($description) ? ($description["blocks"] ?? []) : [];
            //            remove html tags and get first 55 characters for short description
            $post->short_description = strip_tags(substr(collect($post->blocks)->where("type",
                "paragraph")->first()["data"]["text"] ?? "", 0, 120));
            $post->featured_image    = $post->galleries->count() ? GalleryService::getFullStorageImagePath($post->galleries->first()->full_path) : null;

            return $post;
        });

        return view('livewire.author_posts', compact('breadcrumb_settings', 'breadcrumbs', 'author', 'posts', 'paginated_posts'));
    }
}
