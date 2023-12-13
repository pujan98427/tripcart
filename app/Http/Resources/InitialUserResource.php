<?php

namespace App\Http\Resources;

use App\Models\Agency;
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
            'email_verified' => $this->email_verified_at ? true : false,
            'avatar' => $this->avatarable($this->avatar),
            'agency_configured' => $this->agency()
        ];
    }

    private function agency(): bool
    {
        return Agency::where('user_id', $this->id)->count();
    }
}
