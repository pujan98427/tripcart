<?php

namespace App\Http\Resources;

use App\Models\Agency;
use App\Services\EncipherService;
use App\Traits\AgencyHomePage;
use App\Traits\Avatarable;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InitialUserResource extends JsonResource
{
    use Avatarable, AgencyHomePage;

    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $agency = Agency::where('user_id', $this->id)->first();
        if (!$agency) {
            $agency = $this->userAgency;
        }

        return [
            'slug' => $this->slug,
            'username' => $this->username,
            'name' => $this->first_name . ' ' . $this->last_name,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'email' => $this->email,
            'email_verified' => (bool) $this->email_verified_at,
            'avatar' => $this->avatarable($this->avatar),
            'agency_configured' => $agency ? true : false,
            'signature' => EncipherService::encipher(config('travel-sass.signature'), $this->user_type),
            'domain' => $agency ? $agency->domain : '',
            'has_custom_domain' => $agency ? $agency->has_custom_domain : 0,
            'custom_domain' => $agency ? $agency->custom_domain : '',
            'currency' => $agency ? $agency->currency : '',
            'agency_domain' => $this->useAgencyHomePage($agency),
            'bio' => $this->bio,
            'facebook_link' => $this->facebook_link,
            'instagram_link' => $this->instagram_link,
            'twitter_link' => $this->twitter_link,
            'linkedin_link' => $this->linkedin_link,
            'youtube_link' => $this->youtube_link,
            'timezone_id' => $this->timezone_id,
            'timezone' => $this->timezone,
            'user_type' => $this->user_type,
            'is_subscribed' => $this->is_subscribed
        ];
    }

    private function get_agency_domain_and_currency($colName): string|null
    {
        if ($agency = Agency::where('user_id', $this->id)->first()) {
            return $agency->$colName;
        } else {
            return null;
        }
    }
}
