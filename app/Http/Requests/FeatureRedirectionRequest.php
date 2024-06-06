<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FeatureRedirectionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'from' => ['required', 'min:1', Rule::unique("feature_redirections")
            ->where("user_id", auth()->id())
            ->ignore($this->destination, 'slug')],
            'to' => ['required', 'min:1'],
            'type' => ['required', 'min:1'],
        ];
    }
}
