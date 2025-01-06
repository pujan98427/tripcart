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
        return false;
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
            'code' => 'required|unique:coupons',
            'value' => 'required',
            'value_type' => 'required',
            'start_date' => 'required',
            'end_date' => 'required',
        ];
    }

    public function messages(): array
    {
        return [
            'id.exists' => 'Coupon not found.',
            'id.integer' => 'Invalid coupon id.',
            'title.required' => 'Title is required.',
            'code.required' => 'Code is required.',
            'code.unique' => 'Code already exists.',
            'value.required' => 'Value is required.',
            'value_type.required' => 'Value type is required.',
            'start_date.required' => 'Start date is required.',
            'end_date.required' => 'End date is required.',
        ];
    }
}
