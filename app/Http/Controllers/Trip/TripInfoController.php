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
    public function index(Request $request)
    {
        $savedTripInfos = [];
        if ($request->trip_slug) {
            $trip = Trip::whereSlug($request->trip_slug)->first();
            $savedInfos = UserTripInfo::where('user_id', auth()->user()->id)->where('trip_id',$trip->id)->orderBy('order')->get();
            $savedTripInfos = SavedTripInfoResource::collection($savedInfos);
        }
        $tripInfos = CustomTripInfo::where('user_id', auth()->user()->id)->orderBy('order')->get();
        return ApiResponse::success(['savedTripInfos' => $savedTripInfos, 'trip_infos' => TripInfoResource::collection($tripInfos)],'Trip Info created successfully');
    }
    public function store(string $slug, TripInfoRequest $request)
    {
        $trip = Trip::where('slug', $slug)->first();

        if (!$trip) {
            ApiResponse::error([], 'Trip not found', Response::HTTP_NOT_FOUND);
        }

        $index = 1;
        foreach ($request->infos as $info) {
            UserTripInfo::create([
                'trip_id' => $trip->id,
                'infoable_id' => $info['id'],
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
