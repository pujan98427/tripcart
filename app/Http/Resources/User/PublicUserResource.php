<?php

namespace App\Http\Resources\User;

use App\Enums\UserType;
use App\Http\Resources\TimezoneResource;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class PublicUserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $agency = userAgency();
        $userAgency = null;
        if ($agency) {
            $userAgency = $this->userAgencies()->where('agency_id', $agency->id)->first();
        }
        return [
            'id' => $this->id,
            'username' => $this->username,
            'name' => $this->first_name . ' ' . $this->last_name,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'avatar' => $this->avatar ? Storage::url($this->avatar) : null,
            'email' => $this->email,
            'phone' => $this->phone,
            'bio' => $this->bio,
            'designation' => $userAgency ? $userAgency->designation : null,
            'facebook_link' => $this->facebook_link,
            'instagram_link' => $this->instagram_link,
            'twitter_link' => $this->twitter_link,
            'linkedin_link' => $this->linkedin_link,
            'youtube_link' => $this->youtube_link,
            'created_at' => Carbon::parse($this->created_at)->format('d M Y'),
        ];
    }
}
