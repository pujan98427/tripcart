<?php

namespace App\Http\Controllers\Trip;

use App\Http\Controllers\Controller;
use App\Http\Requests\Trip\PriceStoreRequest;
use App\Models\Trip;
use App\Models\TripPrice;
use App\Models\TripPriceGroup;
use App\Response\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PriceController extends Controller
{
    public function store(string $slug, PriceStoreRequest $request): JsonResponse
    {
        $trip = Trip::where('slug', $slug)
            ->where('user_id', auth()->id())
            ->first();

        if (!$trip) {
            return ApiResponse::error('Trip not found');
        }

        $price = TripPrice::create([
            'trip_id' => $trip->id,
            'selling_price' => $request->sellingPrice,
            'selling_type' => $request->sellingType,
            'crossed_price' => $request->crossedPrice,
            'min_pax' => $request->minPax,
            'max_pax' => $request->maxPax,
            'has_group_discount' => $request->groupDiscountEnabled
        ]);

        foreach ($request->discounts as $discount) {
            TripPriceGroup::create([
                'trip_price_id' => $price->id,
                'min_person' => $discount['min'],
                'max_person' => $discount['max'],
                'price' => $discount['amount']
            ]);
        }

        return ApiResponse::created('Trip price and discount created');
    }
}
