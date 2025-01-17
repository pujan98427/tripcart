<?php

namespace App\Livewire;

use App\Models\Agency;
use Livewire\Component;

class Booking extends Component
{
    public function render()
    {
        $agencyId = auth()->user()->agency_id;
        $agency   = Agency::find($agencyId);
        $seo = $agency->seo;
        $bookings = \App\Models\Booking::query()
            ->with(['trip', 'travellers', 'trip.defaultImage.image'])
            ->join('booking_travellers', 'bookings.id', '=', 'booking_travellers.booking_id')
            ->select('bookings.*')
            ->where('bookings.agency_id', auth()->user()->agency_id)
            ->where('booking_travellers.email', auth()->user()->email)
            ->get()
            ->map(function ($booking) use ($agency, $seo) {
                $booking->date_of_booking   = $booking->created_at->format('M d, Y');
                $booking->departure_date   = $booking->starts_at->format('M d, Y');
                $booking->end_date         = $booking->ends_at->format('M d, Y');
                $booking->status           = $booking->status; // Add status attribute
                $booking->total            = $agency->currency.round($booking->amount); // Add total attribute with agency currency
                $booking->deposit          = $agency->currency.round($booking->paid_amount); // Add deposit attribute with agency currency
                $booking->due              = $agency->currency.round($booking->amount - $booking->paid_amount); // Add due attribute with agency currency
                $booking->due_amount       = $booking->amount - $booking->paid_amount; // Add due_amount attribute
                $booking->mobile_thumbnail = DIRECTORY_SEPARATOR.$booking->trip->defaultImage?->image->thumbnail; // Add mobile_thumbnail attribute
                $booking->travellers       = $booking->travellers->map(function ($traveller) {
                    $traveller->date_of_birth = $traveller->dob->format('M d, Y');
                    return $traveller;
                });
                $booking->tripUrl         = url($seo['trip'].'/'.$booking->trip->slug);
                return $booking;
            });

        $activeBookings = $bookings->where('starts_at', '>', now());

        return view('livewire.booking', compact('activeBookings', 'bookings'));
    }
}
