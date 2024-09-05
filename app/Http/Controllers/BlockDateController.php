<?php

namespace App\Http\Controllers;

use App\Http\Requests\BlockDateRequest;
use App\Http\Resources\BlockDateResource;
use App\Models\BlockDate;
use App\Models\Trip;
use App\Response\ApiResponse;

class BlockDateController extends Controller
{
    public function index($tripSlug = null)
    {
        if($tripSlug){
            $tripId = Trip::where('slug', $tripSlug)->firstOrFail()->id;
            $blockDates = BlockDate::where('agency_id', userAgency('id'))->where('trip_id', $tripId)->get();
        } else{
            $blockDates = BlockDate::where('agency_id', userAgency('id'))->get();
        }

        return BlockDateResource::collection($blockDates);
    }

    public function store(BlockDateRequest $request)
    {
        $data = $request->date;
        $tripId = null;
        if(array_key_exists('trip_slug', $data[0])){
            $trip = Trip::where('slug', $data['trip_slug'])->first();
            if(!$trip){
                return ApiResponse::error([], 'Trip not found', 404);
            } else{
                $tripId = $trip->id;
            }
            userAgency()?->blockDates()->where('is_global', false)->where('trip_id', $tripId)->delete();
        }else{
            userAgency()?->blockDates()->where('is_global', true)->delete();
        }
        foreach($data as $date){
            BlockDate::create([
                'agency_id' => userAgency('id'),
                'is_global' => $tripId ? false : true,
                'trip_id' => $tripId,
                'start_date' => $date['start_date'],
                'end_date' => $date['end_date'],
            ]);
        }

        return ApiResponse::success([], 'Block dates added successfully');
    }
}
