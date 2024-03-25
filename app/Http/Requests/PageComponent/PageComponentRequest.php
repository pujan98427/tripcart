<?php

namespace App\Http\Requests\PageComponent;

use App\Enums\PageComponentType;
use App\Enums\PageType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PageComponentRequest extends FormRequest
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
            'page_type' => ['required', Rule::enum(PageType::class)],
            'component_type' => ['required', Rule::enum(PageComponentType::class)],
            'order' => ['required', 'integer'],
            'configs' => ['nullable', 'string']
        ];
    }
}
