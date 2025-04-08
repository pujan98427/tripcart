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
            $predefinedOrder = [];

            if (request()->has('trip-slug') && !empty(request('trip-slug'))) {
                $trip = Trip::select('id')->with(['predefinedIncludes' => function($query){
                    $query->orderBy('order');
                }])->whereSlug(request('trip-slug'))->first();

                $predefinedOrder = $trip && $trip->predefinedIncludes
                    ? $trip->predefinedIncludes->pluck('id')->toArray()
                    : [];
            }
            $includes = GlobalIncludes::select('id', 'title', 'order')
                ->userAgency()
                ->orderBy('order', 'asc')
                ->get();
            if (!empty($predefinedOrder)) {
                $includes = $includes->sort(function ($a, $b) use ($predefinedOrder) {
                    $aIndex = array_search($a->id, $predefinedOrder);
                    $bIndex = array_search($b->id, $predefinedOrder);
                    if ($aIndex !== false && $bIndex !== false) {
                        return $aIndex <=> $bIndex;
                    } elseif ($aIndex !== false) {
                        return -1;
                    } elseif ($bIndex !== false) {
                        return 1;
                    }
                    return $a->order <=> $b->order;
                })->values();
            }

            return ApiResponse::success($includes, "Global include data fetched successfully.", Response::HTTP_OK);
        } catch (\Exception $e) {
            return ApiResponse::error([], 'Failed to fetch global include data.');
        }
    }

    public function excludes()
    {
        try {
            $predefinedOrder = [];

            if (request()->has('trip-slug') && !empty(request('trip-slug'))) {
                $trip = Trip::select('id')->with(['predefinedExcludes' => function($query){
                    $query->orderBy('order');
                }])->whereSlug(request('trip-slug'))->first();

                $predefinedOrder = $trip && $trip->predefinedExcludes
                    ? $trip->predefinedExcludes->pluck('id')->toArray()
                    : [];
            }
            $excludes = GlobalExcludes::select('id', 'title', 'order')
                ->userAgency()
                ->orderBy('order', 'asc')
                ->get();
            if (!empty($predefinedOrder)) {
                $excludes = $excludes->sort(function ($a, $b) use ($predefinedOrder) {
                    $aIndex = array_search($a->id, $predefinedOrder);
                    $bIndex = array_search($b->id, $predefinedOrder);
                    if ($aIndex !== false && $bIndex !== false) {
                        return $aIndex <=> $bIndex;
                    } elseif ($aIndex !== false) {
                        return -1;
                    } elseif ($bIndex !== false) {
                        return 1;
                    }
                    return $a->order <=> $b->order;
                })->values();
            }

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
