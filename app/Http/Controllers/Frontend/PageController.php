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

    public function index(Request $request, string $domain): View|RedirectResponse
    {
        return $this->renderPage($request, $domain, PageType::HOME);
    }

    private function renderPage(Request $request, string $domain, PageType $pageType): View|RedirectResponse
    {
        // the code to check if the domain exist or not if exist redirect to site else redirect to our main site
        $subdomain = Agency::with([
            'defaultOfManyMenu' => fn($q) => $q->with([
                'menus' => fn($q) => $q->with('submenus.submenus')->whereNull('parent_id'),
            ]),
        ])->where(function ($q) use ($domain) {
            $q->where('domain', $domain);
            $q->orWhere('custom_domain', $domain);
        })->first();

        if (!$subdomain) {
            return Redirect::to(env('APP_URL'));
        }

        $navigations = $subdomain->navigationMenuProvider();

        $renderedHtmlComponents = $this->userPageBlockService->renderPage($pageType, $subdomain->user_id);

        return view('organization.home_builder', compact('domain', 'navigations', 'renderedHtmlComponents'));
    }

    public function customDomainIndex(Request $request): View|RedirectResponse
    {
        $url = request()->getHttpHost();
        $agency = Agency::where('custom_domain', "https://$url")->first();
        $domain = $agency->domain;

        return $this->renderPage($request, $domain, PageType::HOME);
    }

    public function customDomainBlog(Request $request): View|RedirectResponse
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
                'label' => "Blog",
            ],
        ];

        return view('livewire.blogs', compact('navigations', 'breadcrumb_settings', 'breadcrumbs'));
    }

    public function show(string $domain, $slug)
    {
        $agency = Agency::where('domain', $domain)->first();
        $seo = $agency->user->seo;
        $url = env('HOSTING_DOMAIN_URL');
        $site_url = "https://$domain.$url/$seo->activity";
        $breadcrumb_settings = ['enabled' => $seo->is_breadcrumb_enabled, 'separator' => $seo->breadcrumb_separator];

        $page = BlogPage::query()
            ->with(["parent:id,slug,title"])
            ->whereSlug($slug)
            ->whereUserId($agency->user_id)
            ->wherePublished(true)
            ->first();

        if ($page) {
            if ($page->parent){
                //check if url has parent slug/child slug format
                if (!\request()->route("trip")){
                    abort(404);
                }
                $breadcrumbs = [
                    ['url' => "https://$domain.$url", 'label' => $seo->homepage_label ?: 'Home'],
                    ['url' => route("page.show", [$domain, $page->parent->slug]), 'label' => $page->parent->title],
                    ['url' => '#', 'label' => $page->title],
                ];
            } else {
                //check if url has is correct
                if (\request()->route("trip")){
                    abort(404);
                }
                $breadcrumbs = [
                    ['url' => "https://$domain.$url", 'label' => $seo->homepage_label ?: 'Home'],
                    ['url' => '#', 'label' => $page->title],
                ];
            }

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
                ->get()
                ->map(function ($post) use ($agency) {
                    $post->featured_image = $post->galleries->count() ? GalleryService::getFullImagePathWithUser($post->galleries->first()->image, $agency->user_id) : null;

                    return $post;
                });

            if (!$post) {
                abort(404);
            }

            $breadcrumbs = [
                ['url' => "https://$domain.$url", 'label' => $seo->homepage_label ?: 'Home'],
                ['url' => route("agency.blog", $domain), 'label' => $seo->post_label ?: 'Blog'],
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
        $url = request()->getHttpHost();
        $agency = Agency::where('custom_domain', "https://$url")->first();
        $domain = $agency->domain;
        $seo = $agency->user->seo;
        $home_page_url = $this->useAgencyHomePage('', $agency);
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
                ['url' => route("agency.blog", $domain), 'label' => $seo->post_label ?: 'Blog'],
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
