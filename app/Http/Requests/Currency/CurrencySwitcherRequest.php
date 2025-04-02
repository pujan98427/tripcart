<?php

namespace App\Http\Requests\Currency;

use Illuminate\Foundation\Http\FormRequest;

class CurrencySwitcherRequest extends FormRequest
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
            'currency_exchange_provider_api_key' => 'required',
            'auto_update_rate' => 'required|boolean',
            'decimal' => 'required|integer',
            'decimal_round' => 'required|boolean',
            'display_currency_switcher' => 'required|boolean',
            'geolocation' => 'required|boolean',
            'sticky_switcher' => 'required|boolean',
            'exchange_provider_id' => 'required|integer',
        ];
    }
}
