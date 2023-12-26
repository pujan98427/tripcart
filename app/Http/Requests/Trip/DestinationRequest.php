<?php

namespace App\Http\Requests\Trip;

use Illuminate\Foundation\Http\FormRequest;

class DestinationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string','min:1'],
            'parent_id' => ['nullable', 'exists:trip_destinations,name'],
            'description' => ['nullable', 'string', 'min:5'], // TODO: to be updated to required after the work of description
            'is_active' => ['boolean'],
        ];
    }
}
