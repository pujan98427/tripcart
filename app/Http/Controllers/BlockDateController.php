<?php

namespace App\Http\Controllers;

use App\Http\Requests\BlockDateRequest;
use App\Http\Resources\BlockDateResource;
use App\Models\BlockDate;
use App\Models\Trip;
use Symfony\Component\HttpFoundation\Response;
use App\Response\ApiResponse;

class BlockDateController extends Controller
{
    public function index($tripSlug = null)
    {
        $tripId = null;
        if($tripSlug){
            $tripId = Trip::where('slug', $tripSlug)->first()->id;
        }
        $blockDates = BlockDate::select(['start_date', 'end_date', 'trip_id'])->where('agency_id', userAgency('id'))->where('is_global', $tripId ? false : true)->where('trip_id', $tripId)->get();

        return BlockDateResource::collection($blockDates);
    }

    public function store(BlockDateRequest $request)
    {
        $data = $request->date;
        $tripId = null;
        // TODO: need to look in some scenarios the trip slug is not found when hit from the tripDateSetting
        // Check if the request is from a single trip or global
        if(count($data) > 0 && !is_null($data[0]['trip_slug'])){
            $trip = Trip::where('slug', $data[0]['trip_slug'])->first();
            if(!$trip){
                return ApiResponse::error([], 'Trip not found', 404);
            } else{
                $tripId = $trip->id;
            }
        }
        foreach($data as $date){
            $savingData = [
                'agency_id' => userAgency('id'),
                'is_global' => $tripId ? false : true,
                'trip_id' => $tripId,
                'start_date' => $date['start_date'],
                'end_date' => $date['end_date'],
            ];
            BlockDate::updateOrCreate($savingData,$savingData);
        }

        return ApiResponse::success([], 'Block dates added successfully');
    }
}
