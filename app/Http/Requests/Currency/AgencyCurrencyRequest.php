<?php

namespace App\Http\Requests\Currency;

use Illuminate\Foundation\Http\FormRequest;

class AgencyCurrencyRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'currency_id' => 'required|exists:currencies,id',
            'display_format' => [
                'required',
                'string',
                'regex:/\{amount\}/',
                function ($attribute, $value, $fail) {
                    if (!preg_match('/\{amount\}/', $value)) {
                        $fail('The display format must contain the {amount}.');
                    }
                }
            ],
            'decimal_separator' => 'required',
            'thousand_separator' => 'required',
        ];
    }
}
