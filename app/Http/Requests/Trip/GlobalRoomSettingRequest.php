<?php

namespace App\Http\Requests\Trip;

use Illuminate\Foundation\Http\FormRequest;

class GlobalRoomSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            '*.id'               => 'nullable|integer',
            '*.room_type'        => 'required|string',
            '*.no_of_guests'     => 'required|integer',
            '*.description'      => 'required|string',
            '*.long_description' => 'nullable',
            '*.status'           => 'required|boolean',
        ];
    }

    public function attributes(): array
    {
        return [
            '*.room_type'        => 'room type',
            '*.no_of_guests'     => 'no of guests',
            '*.description'      => 'description',
            '*.long_description' => 'detail',
        ];
    }
}
