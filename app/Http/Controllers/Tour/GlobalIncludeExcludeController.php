<?php

namespace App\Http\Controllers\Tour;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tour\GlobalIncludeExcludeRequest;
use App\Models\Tour\GlobalExcludes;
use App\Models\Tour\GlobalIncludes;
use App\Models\Trip;
use Illuminate\Http\Request;
use App\Response\ApiResponse;
use Symfony\Component\HttpFoundation\Response;
use App\Services\Redis\Agency\RedisService;

class GlobalIncludeExcludeController extends Controller
{
    protected RedisService $redisService;

    public function __construct()
    {
        $this->redisService = new RedisService();
    }

    public function includes()
    {
        try {
            $predefinedIncludes = collect();

            if (request()->has('trip-slug') && !empty(request('trip-slug'))) {
                $trip = Trip::filterByUserAgency()->select('id')->with(['predefinedIncludes' => function($query){
                    $query->orderBy('order');
                }])->whereSlug(request('trip-slug'))->first();

                $predefinedIncludes = $trip && $trip->predefinedIncludes
                    ? $trip->predefinedIncludes
                    : collect();
            }

            $predefinedIncludeIds = $predefinedIncludes->pluck('id')->toArray();
            $globalIncludesQuery = GlobalIncludes::select('id', 'title', 'order')
                ->userAgency()
                ->orderBy('order', 'asc');

            if (!empty($predefinedIncludeIds)) {
                $globalIncludesQuery->whereNotIn('id', $predefinedIncludeIds);
            }

            $globalIncludes = $globalIncludesQuery->get();
            $includes = $predefinedIncludes->merge($globalIncludes);

            return ApiResponse::success($includes, "Global include data fetched successfully.", Response::HTTP_OK);
        } catch (\Exception $e) {
            return ApiResponse::error([], 'Failed to fetch global include data.');
        }
    }

    public function excludes()
    {
        try {
            $predefinedExcludes = collect();

            if (request()->has('trip-slug') && !empty(request('trip-slug'))) {
                $trip = Trip::filterByUserAgency()->select('id')->with(['predefinedExcludes' => function($query){
                    $query->orderBy('order');
                }])->whereSlug(request('trip-slug'))->first();

                $predefinedExcludes = $trip && $trip->predefinedExcludes
                    ? $trip->predefinedExcludes
                    : collect();
            }

            $predefinedExcludeIds = $predefinedExcludes->pluck('id')->toArray();
            $globalExcludesQuery = GlobalExcludes::select('id', 'title', 'order')
                ->userAgency()
                ->orderBy('order', 'asc');

            if (!empty($predefinedExcludeIds)) {
                $globalExcludesQuery->whereNotIn('id', $predefinedExcludeIds);
            }

            $globalExcludes = $globalExcludesQuery->get();
            $excludes = $predefinedExcludes->merge($globalExcludes);

            return ApiResponse::success($excludes, "Global exclude data fetched successfully.", Response::HTTP_OK);
        } catch (\Exception $e) {
            return ApiResponse::error([], 'Failed to fetch global exclude data.');
        }
    }

    public function saveInclude(GlobalIncludeExcludeRequest $request)
    {
        try {
            if ($request->has('items')) {
                foreach ($request->items as $index => $item) {
                    if (isset($item['title']) && !empty($item['title'])) {
                        GlobalIncludes::updateOrCreate([
                            'id' => $item['id'] ?? null,
                            'agency_id' => userAgency('id'),
                        ], [
                            'title' => $item['title'],
                            'order' => $index + 1,
                        ]);
                    }
                }
            }
            $this->redisService->flushAll();
            return ApiResponse::successObject([], "Global include data saved successfully.", Response::HTTP_OK);
        } catch (\Exception $e) {
            return ApiResponse::error([], 'Failed to save global include data.');
        }
    }

    public function saveExclude(GlobalIncludeExcludeRequest $request)
    {
        try {
            if ($request->has('items')) {
                foreach ($request->items as $index => $item) {
                    if (isset($item['title']) && !empty($item['title'])) {
                        GlobalExcludes::updateOrCreate([
                            'id' => $item['id'] ?? null,
                            'agency_id' => userAgency('id'),
                        ], [
                            'title' => $item['title'],
                            'order' => $index + 1,
                        ]);
                    }
                }
            }
            $this->redisService->flushAll();
            return ApiResponse::successObject([], "Global exclude data saved successfully.", Response::HTTP_OK);
        } catch (\Exception $e) {
            return ApiResponse::error([], 'Failed to save global exclude data.');
        }
    }

    public function deleteInclude(Request $request)
    {
        try {
            $includes = GlobalIncludes::userAgency()->find($request->id);
            if ($includes) {
                $includes->delete();
                return ApiResponse::successObject([], "Global include data deleted successfully.", Response::HTTP_OK);
            } else {
                return ApiResponse::error([], 'Global include data not found.');
            }
        } catch (\Exception $e) {
            return ApiResponse::error([], 'Failed to delete global include data.');
        }
    }

    public function deleteExclude(Request $request)
    {
        try {
            $excludes = GlobalExcludes::userAgency()->find($request->id);
            if ($excludes) {
                $excludes->delete();
                return ApiResponse::successObject([], "Global exclude data deleted successfully.", Response::HTTP_OK);
            } else {
                return ApiResponse::error([], 'Global exclude data not found.');
            }
        } catch (\Exception $e) {
            return ApiResponse::error([], 'Failed to delete global exclude data.');
        }
    }
}
