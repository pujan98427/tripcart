<?php

namespace App\Http\Requests\CustomPayment;

use Illuminate\Foundation\Http\FormRequest;

class PaymentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'person.*.first_name' => ['required', 'string', 'min:2'],
            'person.*.last_name' => ['required', 'string', 'min:2'],
            'person.*.email' => ['nullable', 'email'],
            'payment_type' => ['required'],
            'note' => ['nullable', 'string', 'min:1'],
        ];
    }
}
