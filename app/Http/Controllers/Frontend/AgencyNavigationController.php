<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\StoreAgencyNavigationRequest;
use App\Http\Resources\Navigation\IndexResource;
use App\Http\Resources\Navigation\ListResource;
use App\Http\Resources\Navigation\ShowResource;
use App\Models\AgencyNavigation;
use App\Models\TripDestination;
use App\Response\ApiResponse;
use App\Services\AgencyNavigationLinksService;
use Illuminate\Http\Request;
use Illuminate\support\Str;
use App\Services\Navigations\StoreService as NavigationStoreService;
use App\Services\Navigations\ShowService as NavigationShowService;
use App\Services\Navigations\FormatService as NavigationFormatService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class AgencyNavigationController extends Controller
{
    public function index()
    {
        $navigations = AgencyNavigation::where('agency_id', auth()->user()->agency->id)
            ->get();

        return IndexResource::collection($navigations);
    }

    public function store(StoreAgencyNavigationRequest $request)
    {
        try {
            DB::beginTransaction();

            $navigations = AgencyNavigation::create([
                'agency_id' => auth()->user()->agency->id,
                'title' => $request->name,
                'slug' => Str::slug($request->name),
                'preview_items' => implode(', ', array_column($request->items, 'name')),
            ]);

            $navService = new NavigationStoreService($navigations->id, $request->items);
            $navService->store();

            DB::commit();

            return response()->json($navigations, 201);
        } catch (\Exception $e) {
            DB::rollBack();

            return ApiResponse::error(message: 'Error while storing menu item.', statusCode: 400);
        }
    }

    public function show(string $slug)
    {
        $menu = AgencyNavigation::with([
            'menus' => fn ($q) => $q->with('submenus.submenus')->whereNull('parent_id')
        ])
            ->where('slug', $slug)
            ->where('agency_id', auth()->user()->agency->id)
            ->first(['title', 'id']);

        $showService = new NavigationShowService($menu->menus);

        $slugs = $showService->flatten()->group()->slugify(auth()->id())->generate();

        return response()->json([
            'name' => $menu->title,
            'items' => $slugs
        ], 200);
    }

    public function update(string $slug, StoreAgencyNavigationRequest $request)
    {
        try {
            DB::beginTransaction();

            $agency = auth()->user()->agency;

            $navigation = AgencyNavigation::where('slug', $slug)
                ->where('agency_id', $agency->id)
                ->first();

            $navigation->title = $request->name;
            $navigation->preview_items = implode(', ', array_column($request->items, 'name'));
            $navigation->save();

            $navigation->menus()->delete();

            $navService = new NavigationStoreService($navigation->id, $request->items);
            $navService->store();

            DB::commit();

            Cache::forget($agency->domain . '__default_of_many_menu');

            return response()->json([], 204);
        } catch (\Exception $e) {
            DB::rollBack();
            return ApiResponse::error(message: $e->getMessage(), statusCode: 500);
        }
    }

    public function navigation()
    {
        $seo = auth()->user()->seo;

        $linkService = new AgencyNavigationLinksService();

        return response()->json([
            [
                'label' => 'Home',
                'link' => '/',
                'gid' => ':id/home'
            ],
            [
                'label' => 'Tour',
                'links' => $linkService->trips($seo->trip, auth()->id())
            ], [
                'label' => 'Activity',
                'links' => $linkService->activities($seo->activity, auth()->id())
            ],
            [
                'label' => 'Destination',
                'links' => $linkService->destinations($seo->destination, auth()->id())
            ],
            [
                'label' => 'Post Category',
                'links' => $linkService->postCategories($seo->post_category, auth()->id())
            ],
            [
                'label' => 'Post',
                'links' => $linkService->posts($seo->post, auth()->id())
            ],
            [
                'label' => 'Page',
                'links' => $linkService->pages($seo->blog_page, auth()->id())
            ]
        ], 200);
    }

    public function destroy(string $slug)
    {
        $agency = auth()->user()->agency;

        $nav = AgencyNavigation::where('slug', $slug)
            ->where('agency_id', $agency->id)
            ->first();

        if (!$nav) {
            return ApiResponse::error(message: 'Navigation menu not found', statusCode: 404);
        }

        $nav->menus()->delete();
        $nav->delete();

        Cache::forget($agency->domain . '__default_of_many_menu');

        return response()->json([], 204);
    }

    public function getNavigationLists()
    {
        $navigations = AgencyNavigation::where('agency_id', auth()->user()->agency->id)
            ->get();

        return ListResource::collection($navigations);
    }

    public function getNavigationById(string $slug, Request $request)
    {
        if ($slug === 'default') {
            return $this->navigation();
        }
        $menu = AgencyNavigation::with([
            'menus' => fn ($q) => $q->with('submenus.submenus')->whereNull('parent_id')
        ])
            ->where('slug', $slug)
            ->where('agency_id', $request->agency_id?:auth()->user()->agency->id)
            ->first(['title', 'id']);
        $showService = new NavigationFormatService($menu->menus);

        $slugs = $showService->flatten()->group()->slugify(auth()->id())->generate();

        return response()->json($slugs, 200);
    }
}
