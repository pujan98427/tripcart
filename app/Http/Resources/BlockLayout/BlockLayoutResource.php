<?php

namespace App\Http\Resources\BlockLayout;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BlockLayoutResource extends JsonResource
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
            'block_id' => $this->block_id,
            'name' => $this->name,
            'identifier' => $this->identifier,
        ];
    }
}
