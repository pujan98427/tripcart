<?php

namespace App\Http\Controllers\Trip;

use App\Http\Controllers\Controller;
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
            if ($trip = Trip::whereSlug($slug)->whereUserId(auth()->user()->id)->where('agency_id', auth()->user()->agency_id)->first()) {
                $savedInfos = UserTripInfo::where('trip_id', $trip->id)->orderBy('order')->get();
                if ($savedInfos->count() > 0) {
                    $tripInfos = SavedTripInfoResource::collection($savedInfos);
                } else {
                    $tripInfos = TripInfoResource::collection(CustomTripInfo::where('user_id', auth()->user()->id)->whereStatus(true)->orderBy('order')->get());
                }
            }
        }
        return ApiResponse::successObject($tripInfos, 'Fetched successfully');
    }
    public function store(string $slug, TripInfoRequest $request)
    {
        $trip = Trip::where('slug', $slug)->where('user_id', auth()->user()->id)->where('agency_id', auth()->user()->agency_id)->first();

        if (!$trip) {
            ApiResponse::error([], 'Tour not found', Response::HTTP_NOT_FOUND);
        }

        $index = 1;
        foreach ($request->infos as $info) {
            UserTripInfo::updateOrCreate([
                'trip_id' => $trip->id,
                'infoable_id' => $info['trip_info']['id'],
                'infoable_type' => CustomTripInfo::class,
            ], [
                'trip_id' => $trip->id,
                'infoable_id' => $info['trip_info']['id'],
                'infoable_type' => CustomTripInfo::class,
                'order' => $index,
                'value' => $info['value']
            ]);
            $index++;
        }
        $trip->update(['is_published'=>booleanValToNum($request->is_published)]);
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
        $trip = Trip::where('slug', $slug)->where('user_id', auth()->user()->id)->where('agency_id', auth()->user()->agency_id)->first();

        $request->validate([
            'name' => 'required|min:2',
            'icon' => 'nullable'
        ]);
        $order = auth()->user()->custom_trip_infos()->count();
        $info = CustomTripInfo::create([
            'slug' => Str::slug($request->name),
            'user_id' => auth()->user()->id,
            'agency_id' => auth()->user()->agency_id,
            'name' => $request->name,
            'order' => $order,
            'icon' => $request->icon,
        ]);
        $savedInfos = UserTripInfo::where('trip_id', $trip->id)->orderBy('order')->get();

        if (UserTripInfo::where('trip_id', $trip->id)->count() > 0) {
            $user_trip_info = UserTripInfo::updateOrCreate([
                'trip_id' => $trip->id,
                'infoable_id' => $info->id,
                'infoable_type' => CustomTripInfo::class,
            ], [
                'trip_id' => $trip->id,
                'infoable_id' => $info->id,
                'infoable_type' => CustomTripInfo::class,
                'order' => $order,
                'value' => null,
            ]);
        }
        return ApiResponse::successObject(new TripInfoResource($info), 'Tour Info stored', Response::HTTP_OK);
    }
}
