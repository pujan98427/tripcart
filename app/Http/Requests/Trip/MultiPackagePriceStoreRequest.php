<?php

namespace App\Http\Requests\Trip;

use App\Enums\DepositType;
use App\Models\TripPriceCategory;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MultiPackagePriceStoreRequest extends FormRequest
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
        $defaultPriceCategory = TripPriceCategory::query()
            ->where('agency_id', userAgency('id'))
            ->where('slug', request('primary_price_category_slug'))
            ->first();
        $input                   = $this->all();

        return [
            'packages'                      => [
                'required',
                'array',
                function ($attribute, $value, $fail) use ($defaultPriceCategory) {
                    foreach ($value as $package) {
                        // Check if priceCategories exists and is Array
                        if (!isset($package['priceCategories']) || !is_array($package['priceCategories'])) {
                            continue;
                        }

                        // Check if default price category exists and has price set
                        $hasDefaultCategory = false;
                        foreach ($package['priceCategories'] as $category) {
                            if (isset($category['key']) && $category['key'] === $defaultPriceCategory->slug ?? '') {
                                $hasDefaultCategory = true;
                                // Check if selling price is set and valid for default category
                                if (!isset($category['selling_price']) || !is_numeric($category['selling_price']) || $category['selling_price'] < 0) {
                                    $name = $defaultPriceCategory->label ?? 'default';
                                    $fail("A valid selling price greater than 0 is required for the {$name} price category.");
                                }
                                break;
                            }
                        }

                        if (!$hasDefaultCategory) {
                            $fail("The valid selling price for ".$defaultPriceCategory->label." is required for each package.");
                        }
                    }
                }
            ],
            'packages.*.general'            => ['required', 'array'],
            'packages.*.general.name'       => ['required', 'string'],
            'packages.*.general.slug'       => ['nullable'],
            'packages.*.general.label'      => ['nullable', 'string'],
            'packages.*.general.is_default' => ['required', 'boolean'],

            'packages.*.priceCategories'                                => ['required', 'array'],
            'packages.*.priceCategories.*.key'                          => ['required', 'string'],
            'packages.*.priceCategories.*.selling_price'                => [
                'nullable',
                'numeric',
                'min:0',
                function ($attribute, $value, $fail) {
                    if ($value !== null && $value < 0) {
                        $fail("The selling price must be greater than 0.");
                    }
                }
            ],
            'packages.*.priceCategories.*.crossed_price'                => [
                'nullable',
                'numeric',
                'min:0',
                function ($attribute, $value, $fail) {
                    if ($value !== null) {
                        if ($value <= 0) {
                            $fail("The crossed price must be greater than 0.");
                        }

                        $parts = explode('.', $attribute);
                        $packageIndex = $parts[1];
                        $categoryIndex = $parts[3];
                        $sellingPrice = $this->input("packages.{$packageIndex}.priceCategories.{$categoryIndex}.selling_price");

                        if ($sellingPrice !== null && $sellingPrice >= $value) {
                            $fail("The crossed price must be greater than the selling price.");
                        }
                    }
                }
            ],
            'packages.*.priceCategories.*.min_pax'                      => ['nullable', 'integer', 'min:0'],
            'packages.*.priceCategories.*.max_pax'                      => ['nullable', 'integer', 'min:1'],
            'packages.*.priceCategories.*.is_selling_price_changed'     => ['nullable', 'boolean'],
            'packages.*.priceCategories.*.is_group_discount_enabled'    => ['nullable', 'boolean'],
            'packages.*.priceCategories.*.group_discounts'              => ['nullable', 'array',
                function ($attribute, $value, $fail) {
                    if (!is_array($value)) return;

                    foreach ($value as $index => $discount) {
                        $currentMax = $discount['max_person'] ?? null;
                        $nextMin = $value[$index + 1]['min_person'] ?? null;

                        if ($nextMin !== null && $currentMax == null) {
                            $fail("The max person count must be set.");
                        }
                    }
                }
            ],
            'packages.*.priceCategories.*.group_discounts.*.min_person' => [
                'required_with:packages.*.priceCategories.*.group_discounts', 'nullable', 'integer', 'min:1'
            ],
            'packages.*.priceCategories.*.group_discounts.*.max_person' => [
                'nullable',
                'integer',
                'min:1',
                function ($attribute, $value, $fail) {
                    if ($value !== null) {
                        $parts = explode('.', $attribute);
                        $packageIndex = $parts[1];
                        $categoryIndex = $parts[3];
                        $discountIndex = $parts[5];
                        $minValue = $this->input("packages.{$packageIndex}.priceCategories.{$categoryIndex}.group_discounts.{$discountIndex}.min_person");

                        if ($value < $minValue) {
                            $fail('The maximum number of person must be greater than or equal to the minimum number of person.');
                        }
                    }
                }
            ],
            'packages.*.priceCategories.*.group_discounts.*.price'      => [
                'required_with:packages.*.priceCategories.*.group_discounts', 'nullable', 'numeric', 'min:0'
            ],

            'packages.*.details'                      => ['required', 'array'],
            'packages.*.details.gallery'              => ['nullable', 'array'],
            'packages.*.details.highlights'           => ['nullable'],
//            'packages.*.details.description'          => ['required'],
            // 'packages.*.details.description'          => [
            //     'required',
            //     'array',
            //     function ($attribute, $value, $fail) {
            //         if (empty($value['blocks'])) {
            //             $fail('The description is required.');
            //         }
            //     },
            // ],
            'packages.*.details.confirm_while_delete' => ['nullable', 'boolean'],

            'is_published'  => ['required', 'boolean'],
//            'deposit_type'                          => ['nullable', 'string', Rule::in(DepositType::toArray())],
            'deposit_value' => [
                'nullable',
                'numeric',
                'min:0',
                function ($attribute, $value, $fail) use ($input) {
                    if ($input['deposit_type'] === 'percentage' && $value > 100) {
                        $fail('The deposit percentage must not exceed 100%.');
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
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'packages.*.general.name'                    => 'package name',
            'packages.*.general.slug'                    => 'package slug',
            'packages.*.general.label'                   => 'package label',
            'packages.*.general.is_default'              => 'default package status',
            'packages.*.priceCategories.*.selling_price' => 'selling price',
            'packages.*.priceCategories.*.crossed_price' => 'crossed price',
            'packages.*.priceCategories.*.min_pax'       => 'minimum pax',
            'packages.*.priceCategories.*.max_pax'       => 'maximum pax',
            'packages.*.details.description'             => 'description',
            'deposit_value'                              => 'deposit amount',
            'primary_price_category_slug'                => 'primary pricing category',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'packages.*.priceCategories.*.selling_price.min' => 'The selling price must be at least 0.',
            'packages.*.priceCategories.*.crossed_price.min' => 'The crossed price must be at least 0.',
            'packages.*.priceCategories.*.min_pax.min'       => 'The minimum pax must be at least 1.',
            'packages.*.priceCategories.*.max_pax.min'       => 'The maximum pax must be at least 1.',
            'deposit_value.min'                              => 'The deposit amount must be at least 0.',
            'packages.*.priceCategories.*.group_discounts.*.max_person.required_with' => 'The max person count must be set.',
            'packages.*.priceCategories.*.group_discounts.*.max_person.min' => 'The maximum number of person must be at least 1',
        ];
    }
}
