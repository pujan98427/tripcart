<?php

namespace App\Http\Requests\Frontend;

use App\Models\Builder\CheckoutFormTraveler;
use App\Models\TripPriceCategory;
use App\Models\TripRoomSetting;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use App\Rules\MobileNumber;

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
        $rules = [];
        if (request()->has('traveller-category') && request()->input('traveller-category') == sha1('dynamic-traveller')) {
            $rules = $this->dynamicTravellerValidation();
        } else {
            $rules = $this->defaultTravellerValidation();
        }
        return [
            'amount'                            => ['required', 'numeric', 'min:0'],
            'discount'                          => ['required', 'numeric', 'min:0'],
            'category'                          => ['required', 'array', 'min:1'],
            'category.*.category'               => ['required', 'numeric'],
            'category.*.price'                  => ['required', 'numeric', 'min:0'],
            'category.*.categoryDiscountAmount' => ['required', 'numeric', 'min:0'],
            'category.*.quantity'               => ['required', 'integer', 'min:1'],
            'extra'                             => ['nullable', 'array', 'min:0'],
            'extra.*.extra'                     => ['required', 'string', 'min:1'],
            'extra.*.price'                     => ['required', 'numeric', 'min:0'],
            'extra.*.quantity'                  => ['required', 'integer', 'min:1'],
            'consent'                           => ['sometimes', 'required', function ($attribute, $value, $fail) {
                if ($value != 1) {
                    $fail('You must agree to the terms and conditions.');
                }
            }],
            'customerNote'                => ['nullable', 'string', 'min:1'],
        ] + $rules;
    }

    public function defaultTravellerValidation(): array
    {
        return [
            'person'                            => ['required', 'array', 'min:1'],
            'person.*.honorific'                => ['required', 'string', 'min:2'],
            'person.*.firstName'                => ['required', 'string', 'min:2'],
            'person.*.lastName'                 => ['required', 'string', 'min:2'],
            'person.*.email'                    => ['nullable', 'email'],
            'person.*.phone'                    => ['nullable',  new MobileNumber],
            'person.*.dob_day'                  => ['required', 'date_format:d'],
            'person.*.dob_month'                => ['required', 'date_format:m'],
            'person.*.dob_year' => [
                'required',
                'integer',
                function ($attribute, $value, $fail) {
                    $request = request();
                    // Extract the current index
                    $index = explode('.', $attribute)[1];

                    // Get the day, month, and year for this index
                    $day = $request->input("person.$index.dob_day");
                    $month = $request->input("person.$index.dob_month");
                    $year = $value;

                    // Combine into a date
                    $dob = sprintf('%04d-%02d-%02d', $year, $month, $day);

                    // Validate the date
                    if (!strtotime($dob) || now()->lt($dob)) {
                        $fail("The person.$index.dob_date must be a valid date of birth.");
                    }
                }
            ],
            'person.*.nationality'              => ['required'],
        ];
    }

    public function dynamicTravellerValidation(): array
    {
        $rules = [
            'person' => ['required', 'array', 'min:1'],
        ];
        // $leadTraveler = CheckoutFormTraveler::agency()->leadTraveller()->first();
        // $additionalTraveler = CheckoutFormTraveler::agency()->additionalTraveller()->first();

        // if ($leadTraveler && !empty($leadTraveler->form_fields)) {
        //     $leadTravelerArray = is_string($leadTraveler->form_fields)
        //         ? json_decode($leadTraveler->form_fields, true)
        //         : $leadTraveler->form_fields;

        //     foreach ($leadTravelerArray as $group) {
        //         foreach ($group['columns'] as $column) {
        //             foreach ($column['fields'] as $field) {
        //                 $fieldName = $field['name'] ?? null;
        //                 $fieldType = $field['type'] ?? null;
        //                 $isRequired = $field['required'] ?? false;

        //                 if (!$fieldName || !$fieldType) continue;

        //                 $rule = $isRequired ? ['required'] : ['nullable'];
        //                 switch ($fieldType) {
        //                     case 'text':
        //                     case 'textarea':
        //                     case 'tel':
        //                         $rule[] = 'string';
        //                         break;
        //                     case 'number':
        //                         $rule[] = 'numeric';
        //                         break;
        //                     case 'email':
        //                         $rule[] = 'email';
        //                         break;
        //                     case 'date':
        //                         $rule[] = 'date';
        //                         break;
        //                 }
        //                 if (in_array($fieldType, ['text', 'email'])) {
        //                     $rule[] = 'max:255';
        //                 }
        //                 $rules["person.0.$fieldName"] = $rule; // Apply rules for the lead traveler (first person)
        //             }
        //         }
        //     }
        // }

        // if ($additionalTraveler && !empty($additionalTraveler->form_fields)) {
        //     $additionalTravelerArray = is_string($additionalTraveler->form_fields)
        //         ? json_decode($additionalTraveler->form_fields, true)
        //         : $additionalTraveler->form_fields;

        //     foreach ($additionalTravelerArray as $group) {
        //         foreach ($group['columns'] as $column) {
        //             foreach ($column['fields'] as $field) {
        //                 $fieldName = $field['name'] ?? null;
        //                 $fieldType = $field['type'] ?? null;
        //                 $isRequired = $field['required'] ?? false;

        //                 if (!$fieldName || !$fieldType) continue;

        //                 $rule = $isRequired ? ['required'] : ['nullable'];
        //                 switch ($fieldType) {
        //                     case 'text':
        //                     case 'textarea':
        //                     case 'tel':
        //                         $rule[] = 'string';
        //                         break;
        //                     case 'number':
        //                         $rule[] = 'numeric';
        //                         break;
        //                     case 'email':
        //                         $rule[] = 'email';
        //                         break;
        //                     case 'date':
        //                         $rule[] = 'date';
        //                         break;
        //                 }
        //                 if (in_array($fieldType, ['text', 'email'])) {
        //                     $rule[] = 'max:255';
        //                 }
        //                 $rules["person.*.$fieldName"] = $rule; // Apply rules for all additional travelers (index > 0)
        //             }
        //         }
        //     }
        // }
        return $rules;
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
        $accommodation = $agencyUsages['accommodation'] ?? false;
        $categoriesRequiringAccommodation = TripPriceCategory::where('accommodation', 1)
            ->where('agency_id', agency()->id)
            ->where('status', 1)
            ->pluck("id");

        if ($accommodation) {
            $totalTravellers = collect(request('category'))
                ->whereIn('category', $categoriesRequiringAccommodation->toArray())
                ->sum('quantity');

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
                $validator->after(fn($validator) => $validator->errors()->add('accommodation', 'Please select accommodations for all the travelers.'));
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
                        $validator->errors()->add('accommodation', 'Please select room for all the travelers.');
                    }
                });
            }
        }
    }


    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'person.*.dob_day.date_format' => 'The person.0.dob_day is not a valid date.',
            'person.*.dob_month.date_format' => 'The person.0.dob_month is not a valid month.',
        ];
    }
}
