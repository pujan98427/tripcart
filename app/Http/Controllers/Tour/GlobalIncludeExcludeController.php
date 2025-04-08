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
            $tripSlug = request()->has('trip-slug') ? request('trip-slug') : null;
            $predefinedIncludes = $tripSlug ? $this->getPredefinedItems($tripSlug, 'predefinedIncludes') : collect();

            $globalIncludes = GlobalIncludes::select('id', 'title', 'order')
                ->userAgency()
                ->orderBy('order', 'asc')
                ->when($predefinedIncludes->isNotEmpty(), function ($query) use ($predefinedIncludes) {
                    $query->whereNotIn('id', $predefinedIncludes->pluck('id')->toArray());
                })
                ->get();

            $includes = $tripSlug ? $predefinedIncludes->merge($globalIncludes) : $globalIncludes;

            return ApiResponse::success($includes, "Global include data fetched successfully.", Response::HTTP_OK);
        } catch (\Exception $e) {
            return ApiResponse::error([], 'Failed to fetch global include data.');
        }
    }

    public function excludes()
    {
        try {
            $tripSlug = request()->has('trip-slug') ? request('trip-slug') : null;
            $predefinedExcludes = $tripSlug ? $this->getPredefinedItems($tripSlug, 'predefinedExcludes') : collect();

            $globalExcludes = GlobalExcludes::select('id', 'title', 'order')
                ->userAgency()
                ->orderBy('order', 'asc')
                ->when($predefinedExcludes->isNotEmpty(), function ($query) use ($predefinedExcludes) {
                    $query->whereNotIn('id', $predefinedExcludes->pluck('id')->toArray());
                })
                ->get();

            $excludes = $tripSlug ? $predefinedExcludes->merge($globalExcludes) : $globalExcludes;

            return ApiResponse::success($excludes, "Global exclude data fetched successfully.", Response::HTTP_OK);
        } catch (\Exception $e) {
            return ApiResponse::error([], 'Failed to fetch global exclude data.');
        }
    }

    private function getPredefinedItems($tripSlug, $relation)
    {
        if (empty($tripSlug)) {
            return collect();
        }

        $trip = Trip::filterByUserAgency()
            ->select('id')
            ->with([$relation => function ($query) {
                $query->orderBy('order');
            }])
            ->whereSlug($tripSlug)
            ->first();

        return $trip && $trip->$relation ? $trip->$relation : collect();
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
