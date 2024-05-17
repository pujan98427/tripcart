<?php

namespace App\Http\Resources\Trip;

use App\Models\TripPriceCategory;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class PriceResurce extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
    // To get only active price categories data
        Log::info($this->provisionPriceCategory());
        if($this->provisionPriceCategory()->status){
            return [
                'name' => $this->provisionPriceCategory()->label,
                'for' => $this->provisionPriceCategory()->slug,
                'sellingPrice' => $this->selling_price ?? null,
                'sellingType' => $this->selling_type,
                'crossedPrice' => $this->crossed_price,
                'minPax' => $this->min_pax,
                'maxPax' => $this->max_pax,
                'groupDiscountEnabled' => $this->has_group_discount === 1,
                'discounts' => GroupDiscountResource::collection($this->groupDiscounts)
            ];
        }else{
            return [];
        }
    }

    private function provisionPriceCategory(): object
    {
        return (TripPriceCategory::select(['label', 'slug', 'status'])->where('id', $this->trip_price_category_id)->where('user_id', auth()->id())->first());
    }
}
