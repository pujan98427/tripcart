<?php

namespace App\Services\TripInsurance;

use App\Models\Trip;
use App\Models\TravelInsurancePlan;
use App\Models\TravelInsuranceTrip;
use App\Models\TripInsuranceAffiliateLink;
use Illuminate\Support\Facades\DB;

class TripInsuranceService
{
    public function getTripInsuranceData(Trip $trip): array
    {
        $agency = userAgency();

        // Get trip insurance data
        $tripInsuranceData = [
            'insuranceMandatory' => $trip->mandatory_insurance ?? false,
            'insuranceType' => $trip->insurance_type ?? 'predefined',
            'selectedInsurances' => [],
            'insuranceOrder' => [],
            'defaultInsurance' => null,
            'affiliateDescription' => '',
            'affiliateLabel' => '',
            'affiliateLink' => '',
        ];

        // Get selected insurance plans for predefined type
        $selectedInsurances = $trip->selectedTravelInsurance()
            ->with('travelInsurance')
            ->get();

        if ($selectedInsurances->isNotEmpty()) {
            $tripInsuranceData['selectedInsurances'] = $selectedInsurances->map(function ($insurance) {
                return [
                    'id' => $insurance->id,
                    'travelInsuranceId' => $insurance->travel_insurance_id,
                    'title' => $insurance->title,
                    'slug' => $insurance->slug,
                    'shortDescription' => $insurance->short_description,
                    'pricingType' => $insurance->pricing_type,
                    'price' => $insurance->price,
                    'coverageDetails' => $insurance->coverage_details ? json_decode($insurance->coverage_details, true) : [],
                    'label' => $insurance->label,
                    'isDefault' => $insurance->is_default,
                    'order' => $insurance->order,
                ];
            })->toArray();

            $tripInsuranceData['insuranceOrder'] = $selectedInsurances->pluck('id')->toArray();
            $defaultInsurance = $selectedInsurances->where('is_default', true)->first();
            $tripInsuranceData['defaultInsurance'] = $defaultInsurance ? (string)$defaultInsurance->id : null;
        }

        // Get affiliate link data
        $affiliateLink = $trip->affiliateInsuranceLinks()->first();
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
            if ($data['insuranceType'] === 'predefined') {
                $this->handlePredefinedInsurance($trip, $data);
            }

            // Handle affiliate link type (always preserve data)
            if ($this->shouldHandleAffiliateInsurance($data)) {
                $this->handleAffiliateInsurance($trip, $data);
            }
        });
    }

    public function removeTripInsurance(Trip $trip): void
    {
        DB::transaction(function () use ($trip) {
            // Remove all insurance data for the trip
            TravelInsuranceTrip::where('trip_id', $trip->id)->delete();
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

        // Remove existing trip insurance plans
        TravelInsuranceTrip::where('trip_id', $trip->id)->delete();

        // Add selected insurance plans
        if (!empty($selectedInsurances) && !empty($insurancePlans)) {
            foreach ($insurancePlans as $index => $planData) {
                $this->createTripInsurancePlan($trip, $planData, $index, $defaultInsurance);
            }
        }
    }

    private function createTripInsurancePlan(Trip $trip, array $planData, int $index, ?string $defaultInsurance): void
    {
        // Get original insurance plan
        $originalPlan = TravelInsurancePlan::find($planData['id']);
        if (!$originalPlan) {
            return;
        }

        // Create trip insurance with custom data
        TravelInsuranceTrip::create([
            'trip_id' => $trip->id,
            'travel_insurance_id' => $originalPlan->id,
            'title' => $originalPlan->title, // Keep original title
            'slug' => $originalPlan->slug, // Keep original slug
            'short_description' => $planData['shortDescription'] ?? $originalPlan->short_description,
            'pricing_type' => $planData['pricingType'] ?? $originalPlan->pricing_type,
            'price' => $planData['price'] ?? $originalPlan->price,
            'coverage_details' => $this->formatCoverageDetails($planData['coverageDetails'] ?? []),
            'label' => $planData['label'] ?? $originalPlan->label,
            'is_default' => $defaultInsurance == (string)$planData['id'],
            'order' => $index,
        ]);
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
        return $data['insuranceType'] === 'affiliate_link' ||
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
