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
     * @throws \JsonException
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id ?? null,
            'includes_title' => $this->includes_title ?? null,
            'includes_list' => $this->includes_list ? json_decode($this->includes_list, false, 512, JSON_THROW_ON_ERROR): null,
            'excludes_title' => $this->excludes_title ?? null,
            'excludes_list' => $this->excludes_list ? json_decode($this->excludes_list, false, 512, JSON_THROW_ON_ERROR): null,
        ];
    }
}
