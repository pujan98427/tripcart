<?php

namespace App\Http\Resources\UserPageBlock;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserPageBlockResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $settings = $this->settings?json_decode($this->settings):null;
        $layout_settings = $settings?$settings[0]->layout_settings:null;
        $style_settings = $settings?$settings[1]->style_settings:null;
        return [
            'id' => $this->id,
            'page_id' => $this->page_id,
            'block_layout_id' => $this->block_layout_id,
            'block_layout_count' => $this->blockLayout->block->layouts->count(),
            'order' => $this->order,
            'block_id' => $this->blockLayout->block->id,
            'block_name' => $this->blockLayout->block->name,
            'block_type' => $this->blockLayout->block->type,
            'name' => $this->blockLayout->name,
            'identifier' => $this->blockLayout->identifier,
            'settings' => $this->settings,
            'layout_settings' => $layout_settings,
            "style_settings" => $style_settings,
        ];
    }
}
