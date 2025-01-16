<?php

namespace App\Http\Resources\Coupon;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CouponResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $isExpired = Carbon::now()->gt(Carbon::parse($this->end_date));
        $agency = userAgency() ?? agency();
        return [
            'id' => $this->id,
            'title' => $this->title,
            'code' => $this->code,
            'value' => $this->value,
            'value_type' => $this->value_type,
            'required_trips' => json_decode($this->required_trips),
            'excluded_trips' => json_decode($this->excluded_trips),
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'start_date_human' => $this->start_date ? Carbon::parse($this->start_date)->format('M j, Y') : '',
            'end_date_human' => $this->end_date ? Carbon::parse($this->end_date)->format('M j, Y') : '',
            'is_expired' => $isExpired,
            'usage_count' => $this->usage_count,
            'usage_limit' => $this->usage_limit,
            'min_amount' => $this->min_amount,
            'one_time_use' => $this->one_time_use,
            'status' => $this->status,
            'currency' => $agency->currency,
            'agency_id' => $this->agency_id,
            'agency' => $this->whenLoaded('agency', $this->agency),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
