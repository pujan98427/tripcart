<?php

namespace App\Http\Controllers;

use App\Models\Trip;
use App\Models\CustomBookingLink;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CustomBookingLinkController extends Controller
{
    /**
     * Get custom booking link for a trip
     */
    public function show($tripslug): JsonResponse
    {
        $trip = Trip::query()
            ->where('agency_id', userAgency('id'))
            ->where('slug', $tripslug)
            ->first();

        $bookingLink = $trip->customBookingLink;

        return response()->json([
            'status' => 'success',
            'data' => $bookingLink ?? [
                'enabled' => false,
                'type' => 'external_link',
                'link' => '',
                'open_in_new_tab' => true,
                'html_code' => ''
            ]
        ]);
    }

    /**
     * Update or create custom booking link for a trip
     */
    public function store(Request $request, $slug): JsonResponse
    {
        $request->validate([
            'enabled' => 'required|boolean',
            'type' => 'required|in:external_link,custom_html',
            'link' => 'nullable|url|required_if:type,external_link',
            'open_in_new_tab' => 'boolean|required_if:type,external_link',
            'html_code' => 'nullable|string|required_if:type,custom_html',
        ]);
        $trip = Trip::filterByUserAgency()->where('slug', $slug)->first();
        if(!$trip){
            return response()->json([
                'status' => 'error',
                'message' => 'Trip not found'
            ], 404);
        }
        $bookingLink = $trip->customBookingLink()->updateOrCreate(
            ['trip_id' => $trip->id],
            [
                'enabled' => $request->enabled,
                'type' => $request->type,
                'link' => $request->link,
                'open_in_new_tab' => $request->open_in_new_tab??true,
                'html_code' => $request->html_code,
            ]
        );

        return response()->json([
            'status' => 'success',
            'message' => 'Custom booking link updated successfully',
            'data' => $bookingLink
        ]);
    }
}
