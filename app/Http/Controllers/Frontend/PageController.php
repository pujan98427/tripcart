<?php

namespace App\Http\Controllers\Frontend;

use App\Enums\PageType;
use App\Http\Controllers\Controller;
use App\Models\Agency;
use App\Models\Post;
use App\Services\UserPageBlock\UserPageBlockService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use App\Traits\AgencyHomePage;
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

    public function customDomainIndex(Request $request): View|RedirectResponse
    {
        $url = request()->getHttpHost();
        $agency = Agency::where('custom_domain',"https://$url")->first();
        $domain = $agency->domain;
        return $this->renderPage($request, $domain, PageType::HOME);
    }

    private function renderPage(Request $request, string $domain, PageType $pageType): View|RedirectResponse
    {
        // the code to check if the domain exist or not if exist redirect to site else redirect to our main site
        $subdomain = Agency::with([
            'defaultOfManyMenu' => fn($q) => $q->with([
                'menus' => fn($q) => $q->with('submenus.submenus')->whereNull('parent_id')
            ])
            ])->where(function($q) use($domain){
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

    public function blog(Request $request, string $domain): View|RedirectResponse
    {
        $domain = $request->route('account');
        $agency = Agency::with([
            'defaultOfManyMenu' => fn ($q) => $q->with([
                'menus' => fn ($q) => $q->with('submenus.submenus')->whereNull('parent_id')
            ])
        ])->where('domain', $domain)->first();
        $navigations = $agency->navigationMenuProvider();
        $seo = $agency->user->seo;
        $home_page_url = $this->useAgencyHomePage('', $agency);
        $breadcrumb_settings = ['enabled' => $seo->is_breadcrumb_enabled, 'separator' => $seo->breadcrumb_separator];
        $breadcrumbs = [
            [
                'url' => $home_page_url,
                'label' => $seo->homepage_label ?: 'Home'
            ],
            [
                'url' => null,
                'label' => "Blogs"
            ]
        ];
        return view('livewire.blogs', compact('navigations','breadcrumb_settings','breadcrumbs'));
    }

    public function customDomainBlog(Request $request): View|RedirectResponse
    {
        $url = request()->getHttpHost();
        $agency = Agency::where('custom_domain',"https://$url")->first();
        $domain = $agency->domain;
        $agency = Agency::with([
            'defaultOfManyMenu' => fn ($q) => $q->with([
                'menus' => fn ($q) => $q->with('submenus.submenus')->whereNull('parent_id')
            ])
        ])->where('domain', $domain)->first();
        $navigations = $agency->navigationMenuProvider();
        $seo = $agency->user->seo;
        $home_page_url = $this->useAgencyHomePage('', $agency);
        $breadcrumb_settings = ['enabled' => $seo->is_breadcrumb_enabled, 'separator' => $seo->breadcrumb_separator];
        $breadcrumbs = [
            [
                'url' => $home_page_url,
                'label' => $seo->homepage_label ?: 'Home'
            ],
            [
                'url' => null,
                'label' => "Blogs"
            ]
        ];
        return view('livewire.blogs', compact('navigations','breadcrumb_settings','breadcrumbs'));
    }
}
