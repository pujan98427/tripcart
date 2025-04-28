<?php

namespace App\Http\Controllers\Builder;

use App\Http\Controllers\Controller;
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

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'traveller_category' => 'required|string',
            'form_fields' => 'required|array',
        ]);

        $checkoutFormTraveler = CheckoutFormTraveler::updateOrCreate(
            ['agency_id' => userAgency('id'), 'type' => $validatedData['traveller_category']],
            ['form_fields' => $validatedData['form_fields']]
        );

        return response()->json($checkoutFormTraveler);
    }

    public function destroy($id)
    {
        $checkoutFormTraveler = CheckoutFormTraveler::findOrFail($id);
        $checkoutFormTraveler->delete();

        return response()->json(['message' => 'Traveler form deleted successfully.']);
    }

    private function getTravelerData($travelerType)
    {
        return CheckoutFormTraveler::select('type', 'form_fields')
            ->userAgency()
            ->$travelerType()
            ->first();
    }
}
