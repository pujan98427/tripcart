<?php

namespace App\Http\Resources\Page;

use App\Http\Resources\PageLayout\PageLayoutResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PageResource extends JsonResource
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
            'name' => $this->name,
            'icon' => $this->code,
            'layouts' => PageLayoutResource::collection($this->layouts)
        ];
    }
}
