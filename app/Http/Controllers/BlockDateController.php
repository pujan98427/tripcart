<?php

namespace App\Http\Controllers;

use App\Http\Requests\BlockDateRequest;
use App\Http\Resources\BlockDateResource;
use App\Models\BlockDate;
use App\Models\Trip;
use App\Response\ApiResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;

class BlockDateController extends Controller
{
    public function index($tripSlug = null)
    {
        $tripId = null;
        if($tripSlug){
            $tripId = Trip::where('slug', $tripSlug)->where('agency_id', userAgency('id'))->first()->id;
        }
        $blockDates = BlockDate::select(['id', 'start_date', 'end_date', 'trip_id', 'repeat_every_year'])->where('agency_id', userAgency('id'))->where('is_global', $tripId ? false : true)->where('trip_id', $tripId)->get();

        return BlockDateResource::collection($blockDates);
    }

    public function store(BlockDateRequest $request)
    {
        $data = $request->date;
        $tripId = null;
        // Check if the request is from a single trip or global
        if(count($data) > 0 && !is_null($data[0]['trip_slug'])){
            $trip = Trip::where('slug', $data[0]['trip_slug'])->where('agency_id', userAgency('id'))->first();
            if(!$trip){
                return ApiResponse::error([], 'Trip not found', 404);
            } else{
                $tripId = $trip->id;
            }
        }
        foreach($data as $index => $date){
            $blockDate = BlockDate::updateOrCreate([
                'agency_id' => userAgency('id'),
                'is_global' => $tripId ? false : true,
                'trip_id' => $tripId,
                'start_date' => $date['start_date'],
                'end_date' => $date['end_date'],
            ],[
                'agency_id' => userAgency('id'),
                'is_global' => $tripId ? false : true,
                'trip_id' => $tripId,
                'start_date' => $date['start_date'],
                'end_date' => $date['end_date'],
                'repeat_every_year' => (bool) $date['repeat_every_year'],
            ]);
            $data[$index]['identifier'] = Crypt::encryptString($blockDate->id);
        }

        if(!isset($tripId)){
            // Remove the cache of all the trips if the block date is global
            $agencyTrips = Trip::where('agency_id', userAgency('id'))->pluck('id');
            foreach($agencyTrips as $agencyTripId){
                $trip_date_service_cache_name = "trip_date_service_" . $agencyTripId;
                $trip_next_departure_service_cache_name = "trip_next_departure_service_" . $agencyTripId;
                Cache::forget($trip_date_service_cache_name);
                Cache::forget($trip_next_departure_service_cache_name);
            }
        }

        return ApiResponse::success(['blockDates' => $data], 'Block dates added successfully');
    }

    public function delete($identifier)
    {
        $id = Crypt::decryptString($identifier);
        $blockDateId = BlockDate::where('id', $id)->first();
        if(!$blockDateId){
            return ApiResponse::error([], 'Block date not found', 404);
        }
        $blockDateId->delete();
        return ApiResponse::success([], 'Block date deleted successfully');
    }
}
