<?php

namespace App\Http\Controllers\Tour;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tour\ItineraryInfoRequest;
use App\Models\Tour\ItineraryInfo;
use Illuminate\Http\Request;
use App\Response\ApiResponse;
use Symfony\Component\HttpFoundation\Response;
use Exception;

class ItineraryInfoController extends Controller
{
    public function index()
    {
        try {
            $itineraryInfo = ItineraryInfo::select('id','name','slug','icon','placeholder','status')->where('agency_id', userAgency('id'))->get();
            return ApiResponse::success($itineraryInfo, "Itinerary info data fetched successfully.", Response::HTTP_OK);
        } catch (Exception $e) {
            return ApiResponse::error([], 'Failed to fetch itinerary info data.');
        }
    }

    public function store(ItineraryInfoRequest $request)
    {
        try {
            foreach ($request->info as $info) {
                ItineraryInfo::updateOrCreate(
                    ['id' => $info['id']??null],
                    ['agency_id' => userAgency('id'), 'slug' => slug($info['name'])] + $info
                );
            }
            return ApiResponse::success([], "Itinerary info saved successfully.", Response::HTTP_OK);
        } catch (Exception $e) {
            return ApiResponse::error([], 'Failed to save itinerary info.');
        }
    }

    public function destroy($id)
    {
        try {
            $itineraryInfo = ItineraryInfo::findOrFail($id);
            $itineraryInfo->delete();
            return ApiResponse::success([], "Itinerary info deleted successfully.", Response::HTTP_OK);
        } catch (Exception $e) {
            return ApiResponse::error([], 'Failed to delete itinerary info.');
        }
    }
}
