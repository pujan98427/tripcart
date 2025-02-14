<?php

namespace App\Http\Resources\Email;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EmailSequenceResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return[
            'id' => $this->id,
            'user' => $this->user,
            'type' => $this->type,
            'name' => $this->name,
            'slug' => $this->slug,
            'subject' => $this->subject,
            'body' => $this->body,
            'is_scheduled' => $this->is_scheduled,
            'trigger' => $this->trigger,
            'trigger_timing' => $this->trigger_timing,
            'trigger_duration' => $this->trigger_duration,
            'trigger_unit' => $this->trigger_unit,
            'is_active' => $this->is_active,
            'is_default'=> $this->is_default,
            'created_at'=> $this->created_at,
        ];
    }
}
