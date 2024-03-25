<?php

namespace App\Http\Resources\PageLayout;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PageLayoutResource extends JsonResource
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
            'page_id' => $this->page_id,
            'name' => $this->name,
            'identifier' => $this->identifier,
        ];
    }
}
