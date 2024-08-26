<?php

namespace App\Http\Requests\Frontend;

use App\Models\CustomFormField;
use App\Models\Feature;
use App\Rules\ReCaptchaV2;
use App\Rules\ReCaptchaV3;
use Illuminate\Foundation\Http\FormRequest;

class CustomFormRequest extends FormRequest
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
        $feature = Feature::where('agency_id', agency("id"))->first();
        $rules   = [];

        if ($feature && $feature->is_reCaptcha_enabled){
            if ($feature->reCaptcha_version === 'v3') {
                $rules['g-recaptcha-response'] = ['required', new ReCaptchaV3(action: 'custom_form', minScore: 0.5, feature: $feature)];
            } else {
                $rules['g-recaptcha-response'] = ['required', new ReCaptchaV2(feature: $feature)];
            }
        }

        $customFormFields = CustomFormField::query()
            ->where('custom_form_id', request('custom_form_id'))
            ->get();

        foreach ($customFormFields as $customFormField) {
            if ($customFormField->is_required && $customFormField->is_active) {
                $rules[$customFormField->slug] = 'required';
            }
        }
        return $rules;
    }

    public function messages()
    {
        return [
            'g-recaptcha-response.required' => 'Please complete the reCAPTCHA challenge.',
        ];
    }
}
