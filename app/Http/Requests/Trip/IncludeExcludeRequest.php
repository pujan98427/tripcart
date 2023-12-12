<?php

namespace App\Http\Requests\Trip;

use Illuminate\Foundation\Http\FormRequest;

class IncludeExcludeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'includes' => ['required', 'string', 'min:5'],
            'excludes' => ['required', 'string', 'min:5'],
            'trip_id' => ['required', 'exists:trips,id'],
        ];
    }

}
