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
        $hblPaymentGatewaysKeys = ['officeId', 'pacoSigningPublicKey', 'pacoEncryptionPublicKey', 'apikey', 'merchantSigningPrivateKey', 'merchantDecryptionPrivateKey' , 'encryptionKeyId', 'payment_methods'];
        foreach ($this->all() as $key => $value) {
            if(in_array($key, $hblPaymentGatewaysKeys)){
                $rules[$key] = ['nullable'];
            }else{
                $rules[$key] = ['required'];
            }
        }

        return $rules;
    }
}
