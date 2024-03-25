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
            'name' => $this->blockLayout->name,
            'code' => $this->blockLayout->code,
            'settings' => $this->settings
        ];
    }
}
