<?php

namespace App\Http\Requests\PaymentGateway;

use Illuminate\Foundation\Http\FormRequest;

class GatewayConsentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'default_gateway' => ['required'],
            'gateway_methods' => ['nullable'],
            'privacy_consent' => ['nullable'],
            'terms_condition_page' => ['nullable'],
            'privacy_policy_page' => ['nullable'],
        ];
    }
}
