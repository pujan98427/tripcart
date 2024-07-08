<?php

namespace App\Http\Requests\Trip;

use App\Rules\UniqueSlug;
use Illuminate\Foundation\Http\FormRequest;

class DestinationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'name'        => ['required', 'string', 'max:255'],
            'slug'        => ['required', 'string', 'max:255', new UniqueSlug('trip_destinations', $this->destination ?? null, 'slug')],
            'parent_id'   => ['nullable'],
            'description' => ['nullable', 'string'],
            'is_active'   => ['boolean'],
            'image'       => ['nullable'],
        ];
    }
}
