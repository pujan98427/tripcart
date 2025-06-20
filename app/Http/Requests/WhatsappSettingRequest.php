<?php

namespace App\Http\Requests;

use App\Rules\MobileNumber;
use Illuminate\Foundation\Http\FormRequest;

class WhatsappSettingRequest extends FormRequest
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
            'displayWhatsAppInfo' => 'boolean',
            'whatsAppInfo' => ['nullable', 'array'],
            'whatsAppInfo.name' => [
                'required_if:displayWhatsAppInfo,true',
                'nullable',
                'string',
                'max:255'
            ],
            'whatsAppInfo.number' => [
                'required_if:displayWhatsAppInfo,true',
                'nullable',
                'string',
                'max:20',
                new MobileNumber
            ],
            'whatsAppInfo.tagline' => ['nullable', 'string', 'max:255'],
            'whatsAppInfo.initial_message' => ['nullable', 'string', 'max:500'],
            'whatsAppInfo.sticky' => 'boolean',
            'whatsAppInfo.photoId' => 'nullable',
        ];
    }

    /**
     * Get custom error messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'whatsAppInfo.name.required_if' => 'The name field is required when WhatsApp info is displayed.',
            'whatsAppInfo.number.required_if' => 'The number field is required when WhatsApp info is displayed.',
        ];
    }
}
