<?php

namespace App\Http\Requests\Email;

use Illuminate\Foundation\Http\FormRequest;

class StoreSequenceRequest extends FormRequest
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
            "subject"=>['required','min:2','max:500'],
            "body"=>['required','min:2','max:3000'],
            "trigger_timing"=>['nullable','string'],
            "trigger_duration"=>['nullable','string'],
            "trigger_unit"=>['nullable','string'],
            "is_active"=>['nullable','boolean'],
        ];
    }
}