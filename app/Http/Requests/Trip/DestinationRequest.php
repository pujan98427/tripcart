<?php

namespace App\Http\Requests\Trip;

use App\Rules\CheckBase64ImageMime;
use App\Rules\CheckBase64ImageSize;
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
            'parent_id' => ['nullable'],
            'description' => ['nullable', 'string'],
            'is_active' => ['boolean'],
            'image' => ['nullable', new CheckBase64ImageMime(), new CheckBase64ImageSize(2 * 1024 * 1024)],
        ];
    }
}
