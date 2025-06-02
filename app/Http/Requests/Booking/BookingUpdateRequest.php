<?php

namespace App\Http\Requests\Booking;

use Illuminate\Foundation\Http\FormRequest;

class BookingUpdateRequest extends FormRequest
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
        $rules = [
            "booking.date.booked"                 => "required",
            "booking.date.start"                  => "required",
            "booking.date.end"                    => "required",
            "booking.note"                        => "nullable|string|min:3",
            "booking.travelers.list"              => "required|array|min:1",
        ];
        if(!request()->has('is_dynamic_traveller') || request()->input('is_dynamic_traveller') == false){
            $rules = $rules +[
                "booking.travelers.list.*.honorific"  => "required|string",
                "booking.travelers.list.*.first_name" => "required|string",
                "booking.travelers.list.*.last_name"  => "required|string",
                "booking.travelers.list.*.email"      => "required_if:booking.travelers.list.*.leader,true",
                "booking.travelers.list.*.phone"      => "required_if:booking.travelers.list.*.leader,true",
                "booking.travelers.list.*.dob.year"   => "required|numeric|min:1900|max:".date("Y"),
                "booking.travelers.list.*.dob.month"  => "required|numeric|min:1|max:12",
                "booking.travelers.list.*.dob.day"    => "required|numeric|min:1|max:31",
            ];
        }
        return $rules;
    }

    public function messages()
    {
        return [
            "booking.note.min"                            => "The note must be at least 3 characters",
            "booking.note.max"                            => "The note may not be greater than 255 characters",
            "booking.date.booked.required"                 => "The booked date is required",
            "booking.date.booked.date"                     => "The booked date must be a valid date",
            "booking.date.start.required"                  => "The start date is required",
            "booking.date.start.date"                      => "The start date must be a valid date",
            "booking.date.end.required"                    => "The end date is required",
            "booking.date.end.date"                        => "The end date must be a valid date",
            "booking.travelers.list.*.honorific.required"  => "The honorific is required",
            "booking.travelers.list.*.first_name.required" => "The first name is required",
            "booking.travelers.list.*.last_name.required"  => "The last name is required",
            "booking.travelers.list.*.email.required"      => "The email is required",
            "booking.travelers.list.*.phone.required"      => "The phone is required",
            "booking.travelers.list.*.dob.year.required"   => "Required",
            "booking.travelers.list.*.dob.month.required"  => "Required",
            "booking.travelers.list.*.dob.day.required"    => "Required",
            "booking.travelers.list.*.dob.year.numeric"    => "The year must be a number",
            "booking.travelers.list.*.dob.year.min"        => "The year must be at least 1900",
            "booking.travelers.list.*.dob.year.max"        => "The year may not be greater than ".date("Y"),
            "booking.travelers.list.*.dob.month.numeric"   => "The month must be a number",
            "booking.travelers.list.*.dob.month.min"       => "The month must be at least 1",
            "booking.travelers.list.*.dob.month.max"       => "The month may not be greater than 12",
            "booking.travelers.list.*.dob.day.numeric"     => "The day must be a number",
            "booking.travelers.list.*.dob.day.min"         => "The day must be at least 1",
            "booking.travelers.list.*.dob.day.max"         => "The day may not be greater than 31",
        ];
    }
}
