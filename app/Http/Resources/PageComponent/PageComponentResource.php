<?php

declare(strict_types = 1);

namespace App\Http\Resources\PageComponent;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PageComponentResource extends JsonResource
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
            'page_type' => $this->page_type,
            'component_type' => $this->component_type,
            'order' => $this->order,
            'configs' => $this->configs,
        ];
    }
}
