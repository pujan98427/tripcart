<?php

namespace App\Http\Controllers\Trip;

use App\CacheService\TripCacheService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Trip\CustomTripInfoRequest;
use App\Http\Requests\Trip\TripInfoRequest;
use App\Models\CustomTripInfo;
use App\Models\Trip;
use App\Models\TripInfo;
use Illuminate\Support\Str;
use App\Models\UserTripInfo;
use App\Response\ApiResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Resources\Trip\TripInfoResource;
use App\Http\Resources\Trip\SavedTripInfoResource;

class TripInfoController extends Controller
{
    public function index(string $slug, Request $request)
    {
        $tripInfos = [];
        if ($slug) {
            if ($trip = Trip::whereSlug($slug)->where('agency_id', userAgency('id'))->first()) {
                $savedInfos = UserTripInfo::where('trip_id', $trip->id)->orderBy('order')->get();
                if ($savedInfos->count() > 0) {
                    $tripInfos = SavedTripInfoResource::collection($savedInfos);
                } else {
                    $tripInfos = TripInfoResource::collection(CustomTripInfo::where('agency_id', userAgency('id'))->whereStatus(true)->orderBy('order')->get());
                }
            }
        }
        return ApiResponse::successObject($tripInfos, 'Fetched successfully');
    }
    public function store(string $slug, TripInfoRequest $request)
    {
        $trip = Trip::where('slug', $slug)->where('agency_id', userAgency('id'))->first();

        if (!$trip) {
            ApiResponse::error([], 'Tour not found', Response::HTTP_NOT_FOUND);
        }

        $index = 1;
        foreach ($request->infos as $info) {
            if(isset($info['trip_info'])){
                $infoable_id = $info['trip_info']['id'];
            }else {
                $infoable_id = $info['id'];
            }
            UserTripInfo::updateOrCreate([
                'trip_id' => $trip->id,
                'infoable_id' => $infoable_id,
                'infoable_type' => CustomTripInfo::class,
            ], [
                'order' => $index,
                'value' => $info['value']
            ]);
            $index++;
        }
        $trip->update([
            'is_published'=>$request->has('is_published') ? booleanValToNum($request->is_published) : $trip->is_published, 
            'published_on' => $request->has('published_on') && $request->published_on ? $request->published_on : $trip->published_on
        ]);
        if (!$trip->wasChanged()) {
            app(TripCacheService::class)->updateCache($trip);
        }
        return ApiResponse::created('Created successfully');
    }

    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function createTripInfo(Request $request, string $slug)
    {
        $globalTripInfos = TripInfo::pluck('name')->toArray();

        if(in_array($request->name, $globalTripInfos)){
            return response()->json(['errors' => ['name' => ['This info already exists']]], 422);
        }
        $trip = Trip::where('slug', $slug)->where('agency_id', userAgency('id'))->first();

        $request->validate([
            'name' => 'required|min:2',
            'icon' => 'nullable'
        ]);
        $order = userAgency()?->custom_trip_infos()->count();
        $info = CustomTripInfo::updateOrCreate([
            'slug' => Str::slug($request->name),
            'agency_id' => userAgency('id')
        ], [
            'name' => $request->name,
            'order' => $order,
            'icon' => $request->icon,
            'user_id' => auth()->id()
        ]);
        $savedInfos = UserTripInfo::where('trip_id', $trip->id)->orderBy('order')->get();

        if (UserTripInfo::where('trip_id', $trip->id)->count() > 0) {
            $user_trip_info = UserTripInfo::updateOrCreate([
                'trip_id' => $trip->id,
                'infoable_id' => $info->id,
                'infoable_type' => CustomTripInfo::class,
            ], [
                'order' => $order,
                'value' => null,
            ]);
        }
        return ApiResponse::successObject(new TripInfoResource($info), 'Tour Info stored', Response::HTTP_OK);
    }
}
