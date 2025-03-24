<?php

namespace App\Http\Resources\Webhook;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WebhookRegisteredUserResource extends JsonResource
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
            'name' => $this->first_name . ' ' . $this->last_name,
            'email' => $this->email,
            'email_verified_at' => $this->email_verified_at,
            'phone' => $this->phone,
            'user_type' => $this->user_type,
            'bio' => $this->bio,

            // Agency
            'agency_name' => $this->agency->title ?? null,
            'domain' => $this->agency->domain ?? null,
            'custom_domain' => $this->agency->custom_domain ?? null,

            // Timezone
            'timezone' => $this->timezone->text ?? null,
            'timezone_value' => $this->timezone->value ?? null,

            // Country
            'country' => $this->country->name ?? null,

            // Created at
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
