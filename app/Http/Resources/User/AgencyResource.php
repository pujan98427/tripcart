<?php

namespace App\Http\Resources\User;

use App\Traits\AgencyHomePage;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Hash;

class AgencyResource extends JsonResource
{
    use AgencyHomePage;
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // dd($this->phone_code_id);
        return [
            "id"                      => $this->id,
            "user_id"                 => $this->user_id,
            "user"                    => new PublicUserResource($this->user),
            "title"                   => $this->title,
            "description"             => $this->description,
            "travel_category_id"      => $this->travel_category_id,
            "domain"                  => $this->domain,
            "has_custom_domain"       => $this->has_custom_domain,
            "full_domain"             => $this->useAgencyHomePage($this->resource),
            "custom_domain"           => $this->custom_domain,
            "country_id"              => $this->country_id,
            "language_id"             => $this->language_id,
            "currency"                => $this->currency,
            "address1"                => $this->address1,
            "address2"                => $this->address2,
            "city"                    => $this->city,
            "state"                   => $this->state,
            "zipcode"                 => $this->zipcode,
            "phone_code_id"                 => $this->phone_code_id,
            "phone_code"              => [
                "id"   => $this->phoneCode->id ?? null,
                "code" => $this->phoneCode->phone_code ?? null,
                "flag" => $this->phoneCode->flag_emoji ?? null,
            ],
            "phone_number"            => $this->phone_number,
            "cloudflare_nameserver_1" => $this->cloudflare_nameserver_1,
            "cloudflare_nameserver_2" => $this->cloudflare_nameserver_2,
            "website_info"            => $this->website_info ? json_decode($this->website_info, true) : null,
            "site_password"           => $this->site_password,
            "has_site_password"       => $this->has_site_password,
            "session_id"              => Hash::make($this->site_password),
            "deposit_type"            => $this->deposit_type,
            "deposit_value"           => $this->deposit_value,
            "accept_deposit_payment"  => $this->accept_deposit_payment,
            "due_payment_reminder"    => $this->due_payment_reminder,
            "checkout_message"        => $this->checkout_message,
            "deposit_for_late_bookings" => $this->deposit_for_late_bookings,
            "discount_on_full_payment" => $this->discount_on_full_payment,
            "discount_on_full_payment_value" => $this->discount_on_full_payment_value,
            "discount_on_full_payment_description" => $this->discount_on_full_payment_description,
        ];
    }
}
