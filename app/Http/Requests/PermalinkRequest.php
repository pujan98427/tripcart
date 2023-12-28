<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PermalinkRequest extends FormRequest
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
        ];
    }

    public function messages(): array
    {
        return [
          'trip.required' => 'Permalink of trip is required',
          'destination.required' => 'Permalink of destination is required',
          'activity.required' => 'Permalink of activity is required',
          'trip.max' => 'Permalink of trip should not be more than 100',
          'destination.max' => 'Permalink of destination should not be more than 100',
          'activity.max' => 'Permalink of activity should not be more than 100',
        ];
    }
}
