<?php

namespace App\Livewire;

use App\Enums\PaymentGatewayType;
use App\Models\Booking;
use App\Models\Bookkeeping;
use App\Models\ExtraServiceItem;
use App\Models\TripPriceCategory;
use App\Models\TripRoomSetting;
use App\Services\UserPaymentGatewayCredential\UserPaymentGatewayCredentialService;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\On;
use Livewire\Component;

class BookingDetails extends Component
{
    public $booking;
    public $bookingDetails;
    public $travellers = [];
    public $addOns = [];
    public $tripRooms = [];
    public $travellerSumAmount = 0;
    public $extraServiceSumAmount = 0;
    public $tripRoomSumAmount = 0;
    public $paymentMethod;
    public $currency;
    public $showBookingFee = false;
    public $bookingFeeLabel;
    public $bookingFeeAmount;
    public $bookingFeeTooltip;
    public $defaultConsent;
    public int $payment_gateway_id = 0;
    public $paymentGateways;
    public $show_authorize_button = false;
    public $authorize_net_keys = [];
    public $isDynamicTraveller = false;
    #[On('updateBookingDetails')]
    public function updateBookingDetails($booking)
    {
        $booking              = \App\Models\Booking::with('travellers')->find($booking['id']);
        $this->isDynamicTraveller = (bool) ($booking->travellers->isNotEmpty() && $booking->travellers->first()->is_dynamic_traveller);
        $this->booking        = $booking;
        $this->currency       = $booking->agency->currency;
        $this->bookingDetails = $booking->load('bookkeepings.accountable');
        $booking->bookkeepings->each(function (Bookkeeping $bookKeeping) use (
            &$travellerSumAmount,
            &$extraServiceSumAmount,
            &$tripRoomSumAmount
        ) {
            if ($bookKeeping->accountable_type === TripPriceCategory::class) {
                $travellerSumAmount += $bookKeeping->quantity * $bookKeeping->base_price;
                $this->travellers[] = [
                    'label'          => $bookKeeping->accountable->label,
                    'quantity'       => $bookKeeping->quantity,
                    'price'          => $this->currency . $bookKeeping->base_price,
                    'discount_label' => $bookKeeping->base_price + $bookKeeping->discount_amount > 0 ? roundOff((($bookKeeping->discount_amount / ($bookKeeping->base_price + $bookKeeping->discount_amount)) * 100)) : 0,
                    'total'          => $this->currency . $bookKeeping->quantity * $bookKeeping->base_price,
                ];
            }

            if ($bookKeeping->accountable_type === TripRoomSetting::class) {
                $tripRoomSumAmount += $bookKeeping->quantity * $bookKeeping->base_price;
                $this->tripRooms[] = [
                    'room_type' => $bookKeeping->accountable?->globalRoomSetting?->room_type,
                    'quantity'  => $bookKeeping->quantity,
                    'price'     => $this->currency . $bookKeeping->base_price,
                    'total'     => $this->currency . $bookKeeping->quantity * $bookKeeping->base_price,
                ];
            }

            if ($bookKeeping->accountable_type === ExtraServiceItem::class) {
                $extraServiceSumAmount += $bookKeeping->quantity * $bookKeeping->base_price;
                $this->addOns[]        = [
                    'title'    => $bookKeeping->accountable->title,
                    'quantity' => $bookKeeping->quantity,
                    'price'    => $this->currency . $bookKeeping->base_price,
                    'total'    => $this->currency . $bookKeeping->quantity * $bookKeeping->base_price,
                ];
            }
        });
        $payment             = $booking->completedPayment ?? $booking->incompletedPayment;
        $bookingFee = $booking->agency->bookingfee;
        if ($bookingFee && $bookingFee->show_booking_fee == true) {
            $this->showBookingFee = true;
            $this->bookingFeeLabel = $bookingFee->booking_fee_label;
            $this->bookingFeeAmount = ceil((int)$booking->booking_fee);
            $this->bookingFeeTooltip = $bookingFee->booking_fee_tooltip;
        }
        $this->paymentMethod = $payment->paymentGateway->name;
    }

    //    public function mount($defaultConsent, $paymentGateways, $payment_gateway_id)
    //    {
    //        $this->defaultConsent     = $defaultConsent;
    //        $this->payment_gateway_id = $payment_gateway_id;
    //        $this->paymentGateways    = $paymentGateways;
    //    }

    public function hydrate(UserPaymentGatewayCredentialService $credentialService)
    {
        $this->defaultConsent = $credentialService->defaultConsent();
        $this->payment_gateway_id = $this->defaultConsent ? $this->defaultConsent->payment_gateway_id : 0;
        $this->paymentGateways = $credentialService->paymentGatewaysWithDefaultTop($this->payment_gateway_id);

        //        exclude book now and pay later payment gateway
        $this->paymentGateways = $this->paymentGateways->filter(function ($paymentGateway) {
            if ($paymentGateway->type == PaymentGatewayType::AUTHORIZE_NET) {
                $this->show_authorize_button = true;
                foreach ($paymentGateway->credentialFields as $credentialField) {
                    $this->authorize_net_keys[$credentialField['field_name']] = Crypt::decryptString($credentialField->agencyCredential->value);
                }
            }
            return $paymentGateway->type?->value != 'book_now_and_pay_later';
        });
    }

    public function render()
    {
        // Check if it's onsite payment
        $sessionKey = null;
        if (request()->query('booking')) {
            $booking = Booking::where('slug', request()->query('booking'))->first();
            $tempKey = "client_booking_{$booking->agency_id}_{$booking->id}";
            if (Session::has($tempKey)) {
                $sessionKey = $tempKey;
            }
        }

        $submitUrl = secureURL(route('client.pay'));
        return view('livewire.booking-details', [
            'submitUrl' => $submitUrl,
            'sessionKey' => $sessionKey,
        ]);
    }
}
