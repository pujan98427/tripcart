<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AgencyCurrencyResource extends JsonResource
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
            'agency_id' => $this->agency_id,
            'currency_id' => $this->currency_id,
            'currency' => $this->currency,
            'exchange_provider_id' => $this->exchange_provider_id,
            'currency_exchange_provider_api_key' => $this->currency_exchange_provider_api_key,
            'exchange_rate' => json_decode($this->exchange_rate),
            'exchange_rate_base_currency_id' => $this->exchange_rate_base_currency_id,
            'base_currency' => $this->base_currency,
            'display_format' => $this->display_format,
            'decimal_separator' => $this->decimal_separator,
            'thousand_separator' => $this->thousand_separator,
            'display_currency_switcher' => $this->display_currency_switcher,
            'sticky_switcher' => $this->sticky_switcher,
            'decimal' => $this->decimal,
            'decimal_round' => $this->decimal_round,
            'geolocation' => $this->geolocation,
            'auto_update_rate' => $this->auto_update_rate,
            'last_updated_at' => $this->updated_at?->format('F d, Y \a\t H:i'),
        ];
    }
}
