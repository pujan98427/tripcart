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

    public function index(Request $request, string $domain): View|RedirectResponse
    {
        $slug = $request->route('slug');
        $category = PostCategory::whereSlug($slug)->first();
        if (!$category) {
            abort(404);
        }

        $domain = $request->route('account');
        if (is_null($domain)){
            $url = request()->getHttpHost();
            $agency = Agency::where('custom_domain', "https://$url")->first();
            $domain = $agency->domain;
        }

        $agency = Agency::with([
            'defaultOfManyMenu' => fn($q) => $q->with([
                'menus' => fn($q) => $q->with('submenus.submenus')->whereNull('parent_id'),
            ]),
        ])->where('domain', $domain)->first();
        $navigations = $agency->navigationMenuProvider();
        $seo = $agency->user->seo;
        $home_page_url = $this->useAgencyHomePage('', $agency);
        $breadcrumb_settings = ['enabled' => $seo->is_breadcrumb_enabled, 'separator' => $seo->breadcrumb_separator];
        $breadcrumbs = [
            [
                'url'   => $home_page_url,
                'label' => $seo->homepage_label ?: 'Home',
            ],
            [
                'url'   => null,
                'label' => $category->title,
            ],
        ];
        $paginated_posts = Post::with(["galleries"])
            ->whereHas("postCategories", function ($q) use ($category) {
                $q->where("post_categories.id", $category->id);
            })
            ->where("user_id", $agency->user_id)
            ->paginate(config('travel-sass.search_per_page'));
        $posts = collect($paginated_posts->items())->map(function ($post) use ($agency) {
            $description = json_decode($post->description, true);
            $post->blocks = is_array($description) ? $description["blocks"] : [];
            $post->featured_image = $post->galleries->count() ? GalleryService::getFullImagePathWithUser($post->galleries->first()->image, $agency->user_id) : null;

            return $post;
        });

        return view('livewire.post_categories', compact('navigations', 'domain', 'breadcrumb_settings', 'breadcrumbs', 'category', 'posts', 'paginated_posts'));
    }


//    public function customDomainIndex(Request $request, $domain, $category): View|RedirectResponse
//    {
//        $slug = $request->route('slug');
//        $category = PostCategory::whereSlug($slug)->first();
//        if (!$category) {
//            abort(404);
//        }
//
//        $url = request()->getHttpHost();
//        $agency = Agency::where('custom_domain', "https://$url")->first();
//        $domain = $agency->domain;
//        $agency = Agency::with([
//            'defaultOfManyMenu' => fn($q) => $q->with([
//                'menus' => fn($q) => $q->with('submenus.submenus')->whereNull('parent_id'),
//            ]),
//        ])->where('domain', $domain)->first();
//        $navigations = $agency->navigationMenuProvider();
//        $seo = $agency->user->seo;
//        $home_page_url = $this->useAgencyHomePage('', $agency);
//        $breadcrumb_settings = ['enabled' => $seo->is_breadcrumb_enabled, 'separator' => $seo->breadcrumb_separator];
//        $breadcrumbs = [
//            [
//                'url'   => $home_page_url,
//                'label' => $seo->homepage_label ?: 'Home',
//            ],
//            [
//                'url'   => null,
//                'label' => $category->title,
//            ],
//        ];
//
//        $paginated_posts = Post::with(["galleries"])
//            ->whereHas("postCategories", function ($q) use ($category) {
//                $q->where("post_categories.id", $category->id);
//            })
//            ->where("user_id", $agency->user_id)
//            ->paginate(config('travel-sass.search_per_page'));
//        $posts = collect($paginated_posts->items())->map(function ($post) use ($agency) {
//            $description = json_decode($post->description, true);
//            $post->blocks = is_array($description) ? $description["blocks"] : [];
//            $post->featured_image = $post->galleries->count() ? GalleryService::getFullImagePathWithUser($post->galleries->first()->image, $agency->user_id) : null;
//
//            return $post;
//        });
//
//        return view('livewire.post_categories', compact('navigations', 'domain', 'breadcrumb_settings', 'breadcrumbs', 'posts', 'paginated_posts'));
//    }
}
