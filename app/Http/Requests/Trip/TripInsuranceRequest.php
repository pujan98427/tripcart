<?php

namespace App\Http\Requests\Trip;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TripInsuranceRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Authorization handled by middleware
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'insuranceMandatory' => 'boolean',
            'insuranceType' => ['required', Rule::in(['predefined', 'affiliate_link'])],
            'selectedInsurances' => 'array',
            'selectedInsurances.*.id' => 'exists:travel_insurance_plans,id',
            'insuranceOrder' => 'array',
            'defaultInsurance' => 'nullable|string',
            'affiliateDescription' => 'nullable|string|max:1000',
            'affiliateLabel' => 'nullable|string|max:255',
            'affiliateLink' => 'nullable|url|max:500',
            'insurancePlans' => 'array',
            'insurancePlans.*.id' => 'required|integer|exists:travel_insurance_plans,id',
            'insurancePlans.*.title' => 'required|string|max:255',
            'insurancePlans.*.shortDescription' => 'nullable|string|max:1000',
            'insurancePlans.*.pricingType' => ['required', Rule::in(['fixed', 'percentage'])],
            'insurancePlans.*.price' => 'required|numeric|min:0|max:999999.99',
            'insurancePlans.*.coverageDetails' => 'nullable',
            'insurancePlans.*.label' => 'nullable|string|max:255',
        ];
    }

    /**
     * Get custom error messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'insuranceType.required' => 'Insurance type is required.',
            'insuranceType.in' => 'Insurance type must be either predefined or affiliate_link.',
            'selectedInsurances.*.exists' => 'Selected insurance plan does not exist.',
            'affiliateLink.url' => 'Affiliate link must be a valid URL.',
            'insurancePlans.*.id.exists' => 'Insurance plan does not exist.',
            'insurancePlans.*.price.min' => 'Insurance plan price must be at least 0.',
            'insurancePlans.*.price.max' => 'Insurance plan price cannot exceed 999,999.99.',
            'insurancePlans.*.pricingType.in' => 'Pricing type must be either fixed or percentage.',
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
            'insuranceMandatory' => 'mandatory insurance',
            'insuranceType' => 'insurance type',
            'selectedInsurances' => 'selected insurances',
            'affiliateDescription' => 'affiliate description',
            'affiliateLabel' => 'affiliate label',
            'affiliateLink' => 'affiliate link',
            'insurancePlans' => 'insurance plans',
            'insurancePlans.*.shortDescription' => 'plan description',
            'insurancePlans.*.pricingType' => 'pricing type',
            'insurancePlans.*.price' => 'plan price',
            'insurancePlans.*.coverageDetails' => 'coverage details',
            'insurancePlans.*.label' => 'plan label',
        ];
    }

    /**
     * Get the validated data from the request.
     *
     * @param  string|null  $key
     * @param  mixed  $default
     * @return mixed
     */
    public function validated($key = null, $default = null)
    {
        $validated = parent::validated($key, $default);

        // Ensure affiliate data is properly formatted
        if (isset($validated['affiliateDescription'])) {
            $validated['affiliateDescription'] = $validated['affiliateDescription'] ?? '';
        }
        if (isset($validated['affiliateLabel'])) {
            $validated['affiliateLabel'] = $validated['affiliateLabel'] ?? '';
        }
        if (isset($validated['affiliateLink'])) {
            $validated['affiliateLink'] = $validated['affiliateLink'] ?? '';
        }

        return $validated;
    }
}
