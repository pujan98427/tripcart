<?php

namespace App\Http\Controllers\Builder;

use App\Http\Controllers\Controller;
use App\Http\Requests\Builder\CheckoutFormTravelerRequest;
use App\Models\Builder\CheckoutFormTraveler;
use App\Models\Country;
use Illuminate\Http\Request;
use App\Response\ApiResponse;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class CheckoutFormTravelerController extends Controller
{
    public function index()
    {
        try {
            $leadTravelers = $this->getTravelerData('leadTraveller');
            $additionalTravelers = $this->getTravelerData('additionalTraveller');
            $countries = Country::select('id', 'name')->get();

            return ApiResponse::success([
                'lead_travelers' => $leadTravelers,
                'additional_travelers' => $additionalTravelers,
                'countries' => $countries
            ], "Traveler data fetched successfully.", Response::HTTP_OK);
        } catch (\Exception $e) {
            Log::error('Failed to fetch traveler data: ' . $e->getMessage());
            return ApiResponse::error([], 'Failed to fetch traveler data.');
        }
    }

    public function store(CheckoutFormTravelerRequest $request)
    {
        try {
            $checkoutFormTraveler = CheckoutFormTraveler::updateOrCreate(
                ['agency_id' => userAgency('id'), 'type' => $request->traveller_category],
                ['form_fields' => $request->form_fields]
            );

            return ApiResponse::successObject($checkoutFormTraveler?->form_fields??[], 'Traveler form saved successfully.', Response::HTTP_CREATED);
        } catch (\Exception $e) {
            Log::error('Failed to save traveler form: ' . $e->getMessage());
            return ApiResponse::error([], 'Failed to save traveler form.');
        }
    }

    public function updateSettings(Request $request)
    {
        try {
            CheckoutFormTraveler::userAgency()->leadTraveller()->update(['status' => (bool)$request->is_lead_traveler_enabled??false]);
            CheckoutFormTraveler::userAgency()->additionalTraveller()->update(['status' => (bool)$request->is_additional_traveler_enabled??false]);
            return ApiResponse::successObject([], 'Settings updated successfully.', Response::HTTP_CREATED);
        } catch (\Exception $e) {
            Log::error('Failed to update traveler form settings: ' . $e->getMessage());
            return ApiResponse::error([], 'Failed to update traveler form settings.');
        }
    }

    private function getTravelerData($travelerType)
    {
        return CheckoutFormTraveler::select('type', 'form_fields', 'status')
            ->userAgency()
            ->$travelerType()
            ->first();
    }
}
