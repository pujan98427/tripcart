<?php

namespace App\Http\Resources\API\Integrations\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LeadResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'code' => encode($this->id),
            'name' => $this->name,
            'email' => $this->email,
            'slug' => $this->slug,
            'other_details' => json_decode($this->other_details, true),
        ];
    }
}
