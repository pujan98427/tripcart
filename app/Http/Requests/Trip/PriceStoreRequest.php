<?php

namespace App\Http\Requests\Trip;

use App\Enums\SellingType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PriceStoreRequest extends FormRequest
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
            'label' => ['required', 'string'],
            'sellingPrice' => ['required', 'numeric', 'min:0'],
            'sellingType' => ['required', 'string', Rule::in(SellingType::PER_PERSON->value, SellingType::PER_GROUP->value)],
            'crossedPrice' => ['nullable', 'decimal', 'min:0'],
            'minPax' => ['required', 'integer', 'min:1'],
            'maxPax' => ['nullable'],
            'groupDiscountEnabled' => ['required', 'boolean'],
            'discounts.*.min' => ['required', 'integer', 'min:1'],
            'discounts.*.max' => ['nullable', 'integer', 'min:2'],
            'discounts.*.amount' => ['nullable', 'numeric', 'min:0'],
        ];
    }

    public function attributes(): array
    {
        return [
            'sellingPrice' => 'selling price',
            'sellingType' => 'selling type',
            'crossedPrice' => 'crossed price',
            'minPax' => 'min pax',
            'maxPax' => 'max pax',
            'groupDiscountEnabled' => 'group discount',
            'discounts.*.min' => 'minimum number of person',
            'discounts.*.max' => 'maximum number of person',
            'discounts.*.amount' => 'amount'
        ];
    }
}
