<?php

namespace App\Http\Requests\Trip;

use App\Enums\DepositType;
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
        $input = $this->all();
        return [
            'pricing.*.for' => ['required', 'string'],
            'pricing.*.sellingPrice' => ['required', 'numeric', 'min:0'],
            'pricing.*.sellingType' => ['required', 'string', Rule::in(SellingType::toArray())],
            'pricing.*.crossedPrice' => ['nullable', 'numeric', 'min:0'],
            'pricing.*.minPax' => ['required', 'integer', 'min:1', function ($attribute, $value, $fail) {
                $index = explode('.', $attribute)[1];
                $currentIndexMaxPax = $this->input("pricing." . $index . ".maxPax");
                if ($currentIndexMaxPax && $value > $currentIndexMaxPax) {
                    $fail('Min pax must be less than max pax');
                }
            }],
            'pricing.*.maxPax' => ['nullable'],
            'pricing.*.groupDiscountEnabled' => ['required', 'boolean'],
            'pricing.*.discounts.*.min' => ['required', 'integer', 'min:1'],
            'pricing.*.discounts.*.max' => ['nullable', 'integer', 'min:2'],
            'pricing.*.discounts.*.amount' => ['nullable', 'numeric', 'min:0'],
            'deposit_value' => [
                'nullable',
                'numeric',
                'min:0',
                function ($attribute, $value, $fail) use ($input) {
                    if ($input['deposit_type'] === 'percentage' && $value > 100) {
                        $fail('The deposit amount must not exceed 100%.');
                    }
                },
            ],
        ];
    }

    public function attributes(): array
    {
        return [
            'pricing.*.for' => 'price category',
            'pricing.*.sellingPrice' => 'selling price',
            'pricing.*.sellingType' => 'selling type',
            'pricing.*.crossedPrice' => 'crossed price',
            'pricing.*.minPax' => 'min pax',
            'pricing.*.maxPax' => 'max pax',
            'pricing.*.groupDiscountEnabled' => 'group discount',
            'pricing.*.discounts.*.min' => 'minimum number of person',
            'pricing.*.discounts.*.max' => 'maximum number of person',
            'pricing.*.discounts.*.amount' => 'amount',
            'deposit_value' => 'deposit amount',
        ];
    }
}
