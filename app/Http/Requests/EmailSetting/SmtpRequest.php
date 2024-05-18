<?php

namespace App\Http\Requests\EmailSetting;

use Illuminate\Foundation\Http\FormRequest;

class SmtpRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'host' => ['required', 'string', 'max:200'],
            'port' => ['required', 'integer', 'max: 7'],
            'username' => ['required', 'string', 'min:1', 'max:50'],
            'password' => ['required', 'string', 'min:1', 'max:50'],
        ]; 
    }
}
