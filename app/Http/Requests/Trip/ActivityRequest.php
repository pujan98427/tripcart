<?php

namespace App\Http\Requests\Trip;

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
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['string', 'min:1'],
            'description' => ['nullable'],
            'is_active' => ['boolean'],
            'gallery_id' => ['nullable'],
        ];
    }
}
