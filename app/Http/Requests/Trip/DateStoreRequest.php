<?php

namespace App\Http\Requests\Trip;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DateStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'bufferDuration' => ['nullable', Rule::in('day', 'hour')],
            'bufferTime' => ['nullable', 'integer', 'min:0', 'max:23'],
            'dates.*.startingDate' => ['required', 'date_format:Y-m-d', 'after:yesterday'],
            'dates.*.totalPax' => ['nullable', 'integer'],
            'dates.*.sellingPrice' => ['nullable', 'string'],
            'dates.*.sellingType' => ['nullable', 'string'],
            'dates.*.enableRepeat' => ['required', 'boolean'],
            'dates.*.repeatIn' => ['nullable', 'string'],
            'dates.*.repeatSpecific' => ['nullable', 'array'],
            'dates.*.repeatUntil' => ['nullable', 'date_format:Y-m-d', 'after:dates.*.startingDate']
        ];
    }

    public function attributes()
    {
        return [
            'bufferDuration' => 'buffer duration',
            'bufferTime' => 'buffer time',
            'dates.*.startingDate' => 'starting date',
            'dates.*.totalPax' => 'no of pax',
            'dates.*.sellingPrice' => 'selling price',
            'dates.*.sellingType' => 'selling type',
            'dates.*.enableRepeat' => 'enable repeat',
            'dates.*.repeatIn' => 'repeat in',
            'dates.*.repeatSpecific' => 'week',
            'dates.*.repeatUntil' => 'repeat until'
        ];
    }
}
