<?php

namespace App\Http\Requests\Trip;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ActivityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'name'        => ['required', 'string', 'max:255'],
            'slug'        => ['sometimes', 'string', 'max:255', Rule::unique("trip_activities")
                ->where("agency_id", userAgency('id'))
                ->ignore($this->activity, 'slug')],
//            'slug'        => ['required', 'string', 'max:255', new UniqueSlug('trip_activities', $this->activity ?? null, 'slug')],
            'description' => ['nullable'],
            'is_active'   => ['boolean'],
            'gallery_id'  => ['nullable'],
        ];
    }

    public function attributes(): array
    {
        return [
            'slug' => 'link',
        ];
    }
}
