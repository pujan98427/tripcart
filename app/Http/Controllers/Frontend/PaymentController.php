<?php

declare(strict_types=1);

namespace App\Http\Controllers\Frontend;

use App\Enums\PaymentGatewayType;
use App\Http\Controllers\Controller;
use App\Jobs\Email\ProcessSequenceEntriesJob;
use App\Models\Booking;
use App\Models\Bookkeeping;
use App\Models\ExtraServiceItem;
use App\Models\Payment;
use App\Models\PaymentGateway;
use App\Models\Trip;
use App\Models\TripPriceCategory;
use App\Models\TripRoomSetting;
use App\Services\Payment\PaymentService;
use App\Services\UserPaymentGatewayCredential\UserPaymentGatewayCredentialService;
use App\Traits\AgencyHomePage;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class PaymentController extends Controller
{
    use AgencyHomePage;

    public function __construct(
        private readonly PaymentService $paymentService,
        private readonly UserPaymentGatewayCredentialService $credentialService
    ) {}

    public function fail(): View
    {
        $navigations = agency()->navigationMenuProvider();
        return view('frontend.payment.fail', ['home' => route('agency.home'), 'navigations' => $navigations]);
    }

    public function cancel(Request $request, $paymentId): View
    {
        $paymentId = decrypt($paymentId);
        $payment = Payment::where('id', $paymentId)->firstOrFail();

        if ($payment->paymentGateway->type->value == PaymentGatewayType::NABIL_BANK->value) {
            //Log the response`
            Log::channel('nabil_logs')->info('Order Cancelled', ['response' => $request->all()]);
        }
        $domain = agencyDomain();
        $checkoutURI = route('trip.detail', [
            'trip' => $payment->booking->user->seo->trip,
            'slug' => $payment->booking->trip->slug
        ]);

        $message = 'Something went wrong.';
        if ($payment->booking && $payment->booking->user->agency->domain !== $domain) {
            $message = 'Your are not allowed to cancel this payment';
        } elseif ($this->paymentService->cancelPayment($payment)) {
            $message = 'Your payment has been cancelled';
            if (in_array("declined", \request()->segments())) {
                $message = 'Payment has been declined. Please check your card details and try again.';
            }
        }
        $navigations = agency()->navigationMenuProvider();
        $booking = Booking::where('id', $payment->booking->id)->first();
        $booking->travellers()->delete();
        $booking->bookkeepings()->delete();
        $booking->delete();

        return view('frontend.payment.cancel', [
            'payment' => $payment,
            'message' => $message,
            'checkout' => $checkoutURI,
            'home' => $this->useAgencyHomePage(),
            'navigations' => $navigations
        ]);
    }
    public function cybersourceCancel(Request $request, $paymentId): View
    {
        $paymentId = base64_decode($paymentId, true);
        $payment = Payment::where('id', $paymentId)->firstOrFail();

        if ($payment->paymentGateway->type->value == PaymentGatewayType::NABIL_BANK->value) {
            //Log the response`
            Log::channel('nabil_logs')->info('Order Cancelled', ['response' => $request->all()]);
        }
        $domain = agencyDomain();
        $checkoutURI = route('trip.detail', [
            'trip' => $payment->booking->user->seo->trip,
            'slug' => $payment->booking->trip->slug
        ]);

        $message = 'Something went wrong.';
        if ($payment->booking && $payment->booking->user->agency->domain !== $domain) {
            $message = 'Your are not allowed to cancel this payment';
        } elseif ($this->paymentService->cancelPayment($payment)) {
            $message = 'Your payment has been cancelled';
            if (in_array("declined", \request()->segments())) {
                $message = 'Payment has been declined. Please check your card details and try again.';
            }
        }
        $navigations = agency()->navigationMenuProvider();
        $booking = Booking::where('id', $payment->booking->id)->first();
        $booking->travellers()->delete();
        $booking->bookkeepings()->delete();
        $booking->delete();

        return view('frontend.payment.cancel', [
            'payment' => $payment,
            'message' => $message,
            'checkout' => $checkoutURI,
            'home' => $this->useAgencyHomePage(),
            'navigations' => $navigations
        ]);
    }


    public function success(Request $request,  $paymentId): View|RedirectResponse
    {
        $paymentId = decrypt($paymentId);
        $payment = Payment::where('id', $paymentId)->firstOrFail();

        $paymentDetail = $this->paymentService->success($request->toArray(), $payment);

        if (!$paymentDetail) {
            return redirect()->to(route('payments.fail'));
        }

        $agency = agency();

        $booking = Booking::with(['travellers', 'bookkeepings' => fn($query) => $query->with('accountable')])
            ->where('id', $paymentDetail->booking_id)
            ->first();
        $bankDetails = null;
        if ($paymentDetail->paymentGateway->name == 'Bank Transfer') {
            $paymentGateways = $this->credentialService->getPaymentGateways();
            $paymentGateway = $paymentGateways->where('type', PaymentGatewayType::BANK_TRANSFER->value)->first();
            if ($paymentGateway) {
                $credential_data = $paymentGateway->userCredentials->first();
                $bankDetails = $credential_data && $credential_data->value ? $credential_data->value : '';
            }
        }

        //        if payment is Paypal or Stripe or Nabil Bank and deposit amount is 0(means full payment), then update the booking as paid
        $paymentGatewayType = $paymentDetail->paymentGateway->type;

        if ((in_array($paymentGatewayType->value, ["paypal", "stripe", "nabil_bank", "cybersource"])) && $booking->deposit_amount == 0) {
            $booking->update(['is_payment_settled' => 1, 'paid_amount' => $booking->amount]);
        }

        $travellerSumAmount = 0;
        $extraServiceSumAmount = 0;
        $bookingFeeAmount = 0;
        $showBookingFee = false;
        $bookingFeeLabel = null;
        $tripRoomSumAmount = 0;
        $booking->bookkeepings->each(function (Bookkeeping $b) use (&$travellerSumAmount, &$extraServiceSumAmount, &$tripRoomSumAmount) {
            if ($b->accountable_type === TripPriceCategory::class) {
                $travellerSumAmount += $b->quantity * $b->base_price;
            }

            if ($b->accountable_type === ExtraServiceItem::class) {
                $extraServiceSumAmount +=  $b->quantity * $b->base_price;
            }
            if ($b->accountable_type === TripRoomSetting::class) {
                $tripRoomSumAmount +=  $b->quantity * $b->base_price;
            }
        });

        $trip = Trip::where('id', $booking->trip_id)
            ->first(['duration_type', 'duration_value_day', 'name']);
        $bookingFee = $agency->bookingfee;
        if ($bookingFee && $bookingFee->show_booking_fee == true) {
            $showBookingFee = true;
            $bookingFeeLabel = $bookingFee->booking_fee_label;
            $bookingFeeAmount = ceil((int)$booking->booking_fee);
        }
        $endsOn = Carbon::parse($booking->starts_at);

        if (strtolower($trip->duration_type) === 'day') {
            $endsOn->addDays($trip->duration_value_day - 1);
        } else {
            $endsOn->addHours($trip->duration_value_day - 1);
        }

        if (!$booking) {
            return redirect()->to(route('payments.fail'));
        }

        $paymentProcessor = PaymentGateway::where('id', $paymentDetail->payment_gateway_id)->first('name');

        $currency = $agency->currency;
        $navigations = $agency->navigationMenuProvider();

        if ($paymentDetail) {
            ProcessSequenceEntriesJob::dispatch($booking->id, Booking::class, $agency->user_id, $booking->travellers->first()->full_name, $booking->travellers->first()->email, $paymentProcessor->name, $booking->starts_at, $endsOn, $trip->toArray(), $travellerSumAmount, $extraServiceSumAmount, $tripRoomSumAmount, $currency);
            return view('frontend.payment.success', [
                'payment'          => $paymentDetail,
                'booking'          => $booking,
                'paymentProcessor' => $paymentProcessor->name,
                'endsOn'           => $endsOn,
                'trip'             => $trip,
                'travellerSum'     => $travellerSumAmount,
                'extraServiceSum'  => $extraServiceSumAmount,
                'showBookingFee'   => $showBookingFee,
                'bookingFeeLabel'  => $bookingFeeLabel,
                'bookingFeeAmount' => $bookingFeeAmount,
                'tripRoomPrice'    => $tripRoomSumAmount,
                'currency'         => $currency,
                'navigations'      => $navigations,
                'bankDetails'      => $bankDetails
            ]);
        }
        return redirect()->to(route('payments.fail'));
    }
    public function cybersourceSuccess(Request $request,  $paymentId): View|RedirectResponse
    {
        $paymentId = base64_decode($paymentId, true);
        $payment = Payment::where('id', $paymentId)->firstOrFail();

        $paymentDetail = $this->paymentService->success($request->toArray(), $payment);

        if (!$paymentDetail) {
            return redirect()->to(route('payments.fail'));
        }

        $agency = agency();

        $booking = Booking::with(['travellers', 'bookkeepings' => fn($query) => $query->with('accountable')])
            ->where('id', $paymentDetail->booking_id)
            ->first();
        $bankDetails = null;
        if ($paymentDetail->paymentGateway->name == 'Bank Transfer') {
            $paymentGateways = $this->credentialService->getPaymentGateways();
            $paymentGateway = $paymentGateways->where('type', PaymentGatewayType::BANK_TRANSFER->value)->first();
            if ($paymentGateway) {
                $credential_data = $paymentGateway->userCredentials->first();
                $bankDetails = $credential_data && $credential_data->value ? $credential_data->value : '';
            }
        }

        //        if payment is Paypal or Stripe or Nabil Bank and deposit amount is 0(means full payment), then update the booking as paid
        $paymentGatewayType = $paymentDetail->paymentGateway->type;

        if ((in_array($paymentGatewayType->value, ["paypal", "stripe", "nabil_bank", "cybersource"])) && $booking->deposit_amount == 0) {
            $booking->update(['is_payment_settled' => 1, 'paid_amount' => $booking->amount]);
        }

        $travellerSumAmount = 0;
        $extraServiceSumAmount = 0;
        $bookingFeeAmount = 0;
        $showBookingFee = false;
        $bookingFeeLabel = null;
        $tripRoomSumAmount = 0;
        $booking->bookkeepings->each(function (Bookkeeping $b) use (&$travellerSumAmount, &$extraServiceSumAmount, &$tripRoomSumAmount) {
            if ($b->accountable_type === TripPriceCategory::class) {
                $travellerSumAmount += $b->quantity * $b->base_price;
            }

            if ($b->accountable_type === ExtraServiceItem::class) {
                $extraServiceSumAmount +=  $b->quantity * $b->base_price;
            }
            if ($b->accountable_type === TripRoomSetting::class) {
                $tripRoomSumAmount +=  $b->quantity * $b->base_price;
            }
        });

        $trip = Trip::where('id', $booking->trip_id)
            ->first(['duration_type', 'duration_value_day', 'name']);
        $bookingFee = $agency->bookingfee;
        if ($bookingFee && $bookingFee->show_booking_fee == true) {
            $showBookingFee = true;
            $bookingFeeLabel = $bookingFee->booking_fee_label;
            $bookingFeeAmount = ceil((int)$booking->booking_fee);
        }
        $endsOn = Carbon::parse($booking->starts_at);

        if (strtolower($trip->duration_type) === 'day') {
            $endsOn->addDays($trip->duration_value_day - 1);
        } else {
            $endsOn->addHours($trip->duration_value_day - 1);
        }

        if (!$booking) {
            return redirect()->to(route('payments.fail'));
        }

        $paymentProcessor = PaymentGateway::where('id', $paymentDetail->payment_gateway_id)->first('name');

        $currency = $agency->currency;
        $navigations = $agency->navigationMenuProvider();

        if ($paymentDetail) {
            ProcessSequenceEntriesJob::dispatch($booking->id, Booking::class, $agency->user_id, $booking->travellers->first()->full_name, $booking->travellers->first()->email, $paymentProcessor->name, $booking->starts_at, $endsOn, $trip->toArray(), $travellerSumAmount, $extraServiceSumAmount, $tripRoomSumAmount, $currency);
            return view('frontend.payment.success', [
                'payment'          => $paymentDetail,
                'booking'          => $booking,
                'paymentProcessor' => $paymentProcessor->name,
                'endsOn'           => $endsOn,
                'trip'             => $trip,
                'travellerSum'     => $travellerSumAmount,
                'extraServiceSum'  => $extraServiceSumAmount,
                'showBookingFee'   => $showBookingFee,
                'bookingFeeLabel'  => $bookingFeeLabel,
                'bookingFeeAmount' => $bookingFeeAmount,
                'tripRoomPrice'    => $tripRoomSumAmount,
                'currency'         => $currency,
                'navigations'      => $navigations,
                'bankDetails'      => $bankDetails
            ]);
        }
        return redirect()->to(route('payments.fail'));
    }
}
