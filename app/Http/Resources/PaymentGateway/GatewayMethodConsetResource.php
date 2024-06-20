<?php

declare(strict_types=1);

namespace App\Http\Resources\PaymentGateway;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Crypt;

class GatewayMethodConsetResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $termsConditionPage = [];
        if (optional($this->consent)->termsConditionPage) {
            $termsConditionPage = [
                'title' => optional($this->consent)->termsConditionPage->title,
                'slug' => optional($this->consent)->termsConditionPage->slug,
            ];
        }
        return [
            'default_gateway' => [
                'name' => $this->name,
                'type' => $this->type,
            ],
            'gateway_methods' => optional($this->consent)->gateway_method_ids??[],
            'privacy_consent' => optional($this->consent)->privacy_consent,
            'terms_condition_page' => $termsConditionPage,
            'is_default' => optional($this->consent)->is_default,
        ];
    }
}
