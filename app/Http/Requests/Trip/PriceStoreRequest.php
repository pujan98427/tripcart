<?php

namespace App\Http\Requests\Trip;

use App\Enums\DepositType;
use App\Enums\GroupDiscountType;
use App\Enums\SellingType;
use App\Models\TripPriceCategory;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PriceStoreRequest extends FormRequest
{
    /**
     * Flag to track if default category is included.
     */
    protected bool $hasDefaultCategory = false;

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
            'pricing.*.for'                  => ['required', 'string'],
            'pricing.*.sellingPrice'         => ['required', 'numeric', 'min:0'],
            'pricing.*.sellingType'          => ['required', 'string', Rule::in(SellingType::toArray())],
            'pricing.*.crossedPrice'         => ['nullable', 'numeric', 'min:0', function ($attribute, $value, $fail) {
                if ($value !== null) {
                    $index = explode('.', $attribute)[1];
                    $sellingPrice = $this->input("pricing.{$index}.sellingPrice");
                    if ($value <= $sellingPrice) {
                        $fail('The crossed price must be greater than the selling price.');
                    }
                }
            }],
            'pricing.*.minPax'               => [
                'nullable', 'integer', 'min:0', function ($attribute, $value, $fail) {
                    $index              = explode('.', $attribute)[1];
                    $currentIndexMaxPax = $this->input("pricing.".$index.".maxPax");
                    if ($currentIndexMaxPax && $value > $currentIndexMaxPax) {
                        $fail('Min pax must be less than max pax');
                    }
                }
            ],
            'pricing.*.maxPax'               => ['nullable'],
            'pricing.*.groupDiscountEnabled' => ['required', 'boolean'],
            'pricing.*.groupDiscountType'    => ['required_if:pricing.*.groupDiscountEnabled,true', 'string', Rule::in(GroupDiscountType::toArray())],
            'pricing.*.discounts.*.min'      => [
                function ($attribute, $value, $fail) {
                    $index = explode('.', $attribute)[1];
                    $groupDiscountEnabled = $this->input("pricing.{$index}.groupDiscountEnabled");
                    $groupDiscountType = $this->input("pricing.{$index}.groupDiscountType");

                    if ($groupDiscountEnabled && $groupDiscountType === GroupDiscountType::GROUP_RANGE_DISCOUNT->value && $value === null) {
                        $fail("The minimum number of person field is required when group discount is enabled and type is range discount.");
                    }
                },
                'integer',
                'min:1'
            ],
            'pricing.*.discounts.*.max'      => [
                'nullable',
                'integer',
                'min:1',
                function ($attribute, $value, $fail) {
                    if ($value !== null) {
                        $parts = explode('.', $attribute);
                        $index = $parts[1];
                        $discountIndex = $parts[3];
                        $minValue = $this->input("pricing.{$index}.discounts.{$discountIndex}.min");
                        
                        if ($value < $minValue) {
                            $fail('The maximum number of person must be greater than or equal to the minimum number of person.');
                        }
                    }
                }
            ],
            'pricing.*.discounts.*.amount'   => [
                function ($attribute, $value, $fail) {
                    $index = explode('.', $attribute)[1];
                    $groupDiscountEnabled = $this->input("pricing.{$index}.groupDiscountEnabled");
                    $groupDiscountType = $this->input("pricing.{$index}.groupDiscountType");

                    if ($groupDiscountEnabled && $groupDiscountType === GroupDiscountType::GROUP_RANGE_DISCOUNT->value && $value === null) {
                        $fail("The amount field is required when group discount is enabled and type is range discount.");
                    }
                }
            ],
            'pricing.*.groupSizeDiscounts.*.group_name' => [
                function ($attribute, $value, $fail) {
                    $index = explode('.', $attribute)[1];
                    $groupDiscountEnabled = $this->input("pricing.{$index}.groupDiscountEnabled");
                    $groupDiscountType = $this->input("pricing.{$index}.groupDiscountType");

                    if ($groupDiscountEnabled && $groupDiscountType === GroupDiscountType::GROUP_SIZE_DISCOUNT->value && $value === null) {
                        $fail("The group name field is required when group discount is enabled and type is group size discount.");
                    }
                }
            ],
            'pricing.*.groupSizeDiscounts.*.group_size' => [
                function ($attribute, $value, $fail) {
                    $index = explode('.', $attribute)[1];
                    $groupDiscountEnabled = $this->input("pricing.{$index}.groupDiscountEnabled");
                    $groupDiscountType = $this->input("pricing.{$index}.groupDiscountType");

                    if ($groupDiscountEnabled && $groupDiscountType === GroupDiscountType::GROUP_SIZE_DISCOUNT->value && $value === null) {
                        $fail("The group size field is required when group discount is enabled and type is group size discount.");
                    }
                }
            ],
            'pricing.*.groupSizeDiscounts.*.amount' => [
                function ($attribute, $value, $fail) {
                    $index = explode('.', $attribute)[1];
                    $groupDiscountEnabled = $this->input("pricing.{$index}.groupDiscountEnabled");
                    $groupDiscountType = $this->input("pricing.{$index}.groupDiscountType");

                    if ($groupDiscountEnabled && $groupDiscountType === GroupDiscountType::GROUP_SIZE_DISCOUNT->value && $value === null) {
                        $fail("The amount field is required when group discount is enabled and type is group size discount.");
                    }
                }
            ],
            'deposit_value'                  => [
                'nullable',
                'numeric',
                'min:0',
                function ($attribute, $value, $fail) use ($input) {
                    if ($input['deposit_type'] === 'percentage' && $value > 100) {
                        $fail('The deposit amount must not exceed 100%.');
                    }
                },
            ],
            'is_deposit_amount_enabled' => ['nullable', 'boolean'],
            'primary_price_category_slug' => [
                'required',
                Rule::exists('trip_price_categories', 'slug')->where(function ($query) {
                    $query->where('agency_id', userAgency('id'));
                }),
            ],
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator($validator)
    {
        $defaultPriceCategory = TripPriceCategory::query()
            ->where('agency_id', userAgency('id'))
            ->where('slug', request('primary_price_category_slug'))
            ->first();

    //  if no default price category
        if(!$defaultPriceCategory) {
            return;
        }

        foreach (request('pricing') as $pricing) {
            if ($pricing['for'] === $defaultPriceCategory->slug) {
                $this->hasDefaultCategory = true;
                break;
            }
        }

        $validator->after(function ($validator) use ($defaultPriceCategory) {
//            if any pricing is set but price for default category is not set
            if (!$this->hasDefaultCategory && count(request('pricing'))) {
                $name = $defaultPriceCategory->label ?? 'default';
                $validator->errors()->add(
                    'pricing',
                    "The valid price for ".$name." category is required."
                );
            }
        });
    }

    public function attributes(): array
    {
        return [
            'pricing.*.for'                             => 'price category',
            'pricing.*.sellingPrice'                    => 'selling price',
            'pricing.*.sellingType'                     => 'selling type',
            'pricing.*.crossedPrice'                    => 'crossed price',
            'pricing.*.minPax'                          => 'min pax',
            'pricing.*.maxPax'                          => 'max pax',
            'pricing.*.groupDiscountEnabled'            => 'group discount',
            'pricing.*.discounts.*.min'                 => 'minimum number of person',
            'pricing.*.discounts.*.max'                 => 'maximum number of person',
            'pricing.*.discounts.*.amount'              => 'amount',
            'pricing.*.groupSizeDiscounts.*.group_name' => 'group name',
            'pricing.*.groupSizeDiscounts.*.group_size' => 'group size',
            'pricing.*.groupSizeDiscounts.*.amount'     => 'amount',
            'deposit_value'                             => 'deposit amount',
            'primary_price_category_slug'                => 'primary pricing category',
        ];
    }

    public function messages(): array
    {
        return [
            'pricing.*.minPax.min'                                  => 'The min pax must be at least 1.',
            'pricing.*.discounts.*.min.min'                         => 'The minimum number of person must be at least 1.',
            'pricing.*.discounts.*.max.min'                         => 'The maximum number of person must be at least 1.',
            'pricing.*.discounts.*.amount.min'                      => 'The amount must be at least 0.',
            'pricing.*.groupSizeDiscounts.*.group_size.min'         => 'The group size must be at least 1.',
            'pricing.*.groupSizeDiscounts.*.amount.min'             => 'The amount must be at least 0.',
            'pricing.*.groupSizeDiscounts.*.amount.required_if'     => 'The amount field is required.',
            'pricing.*.groupSizeDiscounts.*.group_name.required_if' => 'The group name field is required.',
            'pricing.*.groupSizeDiscounts.*.group_name.string'      => 'The group name must be a string.',
            'pricing.*.groupSizeDiscounts.*.group_size.required_if' => 'The group size field is required.',

        ];
    }
}
