<?php

namespace App\Http\Controllers\Trip;

use App\Http\Controllers\Controller;
use App\Http\Requests\Trip\TripInsuranceRequest;
use App\Models\Trip;
use App\Response\ApiResponse;
use App\Services\TripInsurance\TripInsuranceService;
use Illuminate\Http\JsonResponse;

class TripInsuranceController extends Controller
{
    public function __construct(
        private readonly TripInsuranceService $tripInsuranceService
    ) {}

    /**
     * Display the trip insurance settings.
     */
    public function show($tripSlug): JsonResponse
    {
        try {
            $trip = Trip::query()
                ->where('slug', $tripSlug)
                ->where('agency_id', userAgency('id'))
                ->firstOrFail();

            $data = [
                'tripInsurance' => $this->tripInsuranceService->getTripInsuranceData($trip),
                'availableInsurancePlans' => $this->tripInsuranceService->getAvailableInsurancePlans(),
            ];

            return ApiResponse::success(
                $data,
                'Trip insurance data retrieved successfully'
            );
        } catch (\Exception $e) {
            return ApiResponse::error(
                [],
                'Failed to retrieve trip insurance data: ' . $e->getMessage(),
                500
            );
        }
    }

    /**
     * Store or update trip insurance settings.
     */
    public function store(TripInsuranceRequest $request, $tripSlug): JsonResponse
    {
        try {
            $trip = Trip::query()
                ->where('slug', $tripSlug)
                ->where('agency_id', userAgency('id'))
                ->firstOrFail();

            $this->tripInsuranceService->saveTripInsurance($trip, $request->validated());

            return ApiResponse::success(
                [],
                'Trip insurance settings saved successfully'
            );
        } catch (\Exception $e) {
            return ApiResponse::error(
                [],
                'Failed to save trip insurance settings: ' . $e->getMessage(),
                500
            );
        }
    }

    /**
     * Remove trip insurance settings.
     */
    public function destroy(Trip $trip): JsonResponse
    {
        try {
            $this->tripInsuranceService->removeTripInsurance($trip);

            return ApiResponse::success(
                [],
                'Trip insurance settings removed successfully'
            );
        } catch (\Exception $e) {
            return ApiResponse::error(
                [],
                'Failed to remove trip insurance settings: ' . $e->getMessage(),
                500
            );
        }
    }
}
