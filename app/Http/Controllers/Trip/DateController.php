<?php

namespace App\Http\Controllers\Trip;

use App\Http\Controllers\Controller;
use App\Http\Requests\Trip\DateStoreRequest;
use App\Models\Trip;
use App\Models\TripDate;
use App\Response\ApiResponse;
use Illuminate\Http\Request;

class DateController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    public function store(string $slug, DateStoreRequest $request)
    {
        $trip = Trip::where('slug', $slug)->where('user_id', auth()->id())->first();

        if (!$trip) {
            ApiResponse::error([], 'Trip not found');
        }

        $trip->dates()->delete();

        $trip->buffer_time = json_encode([
            'time' => $request->bufferTime,
            'duration' => $request->bufferDuration
        ]);

        $trip->save();

        foreach ($request->dates as $date) {
            TripDate::create([
                'trip_id' => $trip->id,
                'starting_at' => $date['startingDate'],
                'total_pax' => $date['totalPax'],
                'selling_price' => $date['sellingPrice'],
                'selling_type' => $date['sellingType'],
                'repeat_enabled' => $date['enableRepeat'],
                'repeats' => json_encode([
                    'in' => $date['repeatIn'],
                    'when' => $date['repeatSpecific']
                ]),
                'repeat_ends_at' => $date['repeatUntil']
            ]);
        }

        return ApiResponse::created('Created successfully');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(DateStoreRequest $request, string $slug)
    {

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
