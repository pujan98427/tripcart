<?php

namespace App\Http\Controllers\Tour;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tour\ItineraryInfoRequest;
use App\Models\Tour\ItineraryInfo;
use Illuminate\Http\Request;
use App\Response\ApiResponse;
use Symfony\Component\HttpFoundation\Response;
use Exception;
use Illuminate\Support\Facades\DB;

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
            return DB::transaction(function() use ($request) {
                foreach ($request->info as $info) {
                    $slug = slug($info['name']);
                    
                    // Check if slug exists for different agency
                    $existingInfo = ItineraryInfo::where('slug', $slug)
                        ->where('agency_id', '!=', userAgency('id'))
                        ->exists();

                    if ($existingInfo) {
                        throw new Exception('This itinerary info name already exists for another agency.');
                    }

                    // Check if slug exists for same agency but different ID
                    if (isset($info['id'])) {
                        $duplicateSlug = ItineraryInfo::where('slug', $slug)
                            ->where('agency_id', userAgency('id'))
                            ->where('id', '!=', $info['id'])
                            ->exists();
                    } else {
                        $duplicateSlug = ItineraryInfo::where('slug', $slug)
                            ->where('agency_id', userAgency('id'))
                            ->exists();
                    }

                    if ($duplicateSlug) {
                        throw new Exception('This itinerary info name already exists.');
                    }

                    ItineraryInfo::updateOrCreate(
                        ['id' => $info['id'] ?? null],
                        ['agency_id' => userAgency('id'), 'slug' => $slug] + $info
                    );
                }                
                return ApiResponse::success([], "Itinerary info saved successfully.", Response::HTTP_OK);
            });
        } catch (Exception $e) {
            return ApiResponse::error([], $e->getMessage());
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
