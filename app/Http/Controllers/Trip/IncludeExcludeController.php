<?php

namespace App\Http\Controllers\Trip;

use App\CacheService\TripCacheService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Trip\IncludeExcludeRequest;
use App\Http\Resources\Trip\IncludeExcludeSingleResource;
use App\Models\Trip;
use App\Models\TripIncludeExclude;
use App\Response\ApiResponse;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
class IncludeExcludeController extends Controller
{
    protected TripCacheService $tripCacheService;
    public function __construct()
    {
        $this->tripCacheService = new TripCacheService();
    }
    public function index(): JsonResponse
    {
        return ApiResponse::success([
            'includes_excludes' => TripIncludeExclude::query()
                ->select(['includes', 'excludes'])
                ->whereTripId(request('trip_id'))
                ->latest()
                ->get()
        ], 'Fetched successfully');
    }

    /**
     * @throws \JsonException
     */
    public function store(string $tripSlug, IncludeExcludeRequest $request): JsonResponse
    {
        $trip = Trip::whereSlug($tripSlug)->where('agency_id', userAgency('id'))->first();

        if (!$trip) {
            ApiResponse::error([], 'Trip not found');
        }
        if($request->inclusion_type == 'predefined'){
            $trip->predefinedIncludes()->sync($request->predefined_includes);
            $this->tripCacheService->resetCache($trip);
        }
        if($request->exclude_type == 'predefined'){
            $trip->predefinedExcludes()->sync($request->predefined_excludes);
            $this->tripCacheService->resetCache($trip);
        }
        TripIncludeExclude::updateOrCreate(['trip_id' => $trip->id], [
            'trip_id' => $trip->id,
            'includes_title' => $request->includes_title,
            'includes_list' => json_encode($request->includes_list, JSON_THROW_ON_ERROR),
            'excludes_title' => $request->excludes_title,
            'excludes_list' => json_encode($request->excludes_list, JSON_THROW_ON_ERROR)
        ]);
        $trip->update([
            'is_published' => $request->has('is_published') ? booleanValToNum($request->is_published) : $trip->is_published, 
            'inclusion_type' => $request->inclusion_type??'custom', 
            'exclude_type' => $request->exclude_type??'custom',
            'published_on' => $request->has('published_on') && $request->published_on ? $request->published_on : $trip->published_on
        ]);
        if (!$trip->wasChanged()) {
            app(TripCacheService::class)->updateCache($trip);
        }
        return ApiResponse::created('Created successfully');
    }

    public function getTripIncludeExclude(string $tripSlug): JsonResponse
    {
        if (!$trip = Trip::whereSlug($tripSlug)->with('predefinedIncludes', 'predefinedExcludes')->where('agency_id', userAgency('id'))->first()) {
            return ApiResponse::error([], 'Trip not found');
        }

        if (!$includes_excludes = $trip->include_excludes()->first()) {
            return ApiResponse::success([
                'includes_excludes' => null
            ]);
        }
        return ApiResponse::success([
            'includes_excludes' => new IncludeExcludeSingleResource($includes_excludes),
            'inclusion_type' => $trip->inclusion_type??'custom',
            'exclude_type' => $trip->exclude_type??'custom',
            'predefined_includes' => $trip->predefinedIncludes?$trip->predefinedIncludes->pluck('id')->toArray():[],
            'predefined_excludes' => $trip->predefinedExcludes?$trip->predefinedExcludes->pluck('id')->toArray():[],
        ]);
    }

    public function destroy(TripIncludeExclude $includeExclude): JsonResponse
    {
        $includeExclude->delete();

        return ApiResponse::noContent();
    }
}
