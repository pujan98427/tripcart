<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GlobalSettingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        
        return [
            'color_setting' => $this->color_setting ? json_decode($this->color_setting) : null,
            'typography_setting' => $this->typography_setting ? json_decode($this->typography_setting) : null,
            'button_setting' => $this->button_setting ? json_decode($this->button_setting) : null,
            'scroll_to_top_setting' => $this->scroll_to_top_setting ? json_decode($this->scroll_to_top_setting) : null,
        ];
    }
}
