<?php

namespace App\Http\Requests\Trip;

use App\Rules\UniqueSlug;
use Illuminate\Foundation\Http\FormRequest;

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
            'slug'        => ['required', 'string', 'max:255', new UniqueSlug('trip_activities', $this->activity ?? null, 'slug')],
            'description' => ['nullable'],
            'is_active'   => ['boolean'],
            'gallery_id'  => ['nullable'],
        ];
    }
}
