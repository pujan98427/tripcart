<?php

namespace App\Http\Requests\EmailSetting;

use Illuminate\Foundation\Http\FormRequest;

class BrevoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'api_key' => ['required', 'string', 'min:1'],
            'list_id' => ['nullable'],
        ];
    }
}
