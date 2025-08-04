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
use Illuminate\Support\Str;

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
        return ApiResponse::success([
            'travelInsurance' => new TravelInsuranceResource($travelInsurance)
        ], 'Travel insurance settings retrieved successfully');
    }

    public function store(TravelInsuranceRequest $request): JsonResponse
    {
        $agency = userAgency();
        $data = $request->validated();

        // Generate slug for settings if not exists
        $settingsSlug = $data['settings']['slug'] ?? Str::slugify(TravelInsurance::class, $data['settings']['sectionTitle']);

        // Update or create travel insurance settings
        $travelInsurance = TravelInsurance::updateOrCreate(
            ['agency_id' => $agency->id],
            [
                'slug' => $settingsSlug,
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

        // Handle plans - update existing or create new
        foreach ($data['plans'] ?? [] as $planData) {
            if (!empty($planData['slug'])) {
                // Update existing plan
                TravelInsurancePlan::where('slug', $planData['slug'])
                    ->where('agency_id', $agency->id)
                    ->update([
                        'title' => $planData['title'],
                        'short_description' => $planData['shortDescription'] ?? '',
                        'pricing_type' => $planData['pricingType'],
                        'fixed_price' => $planData['pricingType'] === 'fixed' ? $planData['fixedPrice'] : 0,
                        'percentage' => $planData['pricingType'] === 'percentage' ? $planData['percentage'] : 0,
                        'coverage_details' => $planData['coverageDetails'] ?? '',
                        'label' => $planData['label'] ?? '',
                    ]);
            } else {
                // Create new plan with generated slug
                $planSlug = Str::slugify(TravelInsurancePlan::class, $planData['title']);
                TravelInsurancePlan::create([
                    'agency_id' => $agency->id,
                    'travel_insurance_id' => $travelInsurance->id,
                    'slug' => $planSlug,
                    'title' => $planData['title'],
                    'short_description' => $planData['shortDescription'] ?? '',
                    'pricing_type' => $planData['pricingType'],
                    'fixed_price' => $planData['pricingType'] === 'fixed' ? $planData['fixedPrice'] : 0,
                    'percentage' => $planData['pricingType'] === 'percentage' ? $planData['percentage'] : 0,
                    'coverage_details' => $planData['coverageDetails'] ?? '',
                    'label' => $planData['label'] ?? '',
                ]);
            }
        }

        return ApiResponse::success([], 'Travel insurance settings saved successfully');
    }

    public function deletePlan($slug): JsonResponse
    {
        $agency = userAgency();
        $plan = TravelInsurancePlan::where('slug', $slug)
            ->where('agency_id', $agency->id)
            ->first();

        if (!$plan) {
            return ApiResponse::error([], 'Plan not found', 404);
        }

        if (!$plan) {
            return ApiResponse::error([], 'Plan not found', 404);
        }

        $plan->delete();

        return ApiResponse::success([], 'Plan deleted successfully');
    }

    public function duplicatePlan(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'planSlug' => 'required|string|exists:travel_insurance_plans,slug',
        ]);

        if ($validator->fails()) {
            return ApiResponse::error($validator->errors()->toArray(), 'Validation failed', 422);
        }

        $agency = userAgency();
        $originalPlan = TravelInsurancePlan::where('slug', $request->planSlug)
            ->where('agency_id', $agency->id)
            ->first();

        if (!$originalPlan) {
            return ApiResponse::error([], 'Plan not found', 404);
        }

        $duplicatedPlan = $originalPlan->replicate();
        $duplicatedPlan->title = $originalPlan->title . ' (Copy)';
        $duplicatedPlan->slug = Str::slugify(TravelInsurancePlan::class, $duplicatedPlan->title);
        $duplicatedPlan->save();

        return ApiResponse::success([
            'plan' => new TravelInsurancePlanResource($duplicatedPlan)
        ], 'Plan duplicated successfully');
    }
}
