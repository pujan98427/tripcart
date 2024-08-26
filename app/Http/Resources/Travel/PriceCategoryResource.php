<?php

namespace App\Http\Resources\Travel;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PriceCategoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'name' => $this->label,
            'slug' => $this->slug,
            'isDefault' => $this->is_default,
            'status' => $this->status,
            'canDelete' => !$this->is_system_populated
        ];
    }
}
