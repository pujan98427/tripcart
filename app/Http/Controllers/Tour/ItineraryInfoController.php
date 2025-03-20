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
            $itineraryInfo = ItineraryInfo::select('id','name','slug','icon','placeholder','status', 'is_deletable')->where('agency_id', userAgency('id'))->get();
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
                    if(isset($info['id']) && $info['id']){
                        $itineraryInfo = ItineraryInfo::find($info['id']);
                        $itineraryInfo->update($info);
                    }else{
                        $slug = slug($info['name']);
                        $itineraryInfo = ItineraryInfo::where('slug', $slug)
                            ->where('agency_id', userAgency('id'))
                            ->first();
                        
                        if ($itineraryInfo) {
                            $itineraryInfo->update($info);
                        } else {
                            ItineraryInfo::create([
                                'agency_id' => userAgency('id'),
                                'slug' => $slug
                            ] + $info);
                        }
                    }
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
