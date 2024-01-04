<?php

namespace App\Http\Resources;

use App\Models\Agency;
use App\Services\EncipherService;
use App\Traits\Avatarable;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InitialUserResource extends JsonResource
{
    use Avatarable;

    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'name' => $this->first_name . ' ' . $this->last_name,
            'email' => $this->email,
            'email_verified' => (bool) $this->email_verified_at,
            'avatar' => $this->avatarable($this->avatar),
            'agency_configured' => $this->agency(),
            'signature' => EncipherService::encipher(config('travel-sass.signature'), $this->user_type),
            'domain' => $this->agency_domain()
        ];
    }

    private function agency(): bool
    {
        return Agency::where('user_id', $this->id)->count();
    }

    private function agency_domain(): string|null
    {
        if ($agency = Agency::where('user_id', $this->id)->first()) {
            return $agency->domain;
        } else {
            return null;
        }
    }
}
