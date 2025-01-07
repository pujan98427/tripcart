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
        return [
            'id' => $this->id,
            'title' => $this->title,
            'code' => $this->code,
            'value' => $this->value,
            'value_type' => $this->value_type,
            'start_date' => Carbon::parse($this->start_date)->format('M j, Y'),
            'end_date' => Carbon::parse($this->end_date)->format('M j, Y'),
            'usage_count' => $this->usage_count,
            'usage_limit' => $this->usage_limit,
            'usage_limit_per_user' => $this->usage_limit_per_user,
            'status' => $this->status,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'deleted_at' => $this->deleted_at,
            'currency' => userAgency('currency'),
        ];
    }
}
