<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ImageGalleryRequest extends FormRequest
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
            'images.*' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'images.*.required' => ' :attribute field is required',
            'images.*.image' => ' :attribute field must be an image',
            'images.*.mimes' => ' :attribute field must be a file of type: jpeg, png, jpg',
            'images.*.max' => ' :attribute field must be less than 2MB',
        ];
    }

    public function attributes(): array
    {
        return [
            'images.*' => 'Image',
        ];
    }
}
