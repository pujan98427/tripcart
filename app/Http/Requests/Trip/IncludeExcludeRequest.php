<?php

namespace App\Http\Requests\Trip;

use App\Rules\EditorJsRule;
use Illuminate\Foundation\Http\FormRequest;

class IncludeExcludeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'includes_title' => ['required', 'string', 'min:5', 'max:255'],
            'includes_list' => ['required', new EditorJsRule()],
            'excludes_title' => ['required', 'string', 'min:5', 'max:255'],
            'excludes_list' => ['required', new EditorJsRule()],
        ];
    }
}
