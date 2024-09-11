<?php

namespace App\Http\Controllers;

use App\Http\Requests\BlockDateRequest;
use App\Http\Resources\BlockDateResource;
use App\Models\BlockDate;
use App\Models\Trip;
use Symfony\Component\HttpFoundation\Response;
use App\Response\ApiResponse;
use Illuminate\Support\Facades\Crypt;

class BlockDateController extends Controller
{
    public function index($tripSlug = null)
    {
        $tripId = null;
        if($tripSlug){
            $tripId = Trip::where('slug', $tripSlug)->first()->id;
        }
        $blockDates = BlockDate::select(['id', 'start_date', 'end_date', 'trip_id'])->where('agency_id', userAgency('id'))->where('is_global', $tripId ? false : true)->where('trip_id', $tripId)->get();

        return BlockDateResource::collection($blockDates);
    }

    public function store(BlockDateRequest $request)
    {
        $data = $request->date;
        $tripId = null;
        // Check if the request is from a single trip or global
        if(count($data) > 0 && !is_null($data[0]['trip_slug'])){
            $trip = Trip::where('slug', $data[0]['trip_slug'])->first();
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
