<?php

namespace App\Http\Requests\EmailSetting;

use Illuminate\Foundation\Http\FormRequest;

class EmailIntegrationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'integration_type' => ['required', 'string', 'min:1'],
            'sender_name' => ['required', 'string', 'min:1', 'max:50'],
            'sender_email' => ['required', 'string', 'min:1', 'email'],
        ];
    }
}
