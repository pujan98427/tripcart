<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\StoreAgencyNavigationRequest;
use App\Http\Resources\Navigation\IndexResource;
use App\Http\Resources\Navigation\ShowResource;
use App\Models\AgencyNavigation;
use App\Response\ApiResponse;
use App\Services\AgencyNavigationLinksService;
use Illuminate\Http\Request;
use Illuminate\support\Str;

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
            AgencyNavigation::create([
                'agency_id' => auth()->user()->agency->id,
                'title' => $request->name,
                'slug' => Str::slug($request->name),
                'preview_items' => implode(', ', array_column($request->items, 'name')),
                'menu_items' => $request->items
            ]);
        } catch (\Exception $e) {
            return ApiResponse::error(message: 'Error while storing menu item.', statusCode: 400);
        }

        return response()->json([], 201);
    }

    public function show(string $slug)
    {
        $menu = AgencyNavigation::where('slug', $slug)
            ->where('agency_id', auth()->user()->agency->id)
            ->first(['title', 'menu_items']);

        return new ShowResource($menu);
    }

    public function update(string $slug, StoreAgencyNavigationRequest $request)
    {
        try {
            $navigation = AgencyNavigation::where('slug', $slug)
                ->where('agency_id', auth()->user()->agency->id)
                ->first();

            $navigation->title = $request->name;
            $navigation->preview_items = implode(', ', array_column($request->items, 'name'));
            $navigation->menu_items = $request->items;
            $navigation->save();

            return response()->json([], 204);
        } catch (\Exception $e) {
            return response()->json([], 400);
        }
    }

    public function navigation()
    {
        $seo = auth()->user()->seo;

        $linkService = new AgencyNavigationLinksService(auth()->user()->agency->domain);

        return response()->json([
            [
                'label' => 'Home',
                'link' => '/',
                'gid' => ':id/home'
            ],
            [
                'label' => 'Trip',
                'links' => $linkService->trips($seo->trip, auth()->id())
            ], [
                'label' => 'Activity',
                'links' => $linkService->activities($seo->activity, auth()->id())
            ],
            [
                'label' => 'Destination',
                'links' => $linkService->destinations($seo->destination, auth()->id())
            ]
        ], 200);
    }

    public function destroy(string $slug)
    {
        $menu = AgencyNavigation::where('slug', $slug)
            ->where('agency_id', auth()->user()->agency->id)
            ->first();

        if (!$menu) {
            return ApiResponse::error(message: 'Navigation menu not found', statusCode: 404);
        }

        $menu->delete();

        return response()->json([], 204);
    }
}
