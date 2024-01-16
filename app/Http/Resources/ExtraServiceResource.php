<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ExtraServiceResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'extra_service_items'=> $this->extra_service_items->map(function ($items) {
                return [
                    'title' => $items->title,
                    'description' => $items->description,
                    'price' => $items->price,
                ];
            }),
            'title' => $this->title,
            'slug' => $this->slug,
            'status'=>$this->status
        ];

    }
}
