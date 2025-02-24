<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CookieConsentRequest extends FormRequest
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
            'consent_message' => 'required|string|max:255',
            'button_label' => 'required|string|max:50',
            'blog_page_id' => 'required|string|exists:blog_pages,slug',
        ];
    }

    public function messages(): array
    {
        return [
            'blog_page_id.exists' => 'The page does not exist.',
            'blog_page_id.required' => 'The cookie consent page is required.',
            'consent_message.required' => 'The consent message is required.',
            'button_label.required' => 'The button label is required.',
        ];
    }
}

