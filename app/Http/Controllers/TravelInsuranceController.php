<?php

namespace App\Http\Controllers;

use App\Http\Requests\TravelInsuranceRequest;
use App\Http\Resources\TravelInsuranceResource;
use App\Http\Resources\DefaultTravelInsuranceResource;
use App\Http\Resources\TravelInsurancePlanResource;
use App\Models\TravelInsurance;
use App\Models\TravelInsurancePlan;
use App\Response\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TravelInsuranceController extends Controller
{
    public function index(): JsonResponse
    {
        $agency = userAgency();

        $travelInsurance = TravelInsurance::where('agency_id', $agency->id)
            ->with('plans')
            ->first();

        if (!$travelInsurance) {
            return response()->json(new DefaultTravelInsuranceResource(null));
        }

        return response()->json(new TravelInsuranceResource($travelInsurance));
    }

    public function store(TravelInsuranceRequest $request): JsonResponse
    {
        $agency = userAgency();
        $data = $request->validated();

        // Update or create travel insurance settings
        $travelInsurance = TravelInsurance::updateOrCreate(
            ['agency_id' => $agency->id],
            [
                'section_title' => $data['settings']['sectionTitle'],
                'description' => $data['settings']['description'] ?? '',
                'question' => $data['settings']['travelInsuranceQuestion'] ?? '',
                'yes_label' => $data['settings']['yesLabel'],
                'no_label' => $data['settings']['noLabel'],
                'insurance_plans_title' => $data['settings']['insurancePlansTitle'],
                'view_details_button_label' => $data['settings']['viewDetailsButtonLabel'],
                'display_per_day_price_breakdown' => $data['settings']['displayPerDayPriceBreakdown'] ?? false,
            ]
        );

        // Delete existing plans and create new ones
        $travelInsurance->plans()->delete();

        foreach ($data['plans'] ?? [] as $planData) {
            // Only create plans that have valid data (frontend sends all plans including fresh ones)
            TravelInsurancePlan::create([
                'agency_id' => $agency->id,
                'travel_insurance_id' => $travelInsurance->id,
                'title' => $planData['title'],
                'short_description' => $planData['shortDescription'] ?? '',
                'pricing_type' => $planData['pricingType'],
                'fixed_price' => $planData['pricingType'] === 'fixed' ? $planData['fixedPrice'] : 0,
                'percentage' => $planData['pricingType'] === 'percentage' ? $planData['percentage'] : 0,
                'coverage_details' => $planData['coverageDetails'] ?? '',
                'label' => $planData['label'] ?? '',
            ]);
        }

        return ApiResponse::success([], 'Travel insurance settings saved successfully');
    }

    public function deletePlan(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'planId' => 'required|integer|exists:travel_insurance_plans,id',
        ]);

        if ($validator->fails()) {
            return ApiResponse::error($validator->errors()->toArray(), 'Validation failed', 422);
        }

        $agency = userAgency();
        $plan = TravelInsurancePlan::where('id', $request->planId)
            ->where('agency_id', $agency->id)
            ->first();

        if (!$plan) {
            return ApiResponse::error([], 'Plan not found', 404);
        }

        $plan->delete();

        return ApiResponse::success([], 'Plan deleted successfully');
    }

    public function duplicatePlan(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'planId' => 'required|integer|exists:travel_insurance_plans,id',
        ]);

        if ($validator->fails()) {
            return ApiResponse::error($validator->errors()->toArray(), 'Validation failed', 422);
        }

        $agency = userAgency();
        $originalPlan = TravelInsurancePlan::where('id', $request->planId)
            ->where('agency_id', $agency->id)
            ->first();

        if (!$originalPlan) {
            return ApiResponse::error([], 'Plan not found', 404);
        }

        $duplicatedPlan = $originalPlan->replicate();
        $duplicatedPlan->title = $originalPlan->title . ' (Copy)';
        $duplicatedPlan->save();

        return ApiResponse::success([
            'plan' => new TravelInsurancePlanResource($duplicatedPlan)
        ], 'Plan duplicated successfully');
    }
}
