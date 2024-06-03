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
        $domain = $request->route('account');
        $agency = Agency::with([
            'defaultOfManyMenu' => fn($q) => $q->with([
                'menus' => fn($q) => $q->with('submenus.submenus')->whereNull('parent_id'),
            ]),
        ])->where('domain', $domain)->first();

        $slug = $request->route('slug');
        $category = PostCategory::query()
            ->whereSlug($slug)
            ->whereUserId($agency->user_id)
            ->first();
        $category->description = json_decode($category->description, true);
        $category->description = ($category->description['blocks'][0]['data']['text']) ??  '';

        if (!$category) {
            abort(404);
        }
        $category->featured_image = $category->galleries->count() ? GalleryService::getFullImagePathWithUser($category->galleries->first()->image, $category->user_id) : null;

        if (is_null($domain)) {
            $url = request()->getHttpHost();
            $agency = Agency::where('custom_domain', "https://$url")->first();
            $domain = $agency->domain;
        }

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
                'url'   => route("category.index", ["account" => $domain, "slug" => $category->slug]),
                'label' => $category->title,
            ],
        ];
        $paginated_posts = Post::with(["galleries"])
            ->whereHas("postCategories", function ($q) use ($category) {
                $q->where("post_categories.id", $category->id);
            })
            ->wherePublished(true)
            ->where("user_id", $agency->user_id)
            ->paginate(config('travel-sass.search_per_page'));

        $posts = collect($paginated_posts->items())->map(function ($post) use ($agency) {
            $description = json_decode($post->description, true);
            $post->blocks = is_array($description) ? $description["blocks"] : [];
//            remove html tags and get first 55 characters for short description
            $post->short_description =  strip_tags(substr(collect($post->blocks)->where("type", "paragraph")->first()["data"]["text"] ?? "", 0, 55)) ;
            $post->featured_image = $post->galleries->count() ? GalleryService::getFullImagePathWithUser($post->galleries->first()->image, $agency->user_id) : null;

            return $post;
        });

        return view('livewire.post_categories', compact('navigations', 'domain', 'breadcrumb_settings', 'breadcrumbs', 'category', 'posts', 'paginated_posts'));
    }
}
