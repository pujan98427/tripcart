<?php

namespace App\Http\Requests\Frontend;

use App\Models\GlobalRoomSetting;
use Illuminate\Foundation\Http\FormRequest;

use Illuminate\Contracts\Validation\Validator;

class StoreBookingRequest extends FormRequest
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
            'amount'                            => ['required', 'numeric', 'min:0'],
            'discount'                          => ['numeric', 'numeric', 'min:0'],
            'category'                          => ['required', 'array', 'min:1'],
            'category.*.category'               => ['required', 'numeric'],
            'category.*.price'                  => ['required', 'numeric', 'min:0'],
            'category.*.categoryDiscountAmount' => ['required', 'numeric', 'min:0'],
            'category.*.quantity'               => ['required', 'integer', 'min:1'],
            'extra'                             => ['nullable', 'array', 'min:0'],
            'extra.*.extra'                     => ['required', 'string', 'min:1'],
            'extra.*.price'                     => ['required', 'numeric', 'min:0'],
            'extra.*.quantity'                  => ['required', 'integer', 'min:1'],
            'person'                            => ['required', 'array', 'min:1'],
            'person.*.honorific'                => ['required'],
            'person.*.firstName'                => ['required'],
            'person.*.lastName'                 => ['required'],
            'person.*.email'                    => ['nullable'],
            'person.*.phone'                    => ['nullable'],
            'person.*.dob_day'                  => ['required', 'date_format:d'],
            'person.*.dob_month'                => ['required', 'date_format:m'],
            'person.*.dob_year'                 => ['required', 'date_format:Y'],
            'person.*.nationality'              => ['required'],
        ];
    }

    /**
     * Configure the validator instance.
     *
     * @param  \Illuminate\Contracts\Validation\Validator  $validator
     * @return void
     */
    public function withValidator(Validator $validator)
    {
        $totalTravellers = array_sum(array_map(function ($category) {
            return $category['quantity'];
        }, request("category")));

        $totalRoomCapacity = 0;
        $globalRoomSettings = GlobalRoomSetting::all();

        if (is_null(request('trip_rooms'))) {
//            $validator->after(fn($validator) => $validator->errors()->add('accommodation', 'Please select accommodations for all the travellers.'));
            return;
        }
        foreach (request("trip_rooms") as $tripRoom) {
            $globalRoomSetting = $globalRoomSettings->where('slug', $tripRoom['global'])->first();
            if ($globalRoomSetting) {
                $totalRoomCapacity += $tripRoom['quantity'] * $globalRoomSetting->no_of_guests;
            }
        }

        $validator->after(function ($validator) use ($totalTravellers, $totalRoomCapacity) {
            if ($totalTravellers != $totalRoomCapacity) {
                $validator->errors()->add('accommodation', 'The total number of travellers must be equal to the total accommodation capacity.');
            }
        });
    }
}
