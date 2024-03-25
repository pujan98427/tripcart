<?php

namespace App\Http\Requests\UserPageBlock;

use Illuminate\Foundation\Http\FormRequest;

class UserPageBlockRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'user_block_layouts' => ['required', 'array'],
        ];
    }
}
