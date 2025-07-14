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
            'name'          => $this->label,
            'slug'          => $this->slug,
            'age_group'     => $this->age_group,
            'description'   => $this->description,
            'isDefault'     => $this->is_default,
            'status'        => $this->status,
            'accommodation' => $this->accommodation,
            'canDelete'     => !$this->is_system_populated
        ];
    }
}
