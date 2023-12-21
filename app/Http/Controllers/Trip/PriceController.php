<?php

namespace App\Http\Controllers\Trip;

use App\Http\Controllers\Controller;
use App\Models\Trip;
use App\Models\TripPrice;
use App\Models\TripPriceGroup;
use App\Response\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PriceController extends Controller
{
    public function store(string $slug, Request $request): JsonResponse
    {
        $trip = Trip::where('slug', $slug)->first();

        if (!$trip) {
            return ApiResponse::error('Trip not found');
        }

        $price = TripPrice::create([
            'trip_id' => $trip->id,
            'selling_price' => $request->selling_price,
            'selling_type' => $request->selling_type,
            'crossed_price' => $request->crossed_price,
            'min_pax' => $request->min_pax,
            'max_pax' => $request->max_pax,
            'has_group_discount' => $request->group_discount_enabled
        ]);

        foreach ($request->discounts as $discount) {
            TripPriceGroup::create([
                'trip_price_id' => $price->id,
                'min_person' => $discount->min_person,
                'max_person' => $discount->max_person,
                'price' => $discount->amount
            ]);
        }

        return ApiResponse::created('Trip price and discount created');
    }
}
