<?php

namespace App\Http\Requests;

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
            'integration_data' => ['required'],
        ];
    }
}
