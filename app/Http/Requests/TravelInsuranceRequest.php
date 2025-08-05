<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TravelInsuranceRequest extends FormRequest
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
     */
    public function rules(): array
    {
        return [
            'settings.slug' => 'nullable|string|max:255',
            'settings.sectionTitle' => 'required|string|max:255',
            'settings.description' => 'nullable|string',
            'settings.travelInsuranceQuestion' => 'nullable|string|max:255',
            'settings.yesLabel' => 'required|string|max:255',
            'settings.noLabel' => 'required|string|max:255',
            'settings.insurancePlansTitle' => 'required|string|max:255',
            'settings.viewDetailsButtonLabel' => 'required|string|max:255',
            'settings.displayPerDayPriceBreakdown' => 'boolean',
            'plans' => 'array',
            'plans.*.slug' => 'nullable|string|max:255',
            'plans.*.title' => 'required|string|max:255',
            'plans.*.shortDescription' => 'nullable|string',
            'plans.*.pricingType' => 'required|in:fixed,percentage',
            'plans.*.fixedPrice' => 'required_if:plans.*.pricingType,fixed|numeric|min:0',
            'plans.*.percentage' => 'required_if:plans.*.pricingType,percentage|numeric|min:0|max:100',
            'plans.*.coverageDetails' => 'nullable|string',
            'plans.*.label' => 'nullable|string|max:255',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'settings.sectionTitle.required' => 'Section title is required.',
            'settings.yesLabel.required' => 'Yes label is required.',
            'settings.noLabel.required' => 'No label is required.',
            'settings.insurancePlansTitle.required' => 'Insurance plans title is required.',
            'settings.viewDetailsButtonLabel.required' => 'View details button label is required.',
            'plans.*.title.required' => 'Plan title is required.',
            'plans.*.pricingType.required' => 'Pricing type is required.',
            'plans.*.pricingType.in' => 'Pricing type must be either fixed or percentage.',
            'plans.*.fixedPrice.required_if' => 'Fixed price is required when pricing type is fixed.',
            'plans.*.percentage.required_if' => 'Percentage is required when pricing type is percentage.',
            'plans.*.percentage.max' => 'Percentage cannot be more than 100.',
        ];
    }
}
