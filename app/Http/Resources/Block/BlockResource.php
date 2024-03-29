<?php

namespace App\Http\Resources\Block;

use App\Http\Resources\BlockLayout\BlockLayoutResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BlockResource extends JsonResource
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
            'type' => $this->type,
            'name' => $this->name,
            'layouts' => BlockLayoutResource::collection($this->layouts),
            'layout_settings'=>$this->layout_settings?json_decode($this->layout_settings):null,
            'style_settings'=>$this->style_settings?json_decode($this->style_settings):null,
        ];
    }
}
