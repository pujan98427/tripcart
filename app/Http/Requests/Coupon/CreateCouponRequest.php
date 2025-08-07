<?php

namespace App\Http\Requests\Coupon;

use Illuminate\Foundation\Http\FormRequest;

class CreateCouponRequest extends FormRequest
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
            'id' => 'nullable|exists:coupons|integer',
            'title' => 'required',
            'code' => 'required',
            'value' => ['required', 'numeric', 'min:0', function ($attribute, $value, $fail) {
                if (request('value_type') === 'percentage' && ($value < 0 || $value > 100)) {
                    $fail('Percentage value must be between 0 and 100.');
                }
            }],
            'value_type' => 'required',
            'start_date' => 'nullable',
            'end_date' => 'nullable',
        ];
    }

    public function messages(): array
    {
        return [
            'id.exists' => 'Coupon not found.',
            'id.integer' => 'Invalid coupon id.',
            'title.required' => 'Title is required.',
            'code.required' => 'Code is required.',
            'value.required' => 'Amount is required.',
            'value_type.required' => 'Value type is required.',
            'start_date.required' => 'Start date is required.',
            'end_date.required' => 'End date is required.',
        ];
    }
}
