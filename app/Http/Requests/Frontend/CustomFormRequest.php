<?php

namespace App\Http\Requests\Frontend;

use App\Models\CustomFormField;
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
        $customFormFields = CustomFormField::query()
            ->where('custom_form_id', request('custom_form_id'))
            ->get();

        $rules = [];
        foreach ($customFormFields as $customFormField) {
            if ($customFormField->is_required) {
                $rules[$customFormField->slug] = 'required';
            }
        }
        return $rules;
    }
}
