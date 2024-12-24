<?php

namespace App\Http\Requests\Trip;

use Illuminate\Foundation\Http\FormRequest;

class DifficultyRequest extends FormRequest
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
            'difficulty_levels.*.title'       => ['required', 'string', 'max:255', 'min:2'],
            'difficulty_levels.*.icon'        => ['required'],
            'difficulty_levels.*.slug'        => ['nullable', 'string', 'min:2', 'max:255'],
            'difficulty_levels.*.description' => ['nullable', 'string', 'min:2', 'max:5000'],
        ];
    }

    public function attributes()
    {
        return [
            'difficulty_levels.*.title'       => 'title',
            'difficulty_levels.*.icon'        => 'icon',
            'difficulty_levels.*.slug'        => 'link',
            'difficulty_levels.*.description' => 'description',
        ];
    }
}
