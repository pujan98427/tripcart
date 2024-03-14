<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SeoRequest extends FormRequest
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
            'trip' => ['required', 'string', 'min:1', 'max:100'],
            'destination' => ['required', 'string', 'min:1', 'max:100'],
            'activity' => ['required', 'string', 'min:1', 'max:100'],
            'is_breadcrumb_enabled' => ['boolean'],
            'breadcrumb_separator' => ['required', 'string', 'min:1','max:25'],
            'homepage_label' => ['nullable', 'string', 'min:1', 'max:100'],
            'is_trip_schema_enabled' => ['boolean'],
            'is_post_schema_enabled' => ['boolean'],
            'is_faq_schema_enabled' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
          'trip.required' => 'Permalink of tour is required',
          'destination.required' => 'Permalink of destination is required',
          'activity.required' => 'Permalink of activity is required',
          'trip.max' => 'Permalink of tour should not be more than 100',
          'destination.max' => 'Permalink of destination should not be more than 100',
          'activity.max' => 'Permalink of activity should not be more than 100',
          'homepage_label.min' => 'Homepage Settings should is required',
          'homepage_label.max' => 'Homepage Settings should not be more than 100',
        ];
    }
}
