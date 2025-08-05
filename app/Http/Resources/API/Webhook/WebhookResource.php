<?php

namespace App\Http\Resources\API\Webhook;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WebhookResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'code' => encode($this->id),
            'url' => $this->url,
            'access_type' => $this->access_type,
            'is_active' => $this->is_active,
            'error_count' => $this->error_count,
            'events_count' => $this->events_count,
            'logs_count' => $this->logs_count
        ];
    }
}
