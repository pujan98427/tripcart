<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MiscellaneousRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @param  FormRequest  $request
     * @return array
     */
    public function rules(FormRequest $request): array
    {
        return [
            'displayWhatsAppInfo'          => 'required|boolean',
            'whatsAppInfo'                 => 'nullable|array',
            'whatsAppInfo.name'            => 'required_if:displayWhatsAppInfo,true|nullable|string',
            'whatsAppInfo.number'          => 'required_if:displayWhatsAppInfo,true|nullable|regex:/^\+\d{1,3}-\d{7,15}$/',// +1-234567890
            'whatsAppInfo.tagline'         => 'nullable|string',
            'whatsAppInfo.photoId'         => 'nullable|integer',
            'whatsAppInfo.initial_message' => 'nullable|string',
            'whatsAppInfo.sticky'          => 'nullable|boolean',
            'buttonLink'                    => 'nullable|url',
        ];
    }

    public function messages()
    {
        return [
            'whatsAppInfo.name.required_if'       => 'The name field is required.',
            'whatsAppInfo.name.string'            => 'The name field must be a string.',
            'whatsAppInfo.number.required_if'     => 'The number field is required.',
            'whatsAppInfo.number.string'          => 'The number field must be a string.',
            'whatsAppInfo.number.regex'           => 'The number field is invalid.',
            'whatsAppInfo.tagline.string'         => 'The tagline field must be a string.',
            'whatsAppInfo.photoId.integer'        => 'The photoId field must be an integer.',
            'whatsAppInfo.initial_message.string' => 'The initial message field must be a string.',
            'whatsAppInfo.sticky.boolean'         => 'The sticky field must be a boolean.',
            'buttonLink.url'                      => 'The button link must be a valid URL.',
        ];
    }
}
