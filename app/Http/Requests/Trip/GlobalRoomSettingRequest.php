<?php

namespace App\Http\Requests\Trip;

use App\Models\GlobalRoomSetting;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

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
            '*.room_type'        => ['required', 'string', function($attribute, $value, $fail) {
//            check unique room type for new room types
                $key = explode('.', $attribute)[0];
                if (!isset(request()->all()[$key]['id'])) {
                    $isExist = GlobalRoomSetting::query()
                        ->where('room_type', $value)
                        ->where('agency_id', userAgency()->id)
                        ->exists();

                    if ($isExist) {
                        $fail('The '.$value.' has already been taken.');
                    }
                }
            }],
            '*.no_of_guests'     => 'required|integer|min:1',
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
