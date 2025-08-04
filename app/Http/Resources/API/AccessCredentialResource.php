<?php

namespace App\Http\Resources\API;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AccessCredentialResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->uuid,
            'name' => $this->name,
            'access_type' => $this->access_type,
            'api_key' => decode($this->api_key),
            'api_secret' => decode($this->api_secret),
            'is_active' => $this->is_active,
        ];
    }
}
