<?php

namespace App\Http\Resources;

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
            'name'          => $this->name,
            'email'         => $this->email,
            'slug'          => $this->slug,
            'page'          => $this->pageable->name ?? $this->pageable->title,
            'date'          => $this->date->format('M d, Y'),
            'other_details' => json_decode($this->other_details),
            'custom_form'   => $this->customForm->title,
        ];
    }
}
