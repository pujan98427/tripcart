<?php

namespace App\Http\Resources\Trip;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class IncludeExcludeSingleResource extends JsonResource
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
            'includes_title' => $this->includes_title,
            'includes_list' => json_decode($this->includes_list, false, 512, JSON_THROW_ON_ERROR),
            'excludes_title' => $this->excludes_title,
            'excludes_list' => json_decode($this->excludes_list, false, 512, JSON_THROW_ON_ERROR),
        ];
    }
}
