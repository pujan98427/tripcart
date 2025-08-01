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
        $privacyPolicyPage = [];
        if (optional($this->consent)->privacyPolicyPage) {
            $privacyPolicyPage = [
                'title' => optional($this->consent)->privacyPolicyPage->title,
                'slug' => optional($this->consent)->privacyPolicyPage->slug,
            ];
        }
        return [
            'default_gateway' => [
                'name' => $this->name,
                'type' => $this->type,
            ],
            'gateway_methods' => optional($this->consent)->gateway_methods??[],
            'privacy_consent' => optional($this->consent)->privacy_consent,
            'terms_condition_page' => $termsConditionPage,
            'privacy_policy_page' => $privacyPolicyPage,
            'is_default' => optional($this->consent)->is_default ?? 0,
        ];
    }
}
