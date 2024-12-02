<?php

namespace App\Http\Requests\Frontend;

use App\Models\GlobalRoomSetting;
use App\Models\Trip;
use App\Models\TripRoomSetting;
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
            'consent'                           => ['sometimes', 'required', function ($attribute, $value, $fail) {
                if ($value != 1) {
                    $fail('You must agree to the terms and conditions.');
                }
            }],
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
        /**
         * Check if agency's subscription has accommodation feature enabled
         */
        $agency = agency();
        $agencyUsages = agencyUsages($agency->id);
        $accommodation = $agencyUsages['accommodation'];

        if ($accommodation) {
            $totalTravellers = array_sum(array_map(function ($category) {
                return $category['quantity'];
            }, request("category")));

            $tripRoomSettings = TripRoomSetting::query()
                ->withWhereHas('trip', function ($query) {
                    $query->where('slug', request()->query('trip'))
                        ->where('agency_id', agency()->id)
                        ->where('is_active', 1);
                })
                ->with('globalRoomSetting')
                ->where('status', 1)
                ->get();

            $type = $tripRoomSettings?->first()?->trip->type;
            if (is_null(request('trip_rooms')) && count($tripRoomSettings) > 0 && $type != "single day") {
                $validator->after(fn($validator) => $validator->errors()->add('accommodation', 'Please select accommodations for all the travellers.'));
                return;
            }

            if (count($tripRoomSettings) > 0  && $type != "single day") {
                $roomSelectedTraveller = 0;
                foreach (request("trip_rooms") as $tripRoom) {
                    $tripRoomSetting = $tripRoomSettings->where('globalRoomSetting.slug', $tripRoom['global'])->first();
                    // Check if the room setting exists and either the number of travellers fits exactly into the room capacity or the room is free
                    if ($tripRoomSetting && ((($tripRoom["travellers_count"] % $tripRoomSetting->no_of_guests) == 0) || $tripRoomSetting->price == 0)) {
                        $roomSelectedTraveller += $tripRoom['travellers_count'];
                    }
                }

                $validator->after(function ($validator) use ($totalTravellers, $roomSelectedTraveller) {
                    if ($totalTravellers != $roomSelectedTraveller) {
                        $validator->errors()->add('accommodation', 'Please select room for all the travellers.');
                    }
                });
            }
        }
    }
}
