<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Agency;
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
                'label' => "Archives",
            ],
        ];
        $paginated_categories = PostCategory::with(["galleries"])->paginate(config('travel-sass.search_per_page'));;
        $categories = collect($paginated_categories->items())->map(function ($post) use ($agency) {
            $description = json_decode($post->description, true);
            $post->blocks = is_array($description) ? $description["blocks"] : [];
            $post->featured_image = $post->galleries->count() ? GalleryService::getFullImagePathWithUser($post->galleries->first()->image, $agency->user_id) : null;

            return $post;
        });

        return view('livewire.post_categories', compact('navigations', 'domain', 'breadcrumb_settings', 'breadcrumbs', 'categories', 'paginated_categories'));
    }

    public function show(string $domain, $slug)
    {
        $agency = Agency::where('domain', $domain)->first();
        $seo = $agency->user->seo;
        $url = env('HOSTING_DOMAIN_URL');
        $site_url = "https://$domain.$url/$seo->activity";
        $breadcrumb_settings = ['enabled' => $seo->is_breadcrumb_enabled, 'separator' => $seo->breadcrumb_separator];

        $category = PostCategory::query()
            ->whereSlug($slug)
            ->first();
        if (!$category) {
            abort(404);
        }
        $breadcrumbs = [
            ['url' => "https://$domain.$url", 'label' => $seo->homepage_label ?: 'Home'],
            ['url' => route("archive.index", $domain), 'label' => "Archives"],
        ];
//        $category->blocks = $category->description ? json_decode($category->description, true)["blocks"] : [];
//        $category->featured_image = $category->galleries ? GalleryService::getFullImagePath($category->galleries->first()->image) : null;

        $description = json_decode($category->description, true);
        $category->blocks = (is_array($description) && count($description)) ? $description["blocks"] : [];
        $category->featured_image = $category->galleries->count() ? GalleryService::getFullImagePathWithUser($category->galleries->first()->image, $agency->user_id) : null;
        return view(
            'frontend.categories.show',
            [
                'category'            => $category,
                'breadcrumbs'         => $breadcrumbs,
                'breadcrumb_settings' => $breadcrumb_settings,
                'site_url'            => $site_url,
                'navigations'         => $agency->navigationMenuProvider(),
            ]
        );
    }
    public function customDomainIndex(Request $request): View|RedirectResponse
    {
        $url = request()->getHttpHost();
        $agency = Agency::where('custom_domain', "https://$url")->first();
        $domain = $agency->domain;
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
                'label' => "Archives",
            ],
        ];
        $paginated_categories = PostCategory::with(["galleries"])->paginate(config('travel-sass.search_per_page'));;
        $categories = collect($paginated_categories->items())->map(function ($post) use ($agency) {
            $description = json_decode($post->description, true);
            $post->blocks = is_array($description) ? $description["blocks"] : [];
            $post->featured_image = $post->galleries->count() ? GalleryService::getFullImagePathWithUser($post->galleries->first()->image, $agency->user_id) : null;

            return $post;
        });

        return view('livewire.post_categories', compact('navigations', 'domain', 'breadcrumb_settings', 'breadcrumbs', 'categories', 'paginated_categories'));
    }

    public function customDomainShow($slug)
    {
        $url = request()->getHttpHost();
        $agency = Agency::where('custom_domain', "https://$url")->first();
        $domain = $agency->domain;
        $seo = $agency->user->seo;
        $home_page_url = $this->useAgencyHomePage('', $agency);
        $breadcrumb_settings = ['enabled' => $seo->is_breadcrumb_enabled, 'separator' => $seo->breadcrumb_separator];

        $category = PostCategory::query()
            ->whereSlug($slug)
            ->first();
        if (!$category) {
            abort(404);
        }
        $breadcrumbs = [
            ['url' => "$home_page_url", 'label' => $seo->homepage_label ?: 'Home'],
            ['url' => route("archive.index", $domain), 'label' => "Archives"],
        ];
//        $category->blocks = $category->description ? json_decode($category->description, true)["blocks"] : [];
//        $category->featured_image = $category->galleries ? GalleryService::getFullImagePath($category->galleries->first()->image) : null;

        $description = json_decode($category->description, true);
        $category->blocks = (is_array($description) && count($description)) ? $description["blocks"] : [];
        $category->featured_image = $category->galleries->count() ? GalleryService::getFullImagePathWithUser($category->galleries->first()->image, $agency->user_id) : null;
        return view(
            'frontend.categories.show',
            [
                'category'            => $category,
                'breadcrumbs'         => $breadcrumbs,
                'breadcrumb_settings' => $breadcrumb_settings,
                'site_url'            => $home_page_url,
                'navigations'         => $agency->navigationMenuProvider(),
            ]
        );
    }

}
