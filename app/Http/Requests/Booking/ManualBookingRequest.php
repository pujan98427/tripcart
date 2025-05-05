<?php

namespace App\Http\Requests\Booking;

use Illuminate\Foundation\Http\FormRequest;

class ManualBookingRequest extends FormRequest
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
            'booking.trip.name'        => 'required|string|max:255',
            'booking.trip.slug'        => 'required|string|exists:trips,slug',
            'booking.note'             => 'nullable|string',
            'booking.customer_note'    => 'nullable|string',
            'booking.status'           => 'required|string|in:partial_paid,pending,completed,cancelled,Completed,Cancelled,Partial Paid',

            'booking.date.start'       => 'required|date',
            'booking.date.end'         => 'required|date|after_or_equal:booking.date.start',
            'booking.date.booked'      => 'required|date',

            'booking.travelers.total'              => 'required|integer|min:1',
            'booking.travelers.price_per_traveller' => 'required|numeric|min:1',
            'booking.travelers.list'               => 'required|array|min:1',
            'booking.travelers.list.*.honorific'   => 'required|string|max:10',
            'booking.travelers.list.*.first_name'  => 'required|string|max:100',
            'booking.travelers.list.*.last_name'   => 'required|string|max:100',
            'booking.travelers.list.*.email'       => 'nullable|email|max:255|required_if:booking.travelers.list.*.leader,true',
            'booking.travelers.list.*.phone'       => 'nullable|string|max:20|required_if:booking.travelers.list.*.leader,true',
            'booking.travelers.list.*.dob.day'     => 'required|integer|between:1,31',
            'booking.travelers.list.*.dob.month'   => 'required|integer|between:1,12',
            'booking.travelers.list.*.dob.year'    => 'required|integer|min:1900|max:' . now()->year,
            'booking.travelers.list.*.country'     => 'required|string|max:100',

            'booking.payment.total'               => 'required|numeric|min:1',
            'booking.payment.vendor.name'         => 'required|string|exists:payment_gateways,name',

            'add_ons'                              => 'nullable|array',
            'add_ons.*.title'                      => 'required|string|max:255',
            'add_ons.*.quantity'                   => 'required|integer|min:1',
            'add_ons.*.cost'                       => 'required|numeric|min:0',

            'rooms'                                => 'nullable|array',
            'rooms.*.title'                        => 'required|string|max:255',
            'rooms.*.quantity'                     => 'required|integer|min:1',
            'rooms.*.cost'                         => 'required|numeric|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            // Trip info
            'booking.trip.name.required'  => 'Trip name is required.',
            'booking.trip.slug.required'  => 'Trip is required.',
            'booking.trip.slug.exists'    => 'The selected trip is invalid.',

            // Notes
            'booking.note.string'         => 'Note must be a valid text.',
            'booking.customer_note.string' => 'Customer note must be a valid text.',

            // Status
            'booking.status.required'     => 'Booking status is required.',
            'booking.status.in'           => 'Booking status must be one of the allowed values.',

            // Dates
            'booking.date.start.required' => 'Start date is required.',
            'booking.date.start.date'     => 'Start date must be a valid date.',
            'booking.date.end.required'   => 'End date is required.',
            'booking.date.end.date'       => 'End date must be a valid date.',
            'booking.date.end.after_or_equal' => 'End date must be after or equal to start date.',
            'booking.date.booked.required' => 'Booking date is required.',
            'booking.date.booked.date'    => 'Booking date must be a valid date.',

            // Travelers
            'booking.travelers.total.required' => 'Total number of travelers is required.',
            'booking.travelers.total.integer'  => 'Total travelers must be an integer.',
            'booking.travelers.total.min'      => 'At least one traveler is required.',

            'booking.travelers.price_per_traveller.required' => 'Price per traveler is required.',
            'booking.travelers.price_per_traveller.numeric'  => 'Price per traveler must be a number.',
            'booking.travelers.price_per_traveller.min'      => 'Price per traveler must be greater than 0.',
            'booking.travelers.list.required'   => 'Traveler details are required.',
            'booking.travelers.list.array'      => 'Travelers list must be an array.',

            'booking.travelers.list.*.honorific.required' => 'Traveler honorific is required.',
            'booking.travelers.list.*.first_name.required' => 'Traveler first name is required.',
            'booking.travelers.list.*.last_name.required'  => 'Traveler last name is required.',
            'booking.travelers.list.*.email.email'         => 'Traveler email must be valid.',
            'booking.travelers.list.*.email.required_if'    => 'Traveler email is required.',
            'booking.travelers.list.*.phone.required_if'    => 'Traveler phone is required.',
            'booking.travelers.list.*.dob.day.required'    => 'Day of birth is required.',
            'booking.travelers.list.*.dob.day.between'     => 'Day of birth must be between 1 and 31.',
            'booking.travelers.list.*.dob.month.required'  => 'Month of birth is required.',
            'booking.travelers.list.*.dob.month.between'   => 'Month of birth must be between 1 and 12.',
            'booking.travelers.list.*.dob.year.required'   => 'Year of birth is required.',
            'booking.travelers.list.*.dob.year.min'        => 'Year of birth must be at least 1900.',
            'booking.travelers.list.*.dob.year.max'        => 'Year of birth cannot be in the future.',
            'booking.travelers.list.*.country.required'    => 'Traveler nationality is required.',

            // Payment
            'booking.payment.total.required'    => 'Payment total is required.',
            'booking.payment.total.numeric'     => 'Payment total must be a number.',
            'booking.payment.total.min'         => 'Payment total must be greater than 0.',
            'booking.payment.vendor.name.required' => 'Payment vendor is required.',
            'booking.payment.vendor.name.exists'   => 'The selected payment vendor is invalid.',

            // Add-ons
            'add_ons.array'                  => 'Add-ons must be an array.',
            'add_ons.*.title.required'       => 'Add-on title is required.',
            'add_ons.*.quantity.required'    => 'Add-on quantity is required.',
            'add_ons.*.quantity.integer'     => 'Add-on quantity must be an integer.',
            'add_ons.*.cost.required'        => 'Add-on cost is required.',
            'add_ons.*.cost.numeric'         => 'Add-on cost must be a number.',

            // Rooms
            'rooms.array'                    => 'Rooms must be an array.',
            'rooms.*.title.required'         => 'Room title is required.',
            'rooms.*.quantity.required'      => 'Room quantity is required.',
            'rooms.*.quantity.integer'       => 'Room quantity must be an integer.',
            'rooms.*.cost.required'          => 'Room cost is required.',
            'rooms.*.cost.numeric'           => 'Room cost must be a number.',
        ];
    }
}
