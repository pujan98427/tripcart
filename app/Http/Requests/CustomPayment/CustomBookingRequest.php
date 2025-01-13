<?php

namespace App\Http\Requests\CustomPayment;

use Illuminate\Foundation\Http\FormRequest;

class CustomBookingRequest extends FormRequest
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
        $rules = [
            "title" => ["required", "max:255"],
            'price' => ["required", "numeric", "min:0"],
            "lead_traveler.first_name" => ["required_with:lead_traveler.last_name,lead_traveler.email"],
            "lead_traveler.last_name" => ["required"],
            "lead_traveler.email" => ["required", "email"],
        ];

        if (!str_contains($this->url(), 'invoice')) {
            $rules['trip'] = ["required"];
            $rules['max_travelers'] = ["required", "integer", "min:1"];
        }

        return $rules;
    }

    /**
     * Custom validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            "title.required" => "The title field is required.",
            "title.max" => "The title may not be greater than 255 characters.",
            "trip.required" => "The trip field is required.",
            "max_travelers.required" => "The maximum travelers field is required.",
            "max_travelers.integer" => "The maximum travelers must be an integer.",
            "max_travelers.min" => "The maximum travelers must be at least 1.",
            "price.required" => "The price field is required.",
            "price.numeric" => "The price must be a valid number.",
            "price.min" => "The price must be at least 0.",
            "lead_traveler.first_name.required_with" => "The first name is required when last name or email is provided.",
            "lead_traveler.email.email" => "The email must be a valid email address.",
        ];
    }
}
