<?php

namespace App\Http\Controllers\Frontend;

use App\CacheService\PostCacheService;
use App\Http\Controllers\Controller;
use App\Models\Agency;
use App\Models\Post;
use App\Models\Translation;
use App\Services\Redis\Client\RedisService;
use App\Traits\AgencyHomePage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;

class PostController extends Controller
{
    use AgencyHomePage;

    private PostCacheService $postCacheService;
    private RedisService $redisService;

    public function __construct(PostCacheService $postCacheService, RedisService $redisService)
    {
        $this->postCacheService = $postCacheService;
        $this->redisService     = $redisService;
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
        $navigations         = $agency->navigationMenuProvider();
        $seo                 = $agency->user->seo;
        $home_page_url       = $this->useAgencyHomePage($agency);
        $breadcrumb_settings = ['enabled' => $seo->is_breadcrumb_enabled, 'separator' => $seo->breadcrumb_separator];
        $translations        = $this->redisService->get('translations');
        if (empty($agencyTranslations)) {
            $agencyTranslations = [];
            if ($agency) {
                    $translations = Translation::with(['agencyTranslations' => function ($query) use ($agency) {
                        $query->where(['agency_id' => $agency->id, 'language_id' => $agency->language_id]);
                    }])->get();
                    $agencyTranslations = $translations->mapWithKeys(function ($translation) {
                        // Check if agencyTranslations exists and has a translated_value
                        $translatedValue = optional($translation->agencyTranslations->first())->translated_value;
                        // Use translated_value if present, otherwise fallback to the keyword
                        return [$translation->keywords => $translatedValue ?? $translation->keywords];
                    })->toArray();
            }
            //check if agencyTranslation is empty array or not
            if (empty($agencyTranslations)) {
                $agencyTranslations = Translation::pluck('english','keywords')->toArray();
            }
            $this->redisService->set('translations', $agencyTranslations);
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
                ->latest()
                ->paginate(config('travel-sass.search_per_page'));
            $this->postCacheService->updateCache($paginated_posts->first());
        } else {
            $paginated_posts = $paginatedCachedPosts;
//            $paginated_posts = new LengthAwarePaginator($paginatedCachedPosts["data"], $paginatedCachedPosts["total"],
//                $paginatedCachedPosts["per_page"], $paginatedCachedPosts["current_page"], [
//                    'path'  => $paginatedCachedPosts["path"],
//                    'page' => $paginatedCachedPosts["current_page"],
//                ]);
        }
        $posts = $this->redisService->get('posts_'.($request->page ?? 1)) ?? collect([]);
//dd($posts);
        // Fetch cached galleries and post categories for each post
        foreach ($posts as $index => $post) {
            $post["galleries"]       = $this->redisService->get("{$post['slug']}-galleries") ?? [];
            $post["post_categories"] = $this->redisService->get("{$post['slug']}-post-categories") ?? [];
            $posts[$index]           = $post;
        }
        return view('livewire.blogs',
            compact('navigations', 'domain', 'breadcrumb_settings', 'breadcrumbs', 'posts', 'paginated_posts'));
    }
}
