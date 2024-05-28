<?php

namespace App\Http\Resources\User;

use App\Enums\UserType;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class UserResource extends JsonResource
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
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'slug' => $this->slug,
            'avatar' => $this->avatar ? Storage::url($this->avatar) : null,
            'email' => $this->email,
            'username' => $this->username,
            'phone' => $this->phone,
            'bio' => $this->bio,
            'is_active' => $this->is_active,
            'designation' => $this->designation,
            'user_type' => $this->user_type,
            'created_at' => $this->created_at->format('d M Y'),
        ];
    }
}
