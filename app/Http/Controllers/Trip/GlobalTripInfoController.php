<?php

namespace App\Http\Controllers\Trip;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Response\ApiResponse;
use App\Models\CustomTripInfo;
use App\Http\Controllers\Controller;
use App\Http\Requests\Trip\GlobalInfoRequest;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Resources\Trip\GlobalTripInfoResource;
use App\Models\Trip;
use App\Services\Redis\Agency\RedisService;

class GlobalTripInfoController extends Controller
{
    protected RedisService $redisService;
    public function __construct()
    {
        $this->redisService = new RedisService();
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tripinfos = CustomTripInfo::where('agency_id', userAgency('id'))->get();
        return ApiResponse::successObject(GlobalTripInfoResource::collection($tripinfos), 'Trip Info loaded');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(GlobalInfoRequest $request)
    {
        $agencyID = userAgency('id');
        $userID = auth()->id();
        $agencyTripIds = Trip::where('agency_id', $agencyID)->pluck('id');
        $infos = $request->validated();
        foreach ($infos['infos'] as $key => $info) {
            $slug = $info['slug'] ?: Str::slug($info['name']);
            $info = CustomTripInfo::updateOrCreate([
                'slug' => $slug,
                'agency_id' => $agencyID
            ], [
                'name' => $info['name'],
                'order' => $key,
                'icon' => $info['icon'],
                'status' => $info['status'],
                'user_id' => $userID,
                'show_in_trip_list' => $info['show_in_trip_list'] ?? false
            ]);
            // Adding the trip info in the existing trips as well
            foreach ($agencyTripIds as $tripId) {
                $info->tripinfo()->updateOrCreate([
                    'infoable_id' => $info->id,
                    'infoable_type' => CustomTripInfo::class,
                    'trip_id' => $tripId
                ], [
                    'order' => $key
                ]);
            }
        }
        $this->redisService->flushAll('*', true);
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $slug)
    {
        $const_infos = [
            'minimum-age',
            'maximum-age',
            'group-size',
            'activities',
            'difficulty',
        ];

        $customTripInfo = CustomTripInfo::with('tripinfo')
            ->whereSlug($slug)
            ->where('agency_id', userAgency('id'))
            ->whereNotIn('slug', $const_infos)
            ->first();

        if ($customTripInfo) {
            if ($customTripInfo->tripinfo) {
                $customTripInfo->tripinfo()->delete();
            }
            $customTripInfo->delete();
            return ApiResponse::created('Deleted successfully', Response::HTTP_OK);
        }

        return ApiResponse::error([], 'Info Not Found', Response::HTTP_NOT_FOUND);
    }
}
