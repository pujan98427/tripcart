<?php

namespace App\Http\Controllers\Frontend;

use App\Enums\PageType;
use App\Http\Controllers\Controller;
use App\Models\Agency;
use App\Services\UserPageBlock\UserPageBlockService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class PageController extends Controller
{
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
                'menus' => fn($q) => $q->with('submenus.submenus')->whereNull('parent_id')
            ])
        ])->where('domain', $domain)->first();

        if (!$subdomain) {
            return Redirect::to(env('APP_URL'));
        }

        $navigations = $subdomain->navigationMenuProvider();

        $renderedHtmlComponents = $this->userPageBlockService->renderPage($pageType, $subdomain->user_id);

        return view('organization.home_builder', compact('domain', 'navigations', 'renderedHtmlComponents'));
    }

    public function blog(Request $request, string $domain): View|RedirectResponse
    {
        return $this->renderPage($request, $domain, PageType::BLOG);
    }
}
