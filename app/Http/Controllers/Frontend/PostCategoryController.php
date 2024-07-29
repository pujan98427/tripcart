<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Agency;
use App\Models\Post;
use App\Models\PostCategory;
use App\Services\GalleryService;
use App\Traits\AgencyHomePage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostCategoryController extends Controller
{
    use AgencyHomePage;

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
        $category->description    = json_decode($category->description, true);
        $category->description    = ($category->description['blocks'][0]['data']['text']) ?? '';
        $category->featured_image = $category->galleries->count() ? GalleryService::getFullImagePathWithUser($category->galleries->first()->image, $category->user_id) : null;

        $navigations         = $agency->navigationMenuProvider();
        $seo                 = $agency->user->seo;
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
                'url'   => route("child_category.index", ["parentSlug" => $parentSlug, "slug" => $category->slug]),
                'label' => $category->title,
            ];
        }else{
            $breadcrumbs[] = [
                'url'   => route("category.index", ["slug" => $category->slug]),
                'label' => $category->title,
            ];
        }


        $paginated_posts = Post::with(["galleries", "postCategories:id,parent_id,title,slug"])
//            ->withWhereHas("postCategories", function ($q) use ($category) {
//                $q->where("post_categories.id", $category->id);
//            })
            ->wherePublished(true)
            ->where('agency_id', $agency->id)
            ->paginate(config('travel-sass.search_per_page'));

        $posts = collect($paginated_posts->items())->map(function ($post) use ($agency) {
            $description  = json_decode($post->description, true);
            $post->blocks = is_array($description) ? $description["blocks"] : [];
//            remove html tags and get first 55 characters for short description
            $post->short_description = strip_tags(substr(collect($post->blocks)->where("type", "paragraph")->first()["data"]["text"] ?? "", 0, 55));
            $post->featured_image    = $post->galleries->count() ? GalleryService::getFullImagePathWithUser($post->galleries->first()->image, $agency->user_id) : null;

            return $post;
        });

        return view('livewire.post_categories', compact('navigations', 'domain', 'breadcrumb_settings', 'breadcrumbs', 'category', 'posts', 'paginated_posts'));
    }
}
