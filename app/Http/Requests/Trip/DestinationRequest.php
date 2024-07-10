<?php

namespace App\Http\Requests\Trip;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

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
            'slug'        => ['sometimes', 'string', 'max:255', Rule::unique("trip_destinations")
                ->where("user_id", auth()->id())
                ->ignore($this->destination, 'slug')],
//            'slug'        => ['required', 'string', 'max:255', new UniqueSlug('trip_destinations', $this->destination ?? null, 'slug')],
            'parent_id'   => ['nullable'],
            'description' => ['nullable', 'string'],
            'is_active'   => ['boolean'],
            'image'       => ['nullable'],
        ];
    }
}
