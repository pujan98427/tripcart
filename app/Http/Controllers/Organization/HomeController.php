<?php

namespace App\Http\Controllers\Organization;

use App\Enums\PageType;
use App\Http\Controllers\Controller;
use App\Models\Agency;
use App\Services\PageComponent\PageComponentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class HomeController extends Controller
{
    public function __construct(private readonly PageComponentService $pageComponentService)
    {
    }

    public function index(Request $request, string $domain)
    {
        // the code to check if the domain exist or not if exist redirect to site else redirect to our main site
        $subdomain = Agency::with([
            'defaultOfManyMenu' => fn ($q) => $q->with([
                'menus' => fn ($q) => $q->with('submenus.submenus')->whereNull('parent_id')
            ])
        ])->where('domain', $domain)->first();

        if ($subdomain) {
            $navigations = $subdomain->navigationMenuProvider();
            return view('organization.home', compact('domain', 'navigations'));
        } else {
            return Redirect::to(env('APP_URL'));
        }

        $navigations = $subdomain->navigationMenuProvider();


//        return view('organization.home', compact('domain', 'navigations'));


        $renderedHtmlComponents = $this->pageComponentService->renderPage(PageType::HOME, $subdomain->user_id);

        return view('organization.home_builder', compact('domain', 'navigations', 'renderedHtmlComponents'));
    }
}
