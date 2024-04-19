<?php

namespace App\Http\Requests\Frontend;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookingRequest extends FormRequest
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
            'amount' => ['required', 'numeric', 'min:0'],
            'discount' => ['numeric', 'numeric', 'min:0'],
            'category' => ['required', 'array', 'min:1'],
            'category.*.category' => ['required', 'numeric'],
            'category.*.price' => ['required', 'numeric', 'min:0'],
            'category.*.categoryDiscountAmount' => ['required', 'numeric', 'min:0'],
            'category.*.quantity' => ['required', 'integer', 'min:1'],
            'extra' => ['nullable', 'array', 'min:0'],
            'extra.*.extra' => ['required', 'string', 'min:2'],
            'extra.*.price' => ['required', 'numeric', 'min:0'],
            'extra.*.quantity' => ['required', 'integer', 'min:1'],
            'person' => ['required', 'array', 'min:1'],
            'person.*.honorific' => ['required'],
            'person.*.firstName' => ['required'],
            'person.*.lastName' => ['required'],
            'person.*.email' => ['nullable'],
            'person.*.phone' => ['nullable'],
            'person.*.dob_day' => ['required', 'date_format:d'],
            'person.*.dob_month' => ['required', 'date_format:m'],
            'person.*.dob_year' => ['required', 'date_format:Y'],
            'person.*.nationality' => ['required'],
        ];
    }
}
