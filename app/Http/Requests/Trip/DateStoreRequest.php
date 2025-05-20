<?php

namespace App\Http\Requests\Trip;

use App\Enums\GroupDiscountType;
use App\Enums\SellingType;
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
            'bufferDuration'                          => ['nullable', Rule::in('day', 'hour')],
            'bufferTime'                              => ['nullable', 'integer', 'min:0', 'max:23'],
            'dates.*.startingDate'                    => ['required', 'date_format:Y-m-d'],
            'dates.*.totalPax'                        => ['nullable', 'integer'],
            'dates.*.pricing'                         => ['required', 'array'],
            'dates.*.pricing.*.sellingPrice'          => ['required', 'numeric', 'min:0'],
            'dates.*.pricing.*.sellingType'           => ['required', 'string', Rule::in(SellingType::toArray())],
            'dates.*.pricing.*.for'                   => ['required', 'string'],
            'dates.*.pricing.*.crossedPrice'          => ['nullable', 'numeric', 'min:0'],
            'dates.*.pricing.*.isSellingPriceChanged' => ['required', 'boolean'],
            'dates.*.pricing.*.groupDiscountType'     => ['required_if:dates.*.pricing.*.isSellingPriceChanged,true', 'required_if:dates.*.pricing.*.isSellingPriceChanged,true', 'string', Rule::in(GroupDiscountType::toArray())],
            'dates.*.pricing.*.discounts.*.min'       => ['required_if:dates.*.pricing.*.groupDiscountType,'.GroupDiscountType::GROUP_RANGE_DISCOUNT->value, 'integer', 'min:1'],
            'dates.*.pricing.*.discounts.*.max'       => [
                'nullable', 
                'integer', 
                'min:1',
                function ($attribute, $value, $fail) {
                    if ($value !== null) {
                        $parts = explode('.', $attribute);
                        $dateIndex = $parts[1];
                        $pricingIndex = $parts[3];
                        $discountIndex = $parts[5];
                        $minValue = $this->input("dates.{$dateIndex}.pricing.{$pricingIndex}.discounts.{$discountIndex}.min");
                        
                        if ($value < $minValue) {
                            $fail('The maximum number of person must be greater than or equal to the minimum number of person.');
                        }
                    }
                }
            ],
            'dates.*.pricing.*.discounts.*.amount'    => ['nullable', 'numeric', 'min:0'],
//            'dates.*.pricing.*.groupSizeDiscounts.*.group_name' => ['required_if:dates.*.pricing.*.groupDiscountType,'.GroupDiscountType::GROUP_SIZE_DISCOUNT->value, 'string'],
//            'dates.*.pricing.*.groupSizeDiscounts.*.group_size' => ['required_if:dates.*.pricing.*.groupDiscountType,'.GroupDiscountType::GROUP_SIZE_DISCOUNT->value, 'integer', 'min:1'],
//            'dates.*.pricing.*.groupSizeDiscounts.*.amount' => ['required_if:dates.*.pricing.*.groupDiscountType,'.GroupDiscountType::GROUP_SIZE_DISCOUNT->value, 'numeric', 'min:0'],
            'dates.*.pricing.*.groupSizeDiscounts.*.group_name' => ['required_if:dates.*.pricing.*.groupDiscountType,'.GroupDiscountType::GROUP_SIZE_DISCOUNT->value, 'required_if:dates.*.pricing.*.isSellingPriceChanged,true', 'string'],
            'dates.*.pricing.*.groupSizeDiscounts.*.group_size' => ['required_if:dates.*.pricing.*.groupDiscountType,'.GroupDiscountType::GROUP_SIZE_DISCOUNT->value, 'required_if:dates.*.pricing.*.isSellingPriceChanged,true', 'integer', 'min:1'],
            'dates.*.pricing.*.groupSizeDiscounts.*.amount' => ['required_if:dates.*.pricing.*.groupDiscountType,'.GroupDiscountType::GROUP_SIZE_DISCOUNT->value, 'required_if:dates.*.pricing.*.isSellingPriceChanged,true', 'numeric', 'min:0'],
            'dates.*.enableRepeat'                    => ['required', 'boolean'],
            'dates.*.repeatIn'                        => ['nullable', 'string'],
            'dates.*.repeatSpecific'                  => ['nullable', 'array'],
            'dates.*.repeatUntil'                     => ['nullable', 'date_format:Y-m-d', 'after:dates.*.startingDate']
        ];
    }

    public function attributes(): array
    {
        return [
            'bufferDuration'                          => 'buffer duration',
            'bufferTime'                              => 'buffer time',
            'dates.*.startingDate'                    => 'starting date',
            'dates.*.totalPax'                        => 'no of pax',
            'dates.*.pricing'                         => 'pricing',
            'dates.*.pricing.*.sellingPrice'          => 'selling price',
            'dates.*.pricing.*.sellingType'           => 'selling type',
            'dates.*.pricing.*.for'                   => 'price category',
            'dates.*.pricing.*.crossedPrice'          => 'crossed price',
            'dates.*.pricing.*.isSellingPriceChanged' => 'discount changed',
            'dates.*.pricing.*.discounts.*.min'       => 'minimum number of person',
            'dates.*.pricing.*.discounts.*.max'       => 'maximum number of person',
            'dates.*.pricing.*.discounts.*.amount'    => 'amount',
            'dates.*.enableRepeat'                    => 'enable repeat',
            'dates.*.repeatIn'                        => 'repeat in',
            'dates.*.repeatSpecific'                  => 'week',
            'dates.*.repeatUntil'                     => 'repeat until'
        ];
    }

    public function messages()
    {
        return [
            'dates.*.pricing.*.groupSizeDiscounts.*.group_name.required_if' => 'Required.',
            'dates.*.pricing.*.groupSizeDiscounts.*.group_size.required_if' => 'Required.',
            'dates.*.pricing.*.groupSizeDiscounts.*.amount.required_if'     => 'Required.',
            'dates.*.pricing.*.groupSizeDiscounts.*.group_name.string'      => 'Should be a string.',
            'dates.*.pricing.*.groupSizeDiscounts.*.group_size.integer'     => 'Should be an integer.',
            'dates.*.pricing.*.groupSizeDiscounts.*.group_size.min'         => 'Should be at least 1.',
            'dates.*.pricing.*.groupSizeDiscounts.*.amount.numeric'         => 'Should be a number.',
        ];
    }
}
