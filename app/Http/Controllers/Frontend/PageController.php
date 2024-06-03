<?php

namespace App\Http\Controllers\Frontend;

use App\Enums\PageType;
use App\Http\Controllers\Controller;
use App\Models\Agency;
use App\Models\BlogPage;
use App\Models\Post;
use App\Services\GalleryService;
use App\Services\UserPageBlock\UserPageBlockService;
use App\Traits\AgencyHomePage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class PageController extends Controller
{
    use AgencyHomePage;

    public function __construct(private readonly UserPageBlockService $userPageBlockService)
    {
    }

    public function index(Request $request): View|RedirectResponse
    {
        return $this->renderPage($request, PageType::HOME);
    }

    private function renderPage(Request $request, PageType $pageType): View|RedirectResponse
    {
        if(request()->has('redirect') && request('redirect')=='/verify-email'){
            return Redirect::to('/dashboard');
        }

        // the code to check if the domain exist or not if exist redirect to site else redirect to our main site
        $agency = Agency::with([
            'defaultOfManyMenu' => fn ($q) => $q->with([
                'menus' => fn ($q) => $q->with('submenus.submenus')->whereNull('parent_id'),
            ]),
        ])->filterByDomain()->first();

        if (!$agency) {
            return Redirect::to(env('APP_URL'));
        }

        $navigations = $agency->navigationMenuProvider();

        $renderedHtmlComponents = $this->userPageBlockService->renderPage($pageType, $agency->user_id);
        $domain = $agency->domain;
        return view('organization.home_builder', compact('domain', 'navigations', 'renderedHtmlComponents'));
    }

    public function customDomainIndex(Request $request): View|RedirectResponse
    {
        return $this->renderPage($request, PageType::HOME);
    }

    public function customDomainBlog(Request $request): View|RedirectResponse
    {
        $agency = Agency::with([
            'defaultOfManyMenu' => fn ($q) => $q->with([
                'menus' => fn ($q) => $q->with('submenus.submenus')->whereNull('parent_id'),
            ]),
        ])->filterByDomain()->first();
        $navigations = $agency->navigationMenuProvider();
        $seo = $agency->user->seo;
        $home_page_url = $this->useAgencyHomePage($agency);
        $breadcrumb_settings = ['enabled' => $seo->is_breadcrumb_enabled, 'separator' => $seo->breadcrumb_separator];
        $breadcrumbs = [
            [
                'url'   => $home_page_url,
                'label' => $seo->homepage_label ?: 'Home',
            ],
            [
                'url'   => null,
                'label' => "Blog",
            ],
        ];

        return view('livewire.blogs', compact('navigations', 'breadcrumb_settings', 'breadcrumbs'));
    }

    public function show($slug)
    {
        $agency = agency();
        $domain = $agency->domain;
        $seo = $agency->user->seo;
        $agencyDomainURL = agencyDomainURL();
        $site_url = "$agencyDomainURL/explore/$seo->activity";
        $breadcrumb_settings = ['enabled' => $seo->is_breadcrumb_enabled, 'separator' => $seo->breadcrumb_separator];

        $page = BlogPage::query()
            ->with(["parent:id,slug"])
            ->whereSlug($slug)
            ->whereUserId($agency->user_id)
            ->wherePublished(true)
            ->first();

        if ($page) {
            $breadcrumbs = [
                ['url' => $agencyDomainURL, 'label' => $seo->homepage_label ?: 'Home'],
                ['url' => '#', 'label' => $page->title],
            ];

            $description = json_decode($page->description, true);
            $page->blocks = (is_array($description) && count($description)) ? $description["blocks"] : [];
            $page->featured_image = $page->galleries->count() ? GalleryService::getFullImagePathWithUser($page->galleries->first()->image, $agency->user_id) : null;

            return view(
                'frontend.pages.show',
                [
                    'page'                => $page,
                    'breadcrumbs'         => $breadcrumbs,
                    'breadcrumb_settings' => $breadcrumb_settings,
                    'site_url'            => $site_url,
                    'navigations'         => $agency->navigationMenuProvider(),
                ]
            );
        } else {
            $post = Post::query()
                ->with(["author", "postCategories:id,title,slug"])
                ->whereSlug($slug)
                ->whereUserId($agency->user_id)
                ->wherePublished(true)
                ->first();

            if (!$post) {
                abort(404);
            }

            $previousPost = Post::query()
                ->wherePublished(true)
                ->whereUserId($agency->user_id)
                ->where("created_at", "<", $post->created_at)
                ->latest("created_at")
                ->first();

            $nextPost = Post::query()
                ->wherePublished(true)
                ->whereUserId($agency->user_id)
                ->where("created_at", ">", $post->created_at)
                ->oldest("created_at")
                ->first();

            $relatedPosts = Post::query()
                ->wherePublished(true)
                ->whereUserId($agency->user_id)
                ->whereHas('postCategories', function ($q) use ($post) {
                    $q->whereIn('post_categories.id', $post->postCategories->pluck('id'));
                })
                ->where('posts.id', '!=', $post->id)
                ->latest('created_at')
                ->limit(3)
                ->get();

            if (!$post) {
                abort(404);
            }

            $breadcrumbs = [
                ['url' => $agencyDomainURL, 'label' => $seo->homepage_label ?: 'Home'],
                ['url' => route("agency.blog"), 'label' => $seo->post_label ?: 'Blog'],
                ['url' => '#', 'label' => $post->title],
            ];
            $description = json_decode($post->description, true);
            //            $post->description = $description;
            $post->blocks = is_array($description) ? $description["blocks"] : [];
            $post->featured_image = $post->galleries->count() ? GalleryService::getFullImagePathWithUser($post->galleries->first()->image, $agency->user_id) : null;

            return view(
                'frontend.posts.show',
                [
                    'post'                => $post,
                    'previous_post'       => $previousPost,
                    'next_post'           => $nextPost,
                    'related_posts'       => $relatedPosts,
                    'breadcrumbs'         => $breadcrumbs,
                    'breadcrumb_settings' => $breadcrumb_settings,
                    'site_url'            => $site_url,
                    'domain'              => $domain,
                    'navigations'         => $agency->navigationMenuProvider(),
                ]
            );
        }
    }

    public function customDomainShow($slug)
    {
        $agency = agency();
        $domain = $agency->domain;
        $seo = $agency->user->seo;
        $home_page_url = $this->useAgencyHomePage($agency);
        $breadcrumb_settings = ['enabled' => $seo->is_breadcrumb_enabled, 'separator' => $seo->breadcrumb_separator];

        $page = BlogPage::query()
            ->with(["parent:id,slug"])
            ->whereSlug($slug)
            ->first();

        if ($page) {
            $breadcrumbs = [
                ['url' => "$home_page_url", 'label' => $seo->homepage_label ?: 'Home'],
                ['url' => '#', 'label' => $page->title],
            ];

            $description = json_decode($page->description, true);
            $page->blocks = (is_array($description) && count($description)) ? $description["blocks"] : [];
            $page->featured_image = $page->galleries->count() ? GalleryService::getFullImagePathWithUser($page->galleries->first()->image, $agency->user_id) : null;
            return view(
                'frontend.pages.show',
                [
                    'page'                => $page,
                    'breadcrumbs'         => $breadcrumbs,
                    'breadcrumb_settings' => $breadcrumb_settings,
                    'site_url'            => $home_page_url,
                    'navigations'         => $agency->navigationMenuProvider(),
                ]
            );
        } else {
            $post = Post::query()
                ->with(["author:id,first_name,last_name", "postCategories:id,title,slug"])
                ->whereSlug($slug)
                ->first();

            if (!$post) {
                abort(404);
            }

            $breadcrumbs = [
                ['url' => "$home_page_url", 'label' => $seo->homepage_label ?: 'Home'],
                ['url' => route("agency.blog"), 'label' => $seo->post_label ?: 'Blog'],
                ['url' => '#', 'label' => $post->title],
            ];
            $description = json_decode($post->description, true);
            $post->description = $description;
            $post->blocks = is_array($description) ? $description["blocks"] : [];
            $post->featured_image = $post->galleries->count() ? GalleryService::getFullImagePathWithUser($post->galleries->first()->image, $agency->user_id) : null;

            return view(
                'frontend.posts.show',
                [
                    'post'                => $post,
                    'breadcrumbs'         => $breadcrumbs,
                    'breadcrumb_settings' => $breadcrumb_settings,
                    'site_url'            => $home_page_url,
                    'domain'              => $domain,
                    'navigations'         => $agency->navigationMenuProvider(),
                ]
            );
        }
    }
}
