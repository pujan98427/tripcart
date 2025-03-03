<?php

namespace App\Http\Controllers\Widget;

use App\Http\Controllers\Controller;
use App\Http\Requests\Widget\AltitudeChartConfigRequest;
use App\Models\Widget\AltitudeChartConfig;
use Exception;
use App\Response\ApiResponse;
use Symfony\Component\HttpFoundation\Response;

class AltitudeChartController extends Controller
{
    public function index()
    {
        try {
            $altitudeChart = AltitudeChartConfig::select('title','description','position','altitude_unit','theme_color')->where('agency_id', userAgency('id'))->first();
            return ApiResponse::success([$altitudeChart], "Altitude chart data fetched successfully.", Response::HTTP_OK);
        } catch (Exception $e) {
            return ApiResponse::error([], 'Failed to fetch altitude chart data.');
        }
    }

    public function store(AltitudeChartConfigRequest $request)
    {
        try {
            $altitudeChart = AltitudeChartConfig::updateOrCreate(
                ['agency_id' => userAgency('id')],
                $request->all() + ['is_enabled' => (bool)userAgency()->feature()->first()?->is_altitude_chart_enabled]
            );
            return ApiResponse::success([$altitudeChart], "Altitude chart saved successfully.", Response::HTTP_OK);
        } catch (Exception $e) {
            return ApiResponse::error([], 'Failed to save altitude chart configuration.');
        }
    }    
}
