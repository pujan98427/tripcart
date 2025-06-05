<?php

namespace App\Livewire;

use App\Enums\PaymentGatewayType;
use App\Models\Agency;
use App\Services\Booking\BookingService;
use App\Services\UserPaymentGatewayCredential\UserPaymentGatewayCredentialService;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Livewire\Component;
use App\Models\Booking as BookingModel;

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
        $paymentGateways = $paymentGateways->filter(function ($paymentGateway) use (&$show_authorize_button, &$authorize_net_keys) {
            if ( $paymentGateway->type == PaymentGatewayType::AUTHORIZE_NET){
                $show_authorize_button = true;
                foreach ($paymentGateway->credentialFields as $credentialField) {
                    $authorize_net_keys[$credentialField['field_name']] = Crypt::decryptString($credentialField->agencyCredential->value);
                }
            }
            return $paymentGateway->type?->value != 'book_now_and_pay_later';
        });

        $currencySymbol = BookingService::getCodeBasedOnSymbol($agency->currency_symbol);

        $sessionKey = null;
        if (request()->query('booking')) {
            $booking = BookingModel::where('slug', request()->query('booking'))->first();
            $tempKey = "client_booking_{$booking->agency_id}_{$booking->id}";
            if (Session::has($tempKey)) {
                $sessionKey = $tempKey;
            }
        }
        if($sessionKey){
            if (Session::has("{$sessionKey}_refresh") && Session::get("{$sessionKey}_refresh") == true) {
                Session::forget($sessionKey);
                Session::forget("{$sessionKey}_fail");
                Session::forget("{$sessionKey}_refresh");
            }
            // As its initiated at first, so if the page is refreshed, then the session will be cleared
            Session::forget("{$sessionKey}_refresh");
            Session::put("{$sessionKey}_refresh", true);
        }
        return view('livewire.booking', compact('activeBookings', 'bookings', 'defaultConsent', 'paymentGateways', 'payment_gateway_id', 'show_authorize_button', 'authorize_net_keys', 'currencySymbol', 'sessionKey'));
    }
}
