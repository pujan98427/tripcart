<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class NoticeBarRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'button_label' => 'nullable|string|max:255',
            'button_link' => 'nullable|string|max:255',
            'open_in_new_tab' => 'boolean',
            'background_color' => 'required|string|max:7',
        ];
    }
}