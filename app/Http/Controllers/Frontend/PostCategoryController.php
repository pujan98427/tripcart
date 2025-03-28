<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Agency;
use App\Models\Post;
use App\Models\PostCategory;
use App\Services\GalleryService;
use App\Services\Redis\Client\RedisService;
use App\Traits\AgencyHomePage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostCategoryController extends Controller
{
    use AgencyHomePage;

    private RedisService $redisService;

    public function __construct(RedisService $redisService)
    {
        $this->redisService = $redisService;
    }

    public function index(Request $request): View|RedirectResponse
    {
        $agency     = Agency::with([
            'defaultOfManyMenu' => fn($q) => $q->with([
                'menus' => fn($q) => $q->with('submenus.submenus')->whereNull('parent_id'),
            ]),
        ])->filterByDomain()->first();
        $domain     = $agency->domain;
        $slug       = $request->route('slug');
        $parentSlug = $request->route('parentSlug');
        $category   = PostCategory::query()
            ->with("parentPostCategory")
            ->whereSlug($slug)
            ->where('agency_id', $agency->id)
            ->first();

        if (!$category || (($category->parentPostCategory->slug ?? null) !== $parentSlug)) {
            abort(404);
        }

        $category->featured_image = $category->galleries->count() ? GalleryService::getFullStorageImagePath($category->galleries->first()->full_path) : null;

        $seo                 = $agency->seo ?? $agency->user->seo;
        $home_page_url       = $this->useAgencyHomePage($agency);
        $breadcrumb_settings = ['enabled' => $seo->is_breadcrumb_enabled, 'separator' => $seo->breadcrumb_separator];
        $breadcrumbs         = [
            [
                'url'   => $home_page_url,
                'label' => $seo->homepage_label ?: 'Home',
            ],
        ];

        if ($parentSlug) {
            $breadcrumbs[] = [
                'url'   => route("category.index", ["slug" => $parentSlug]),
                'label' => $category->parentPostCategory->title,
            ];
            $breadcrumbs[] = [
                'url'   => "#",
                'label' => $category->title,
            ];
        }else{
            $breadcrumbs[] = [
                'url'   => "#",
                'label' => $category->title,
            ];
        }

        $page = $request->get('page', 1);
        $paginated_posts = $this->redisService->get("paginated_posts_post_category_{$category->id}_{$agency->id}_{$page}");
        if (!$paginated_posts) {
            $paginated_posts = Post::with(["galleries", "postCategories:id,parent_id,title,slug"])
                ->whereHas("postCategories", function ($q) use ($category) {
                    $q->where("post_categories.id", $category->id);
                })
                ->wherePublished(true)
                ->where('agency_id', $agency->id)
                ->orderBy('is_sticky', 'desc')  // First order by sticky
                ->orderBy('published_on', 'desc')  //
                ->paginate(config('travel-sass.search_per_page'));

            $this->redisService->set("paginated_posts_post_category_{$category->id}_{$agency->id}_{$page}", $paginated_posts);
        }

        $posts = collect($paginated_posts->items())->map(function ($post) use ($agency) {
            $description  = json_decode($post->description, true);
            $post->blocks = isset($description) && is_array($description) && isset($description["blocks"]) ? $description["blocks"] : [];
            if($post->blocks){
                $post->short_description = strip_tags(substr(collect($post->blocks)->where("type", "paragraph")->first()["data"]["text"] ?? "", 0, 55));
                $post->featured_image    = $post->galleries->count() ? GalleryService::getFullStorageImagePath($post->galleries->first()->full_path) : null;
            }

            return $post;
        });

        return view('livewire.post_categories', compact('domain', 'breadcrumb_settings', 'breadcrumbs', 'category', 'posts', 'paginated_posts'));
    }
}
