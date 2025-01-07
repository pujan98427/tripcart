<?php

namespace App\Http\Resources\Trip;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GroupDiscountResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        if (($this->additional['groupDiscountType'] ?? "group_range_discount")  === 'group_range_discount') {
            return [
                'min' => $this->min_person,
                'max' => $this->max_person,
                'amount' => $this->price
            ];
        }else{
            return [
                'group_name' => $this->group_name,
                'group_size' => $this->min_person,
                'amount' => $this->price
            ];
        }
    }
}
