<?php

namespace App\Http\Controllers\Frontend;

use App\CacheService\PostCacheService;
use App\CacheService\TranslationCacheService;
use App\Http\Controllers\Controller;
use App\Http\Resources\SeoMapper;
use App\Models\Agency;
use App\Models\PageSeoSetting;
use App\Models\PageSocialSeoSetting;
use App\Models\Post;
use App\Models\Translation;
use App\Services\Redis\Client\RedisService;
use App\Traits\AgencyHomePage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostController extends Controller
{
    use AgencyHomePage;

    private PostCacheService $postCacheService;
    private RedisService $redisService;
    private TranslationCacheService $translationService;

    public function __construct(PostCacheService $postCacheService, RedisService $redisService, TranslationCacheService $translationService)
    {
        $this->postCacheService   = $postCacheService;
        $this->redisService       = $redisService;
        $this->translationService = $translationService;
    }

    public function blog(Request $request): View|RedirectResponse
    {
        $agency = Agency::with([
            'defaultOfManyMenu' => fn($q) => $q->with([
                'menus' => fn($q) => $q->with('submenus.submenus')->whereNull('parent_id'),
            ]),
        ])->filterByDomain()->first();
        if (is_null($agency)) {
            $agency = agency();
        }
        $domain              = $agency->domain;
        $seo                 = $agency->seo ?? $agency->user->seo;
        $home_page_url       = $this->useAgencyHomePage($agency);
        $breadcrumb_settings = ['enabled' => $seo->is_breadcrumb_enabled, 'separator' => $seo->breadcrumb_separator];
        $translations        = $this->redisService->get('translations');
        if (empty($translations)) {
            $this->translationService->setCache($agency);
            $translations = $this->redisService->get('translations');
        }
        $breadcrumbs         = [
            [
                'url'   => $home_page_url,
                'label' => $seo->homepage_label ?: 'Home',
            ],
            [
                'url'   => null,
                'label' => $translations['Blog'] ?? 'Blog',
            ],
        ];

        // Check if paginated posts listing is cached
        $paginatedCachedPosts = $this->redisService->get('paginated_posts_'.(request('page') ?? 1));
        $posts = $this->redisService->get('posts_'.($request->page ?? 1));
        
        if (!$paginatedCachedPosts || !$posts) {
            $paginated_posts = Post::with(["galleries", "postCategories:id,parent_id,title,slug"])
                ->where('agency_id', $agency->id)
                ->wherePublished(true)
                ->orderByRaw('CASE WHEN is_sticky = 1 THEN 0 ELSE 1 END, published_on DESC')
                ->paginate(config('travel-sass.search_per_page'));
            
            // Cache the ordered results
            $this->redisService->set('paginated_posts_'.(request('page') ?? 1), $paginated_posts);
            $this->redisService->set('posts_'.($request->page ?? 1), $paginated_posts->items());
            
            $this->postCacheService->updateCache($paginated_posts->first());
            $paginatedCachedPosts = $this->redisService->get('paginated_posts_'.(request('page') ?? 1));
            $posts = $this->redisService->get('posts_'.($request->page ?? 1));
        } else {
            $paginated_posts = $paginatedCachedPosts;
            $posts = collect($posts);
        }

        $seoMataHeaders = $this->seoMetaHeaders();
        
        return view('livewire.blogs',
            compact('domain', 'breadcrumb_settings', 'breadcrumbs', 'posts', 'paginated_posts', 'seoMataHeaders'));
    }

    public function seoMetaHeaders()
    {
        $seoMataHeaders = [];
        $seoMataHeader  = PageSeoSetting::filterByAgency()->filterByPost()->whereNull('seoable_id')->first() ?: new \stdClass();
        $socialSettings = PageSocialSeoSetting::with('galleries')->filterByAgency()->filterByPost()->whereNull('seoable_id')->get();
        if ($socialSettings) {
            $seoMataHeader->socialSettings = $socialSettings;
            $mapper                        = new SeoMapper();
            $seoMataHeaders                = $mapper->toArray($seoMataHeader);
        }
        return $seoMataHeaders;
    }
}
