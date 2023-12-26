<?php

namespace App\Http\Controllers\Trip;

use App\Http\Controllers\Controller;
use App\Http\Requests\Trip\TripInfoRequest;
use App\Models\CustomTripInfo;
use App\Models\Trip;
use App\Models\TripInfo;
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
            if ($trip = Trip::whereSlug($slug)->whereUserId(auth()->user()->id)->first()) {
                $savedInfos = UserTripInfo::where('trip_id', $trip->id)->orderBy('order')->get();
                if ($savedInfos->count() > 0) {
                    $tripInfos = SavedTripInfoResource::collection($savedInfos);
                } else {
                    $tripInfos = TripInfoResource::collection(CustomTripInfo::where('user_id', auth()->user()->id)->whereStatus(true)->orderBy('order')->get());
                }
            }
        }
        return ApiResponse::successObject($tripInfos, 'Trip Info fetched successfully');
    }
    public function store(string $slug, TripInfoRequest $request)
    {
        $trip = Trip::where('slug', $slug)->where('user_id', auth()->user()->id)->first();

        if (!$trip) {
            ApiResponse::error([], 'Trip not found', Response::HTTP_NOT_FOUND);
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

        return ApiResponse::created('Trip Info created successfully');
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
}
