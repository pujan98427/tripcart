<?php

namespace App\Http\Requests\UserPaymentGatewayCredential;

use App\Repositories\UserPaymentGatewayCredentialRepository;
use Illuminate\Foundation\Http\FormRequest;

class UserPaymentGatewayCredentialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(UserPaymentGatewayCredentialRepository $userPaymentGatewayCredentialRepository): array
    {
        $rules = ['paymentLabel'=>'nullable|string|max:255'];
        foreach ($this->all() as $key => $value) {
            $rules[$key] = ['required'];
        }

        return $rules;
    }
}
