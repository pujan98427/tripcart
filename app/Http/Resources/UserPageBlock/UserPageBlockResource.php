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
        return [
            'id' => $this->id,
            'page_id' => $this->page_id,
            'block_layout_id' => $this->block_layout_id,
            'order' => $this->order,
            'block_name' => $this->blockLayout->block->name,
            'block_type' => $this->blockLayout->block->type,
            'name' => $this->blockLayout->name,
            'identifier' => $this->blockLayout->identifier,
            'settings' => $this->settings
        ];
    }
}
