<?php

namespace App\Services\TripInsurance;

use App\Enums\InsuranceType;
use App\Models\Trip;
use App\Models\TravelInsurancePlan;
use App\Models\TravelInsurancePlanTrip;
use App\Models\TripInsuranceAffiliateLink;
use Illuminate\Support\Facades\DB;

class TripInsuranceService
{
    public function getTripInsuranceData(Trip $trip): array
    {
        // Get trip insurance data
        $tripInsuranceData = [
            'insuranceMandatory' => $trip->mandatory_insurance ?? false,
            'insuranceType' => $trip->insurance_type ?? InsuranceType::PREDEFINED->value,
            'selectedInsurancePlans' => [],
            'insurancePlanOrder' => [],
            'defaultInsurancePlan' => null,
            'affiliateDescription' => '',
            'affiliateLabel' => '',
            'affiliateLink' => '',
        ];

        // Get selected insurance plans for predefined type
        $selectedInsurancePlans = $trip->travelInsurancePlans;

        if ($selectedInsurancePlans->isNotEmpty()) {
            $tripInsuranceData['selectedInsurances'] = $selectedInsurancePlans->map(function ($insurancePlan) {
                return [
                    'id' => $insurancePlan->id,
                    'travelInsurancePlanId' => $insurancePlan->id,
                    'title' => $insurancePlan->pivot->title,
                    'slug' => $insurancePlan->pivot->slug,
                    'shortDescription' => $insurancePlan->pivot->short_description,
                    'pricingType' => $insurancePlan->pivot->pricing_type,
                    'price' => $insurancePlan->pivot->price,
                    'coverageDetails' => $insurancePlan->pivot->coverage_details ? json_decode($insurancePlan->pivot->coverage_details, true) : [],
                    'label' => $insurancePlan->pivot->label,
                    'isDefault' => $insurancePlan->pivot->is_default,
                    'order' => $insurancePlan->pivot->order,
                ];
            })->toArray();

            $tripInsuranceData['insurancePlanOrder'] = $selectedInsurancePlans->pluck('id')->toArray();
            $defaultInsurance = $selectedInsurancePlans->where('pivot.is_default', true)->first();
            $tripInsuranceData['defaultInsurance'] = $defaultInsurance ? (string)$defaultInsurance->id : null;
        }

        // Get affiliate link data
        $affiliateLink = $trip->affiliateInsuranceLink;
        if ($affiliateLink) {
            $tripInsuranceData['affiliateDescription'] = $affiliateLink->description ?? '';
            $tripInsuranceData['affiliateLabel'] = $affiliateLink->link_label ?? '';
            $tripInsuranceData['affiliateLink'] = $affiliateLink->link_url ?? '';
        }

        return $tripInsuranceData;
    }

    public function getAvailableInsurancePlans(): array
    {
        $agency = userAgency();

        return TravelInsurancePlan::where('agency_id', $agency->id)
            ->where('is_active', true)
            ->with('travelInsurance')
            ->get()
            ->map(function ($plan) {
                return [
                    'id' => $plan->id,
                    'title' => $plan->title,
                    'shortDescription' => $plan->short_description,
                    'pricingType' => $plan->pricing_type,
                    'price' => $plan->price,
                    'coverageDetails' => $plan->coverage_details ? json_decode($plan->coverage_details, true) : [],
                    'label' => $plan->label,
                ];
            })
            ->toArray();
    }

    public function saveTripInsurance(Trip $trip, array $data): void
    {
        DB::transaction(function () use ($trip, $data) {
            // Update trip basic insurance settings
            $trip->update([
                'mandatory_insurance' => $data['insuranceMandatory'] ?? false,
                'insurance_type' => $data['insuranceType'],
            ]);

            // Handle predefined insurance type
            if ($data['insuranceType'] === InsuranceType::PREDEFINED->value) {
                $this->handlePredefinedInsurance($trip, $data);
            }

            // Handle affiliate link type
            if ($this->shouldHandleAffiliateInsurance($data)) {
                $this->handleAffiliateInsurance($trip, $data);
            }
        });
    }

    public function removeTripInsurance(Trip $trip): void
    {
        DB::transaction(function () use ($trip) {
            // Remove all insurance data for the trip using sync
            $trip->travelInsurancePlans()->sync([]);
            TripInsuranceAffiliateLink::where('trip_id', $trip->id)->delete();

            // Reset trip insurance settings
            $trip->update([
                'mandatory_insurance' => false,
                'insurance_type' => null,
            ]);
        });
    }

    private function handlePredefinedInsurance(Trip $trip, array $data): void
    {
        $selectedInsurances = $data['selectedInsurances'] ?? [];
        $insurancePlans = $data['insurancePlans'] ?? [];
        $defaultInsurance = $data['defaultInsurance'] ?? null;
        $insuranceOrder = $data['insuranceOrder'] ?? [];

        // Prepare sync data
        $syncData = [];

        if (!empty($selectedInsurances) && !empty($insurancePlans)) {
            foreach ($insurancePlans as $index => $planData) {
                $originalPlan = TravelInsurancePlan::find($planData['id']);
                if (!$originalPlan) {
                    continue;
                }

                // Find the order from insuranceOrder array or use index as fallback
                $order = array_search($planData['id'], $insuranceOrder);
                $order = $order !== false ? $order : $index;

                $syncData[$originalPlan->id] = [
                    'title' => $originalPlan->title, // Keep original title
                    'slug' => $originalPlan->slug, // Keep original slug
                    'short_description' => $planData['shortDescription'],
                    'pricing_type' => $planData['pricingType'] ?? $originalPlan->pricing_type,
                    'price' => $planData['price'] ?? $originalPlan->price,
                    'coverage_details' => $this->formatCoverageDetails($planData['coverageDetails'] ?? []),
                    'label' => $planData['label'] ?? "",
                    'is_default' => $defaultInsurance == (string)$planData['id'],
                    'order' => $order,
                ];
            }
        }

        // Sync the relationship with pivot data
        $trip->travelInsurancePlans()->sync($syncData);
    }

    private function handleAffiliateInsurance(Trip $trip, array $data): void
    {
        $affiliateData = [
            'trip_id' => $trip->id,
            'link_label' => $data['affiliateLabel'] ?? '',
            'link_url' => $data['affiliateLink'] ?? '',
            'description' => $data['affiliateDescription'] ?? '',
        ];

        // Update or create affiliate link
        TripInsuranceAffiliateLink::updateOrCreate(
            ['trip_id' => $trip->id],
            $affiliateData
        );
    }

    private function shouldHandleAffiliateInsurance(array $data): bool
    {
        return $data['insuranceType'] === InsuranceType::AFFILIATE_LINK->value ||
            isset($data['affiliateDescription']) ||
            isset($data['affiliateLabel']) ||
            isset($data['affiliateLink']);
    }

    private function formatCoverageDetails($coverageDetails): string
    {
        return is_string($coverageDetails)
            ? $coverageDetails
            : json_encode($coverageDetails);
    }
}
