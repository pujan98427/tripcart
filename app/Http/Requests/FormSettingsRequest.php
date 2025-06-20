<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FormSettingsRequest extends FormRequest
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
            'inquiryForm' => ['nullable', 'array'],
            'button_label' => ['nullable', 'string', 'max:255'],
            'button_label_mobile' => ['nullable', 'string', 'max:255'],
            'soldOutForm' => ['nullable', 'array'],
            'sold_out_button_label' => ['nullable', 'string', 'max:255'],
            'bookingButtonLabel' => ['nullable', 'string', 'max:255'],
            'selectedInquiryButton' => ['nullable', 'string', 'in:inquiry-form,link'],
            'inquiryButtonLinkNewTab' => ['boolean'],
            'buttonLink' => ['required_if:selectedInquiryButton,link', 'nullable', 'string', 'url'],
        ];
    }

    public function messages(): array
    {
        return [
           'buttonLink.required_if' => 'The button link is required ',
            'buttonLink.url' => 'The button link must be a valid URL.',
        ];
    }
}   


