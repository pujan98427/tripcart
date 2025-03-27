<?php

namespace App\Livewire;

use App\Enums\PaymentGatewayType;
use App\Models\Agency;
use App\Services\Booking\BookingService;
use App\Services\UserPaymentGatewayCredential\UserPaymentGatewayCredentialService;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Booking extends Component
{
    public function render(UserPaymentGatewayCredentialService $credentialService)
    {
        $agencyId = auth()->user()->agency_id;
        $agency   = Agency::find($agencyId);
        $seo = $agency->seo;
        $bookings = \App\Models\Booking::query()
            ->with(['trip', 'travellers', 'trip.defaultImage.image'])
            ->join('booking_travellers', 'bookings.id', '=', 'booking_travellers.booking_id')
            ->select('bookings.*', DB::raw('DATE(starts_at) as start_date'))
            ->where('bookings.agency_id', auth()->user()->agency_id)
            ->where('booking_travellers.email', auth()->user()->email)
            ->orderByDesc('bookings.created_at')
            ->get()
            ->map(function ($booking) use ($agency, $seo) {
                $booking->date_of_booking = $booking->created_at->format('M d, Y');
                $booking->departure_date  = $booking->starts_at->format('M d, Y');
                $booking->end_date        = $booking->ends_at->format('M d, Y');
                $booking->status          = $booking->status; // Add status attribute
                $booking->total           = $agency->currency.round($booking->amount); // Add total attribute with agency currency
                $booking->deposit         = $agency->currency.round($booking->paid_amount); // Add deposit attribute with agency currency
                $booking->due             = $agency->currency.round($booking->amount - $booking->paid_amount); // Add due attribute with agency currency
                $booking->due_amount      = $booking->amount - $booking->paid_amount; // Add due_amount attribute
                $booking->image           = $booking->trip->defaultImage?->image->image ? asset(DIRECTORY_SEPARATOR.'storage'.DIRECTORY_SEPARATOR.'tour-thumbnails'.DIRECTORY_SEPARATOR.$booking->trip->defaultImage?->image->image) : null ; // Add image attribute
                $booking->travellers      = $booking->travellers->map(function ($traveller) {
                    $traveller->date_of_birth = $traveller->dob->format('M d, Y');
                    return $traveller;
                });
                $booking->tripUrl         = url($seo['trip'].'/'.$booking->trip->slug);
                return $booking;
            });

        $activeBookings = $bookings->where('starts_at', '>', now());


        $defaultConsent = $credentialService->defaultConsent();
        $payment_gateway_id = $defaultConsent ? $defaultConsent->payment_gateway_id : 0;
        $paymentGateways = $credentialService->paymentGatewaysWithDefaultTop($payment_gateway_id);
//        exclude book now and pay later payment gateway
        $show_authorize_button = false;
        $authorize_net_keys = [];
        $show_razor_pay_button = false;
        $razor_pay_keys = [];
        $paymentGateways = $paymentGateways->filter(function ($paymentGateway) use (&$show_authorize_button, &$authorize_net_keys, &$razor_pay_keys, &$show_razor_pay_button) {
            if ( $paymentGateway->type == PaymentGatewayType::AUTHORIZE_NET){
                $show_authorize_button = true;
                foreach ($paymentGateway->credentialFields as $credentialField) {
                    $authorize_net_keys[$credentialField['field_name']] = Crypt::decryptString($credentialField->agencyCredential->value);
                }
            }
            if($paymentGateway->type == PaymentGatewayType::RAZOR_PAY){
                $show_razor_pay_button = true;
                foreach ($paymentGateway->credentialFields as $credentialField) {
                    $razor_pay_keys[$credentialField['field_name']] = Crypt::decryptString($credentialField->agencyCredential->value);
                }
            }
            return $paymentGateway->type?->value != 'book_now_and_pay_later';
        });

        $currencySymbol = BookingService::getCodeBasedOnSymbol($agency->currency_symbol);

        return view('livewire.booking', compact('activeBookings', 'bookings', 'defaultConsent', 'paymentGateways', 'payment_gateway_id', 'show_authorize_button', 'authorize_net_keys', 'currencySymbol', 'show_razor_pay_button', 'razor_pay_keys'));
    }
}
