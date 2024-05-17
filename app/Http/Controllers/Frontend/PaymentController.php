<?php

declare(strict_types = 1);

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Jobs\Email\ProcessSequenceEntriesJob;
use App\Models\Agency;
use App\Models\Booking;
use App\Models\Bookkeeping;
use App\Models\ExtraServiceItem;
use App\Models\Payment;
use App\Models\PaymentGateway;
use App\Models\Trip;
use App\Models\TripPriceCategory;
use App\Notifications\AdminBookingDetails;
use App\Notifications\ClientBookingDetails;
use App\Services\Payment\PaymentService;
use App\Traits\AgencyHomePage;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\View\View;

class PaymentController extends Controller
{
    use AgencyHomePage;

    public function __construct(private readonly PaymentService $paymentService)
    {
    }

    public function fail(string $domain): View
    {
        return view('frontend.payment.fail', ['home' => route('agency.home', ['account' => $domain])]);
    }

    public function customDomainFail(): View
    {
        $url = request()->getHttpHost();
        $agency = Agency::where('custom_domain',"https://$url")->first();
        $domain = $agency->domain;
        return view('frontend.payment.fail', ['home' => route('agency.custom.home', ['account' => $domain])]);
    }

    public function cancel(string $domain, Payment $payment, Request $request): View
    {
        $checkoutURI = route('trip.detail', [
            'account' => $domain,
            'trip' => $payment->booking->user->seo->trip,
            'slug' => $payment->booking->trip->slug
        ]);

        $message = 'Something went wrong.';
        if ($payment->booking && $payment->booking->user->agency->domain !== $domain) {
            $message = 'Your are not allowed to cancel this payment';
        } elseif ($this->paymentService->cancelPayment($payment)) {
            $message = 'Your payment has been cancelled';
        }

        return view('frontend.payment.cancel', [
            'payment' => $payment,
            'message' => $message,
            'checkout' => $checkoutURI,
            'home' => $this->useAgencyHomePage($domain)
        ]);
    }
    public function customDomainCancel(Payment $payment, Request $request): View
    {
        $url = request()->getHttpHost();
        $agency = Agency::where('custom_domain',"https://$url")->first();
        $domain = $agency->domain;
        $checkoutURI = route('trip.custom.detail', [
            'account' => $domain,
            'trip' => $payment->booking->user->seo->trip,
            'slug' => $payment->booking->trip->slug
        ]);

        $message = 'Something went wrong.';
        if ($payment->booking && $payment->booking->user->agency->domain !== $domain) {
            $message = 'Your are not allowed to cancel this payment';
        } elseif ($this->paymentService->cancelPayment($payment)) {
            $message = 'Your payment has been cancelled';
        }

        return view('frontend.payment.cancel', [
            'payment' => $payment,
            'message' => $message,
            'checkout' => $checkoutURI,
            'home' => $this->useAgencyHomePage($domain)
        ]);
    }

    public function success(Request $request, string $domain, Payment $payment): View|RedirectResponse
    {
        $paymentDetail = $this->paymentService->success($request->toArray(), $payment);

        if (!$paymentDetail) {
            return redirect()->to(route('payments.fail', ['account' => $domain]));
        }

        $agency = Agency::where('domain', $domain)->first();

        $booking = Booking::with(['travellers', 'bookkeepings' => fn($query) => $query->with('accountable')])
            ->where('user_id', $agency->user_id)
            ->where('id', $paymentDetail->booking_id)
            ->first();

        $travellerSumAmount = 0;
        $extraServiceSumAmount = 0;
        $booking->bookkeepings->each(function (Bookkeeping $b) use (&$travellerSumAmount, &$extraServiceSumAmount) {
            if ($b->accountable_type === TripPriceCategory::class) {
                $travellerSumAmount += $b->quantity * $b->base_price;
            }

            if ($b->accountable_type === ExtraServiceItem::class) {
                $extraServiceSumAmount +=  $b->quantity * $b->base_price;
            }
        });

        $trip = Trip::where('id', $booking->trip_id)
            ->where('user_id', $booking->user_id)
            ->first(['duration_type', 'duration_value_day', 'name']);

        $endsOn = Carbon::parse($booking->starts_at);

        if (strtolower($trip->duration_type) === 'day') {
            $endsOn->addDays($trip->duration_value_day - 1);
        } else {
            $endsOn->addHours($trip->duration_value_day - 1);
        }

        if (!$booking) {
            return redirect()->to(route('payments.fail', ['account' => $domain]));
        }

        $paymentProcessor = PaymentGateway::where('id', $paymentDetail->payment_gateway_id)->first('name');

        $currency = $agency->currency;

        if ($paymentDetail) {
            // Notification::send(
            //     $agency->user,
            //     new AdminBookingDetails(
            //         $paymentDetail,
            //         $booking,
            //         $paymentProcessor->name,
            //         $endsOn,
            //         $trip,
            //         $travellerSumAmount,
            //         $extraServiceSumAmount,
            //         $currency
            //     )
            // );
            // Notification::route('mail', $booking->travellers->first()->email)
            //     ->notify(
            //         new ClientBookingDetails(
            //             $booking->travellers->first()->full_name,
            //             $paymentDetail,
            //             $booking,
            //             $paymentProcessor->name,
            //             $endsOn,
            //             $trip,
            //             $travellerSumAmount,
            //             $extraServiceSumAmount,
            //             $currency
            //         )
            //     );
            ProcessSequenceEntriesJob::dispatch($booking->id, Booking::class, $agency->user_id, $booking->travellers->first()->full_name, $booking->travellers->first()->email, $paymentProcessor->name,$booking->starts_at, $endsOn, $trip->toArray(), $travellerSumAmount, $extraServiceSumAmount, $currency);
            return view('frontend.payment.success', [
                'payment' => $paymentDetail,
                'booking' => $booking,
                'paymentProcessor' => $paymentProcessor->name,
                'endsOn' => $endsOn,
                'trip' => $trip,
                'travellerSum' => $travellerSumAmount,
                'extraServiceSum' => $extraServiceSumAmount,
                'currency' => $currency,
            ]);
        }
        return redirect()->to(route('payments.fail', ['account' => $domain]));
    }

    public function customDomainSuccess(Request $request, Payment $payment): View|RedirectResponse
    {
        $url = request()->getHttpHost();
        $agency = Agency::where('custom_domain',"https://$url")->first();
        $domain = $agency->domain;
        $paymentDetail = $this->paymentService->success($request->toArray(), $payment);

        if (!$paymentDetail) {
            return redirect()->to(route('payments.custom.fail', ['account' => $domain]));
        }

        $agency = Agency::where('domain', $domain)->first();

        $booking = Booking::with(['travellers', 'bookkeepings' => fn($query) => $query->with('accountable')])
            ->where('user_id', $agency->user_id)
            ->where('id', $paymentDetail->booking_id)
            ->first();

        $travellerSumAmount = 0;
        $extraServiceSumAmount = 0;
        $booking->bookkeepings->each(function (Bookkeeping $b) use (&$travellerSumAmount, &$extraServiceSumAmount) {
            if ($b->accountable_type === TripPriceCategory::class) {
                $travellerSumAmount += $b->quantity * $b->base_price;
            }

            if ($b->accountable_type === ExtraServiceItem::class) {
                $extraServiceSumAmount +=  $b->quantity * $b->base_price;
            }
        });

        $trip = Trip::where('id', $booking->trip_id)
            ->where('user_id', $booking->user_id)
            ->first(['duration_type', 'duration_value_day', 'name']);

        $endsOn = Carbon::parse($booking->starts_at);

        if (strtolower($trip->duration_type) === 'day') {
            $endsOn->addDays($trip->duration_value_day - 1);
        } else {
            $endsOn->addHours($trip->duration_value_day - 1);
        }

        if (!$booking) {
            return redirect()->to(route('payments.custom.fail', ['account' => $domain]));
        }

        $paymentProcessor = PaymentGateway::where('id', $paymentDetail->payment_gateway_id)->first('name');

        $currency = $agency->currency;

        if ($paymentDetail) {
            Notification::send(
                $agency->user,
                new AdminBookingDetails(
                    $paymentDetail,
                    $booking,
                    $paymentProcessor->name,
                    $endsOn,
                    $trip,
                    $travellerSumAmount,
                    $extraServiceSumAmount,
                    $currency
                )
            );
            Notification::route('mail', $booking->travellers->first()->email)
                ->notify(
                    new ClientBookingDetails(
                        $booking->travellers->first()->full_name,
                        $paymentDetail,
                        $booking,
                        $paymentProcessor->name,
                        $endsOn,
                        $trip,
                        $travellerSumAmount,
                        $extraServiceSumAmount,
                        $currency
                    )
                );
            return view('frontend.payment.success', [
                'payment' => $paymentDetail,
                'booking' => $booking,
                'paymentProcessor' => $paymentProcessor->name,
                'endsOn' => $endsOn,
                'trip' => $trip,
                'travellerSum' => $travellerSumAmount,
                'extraServiceSum' => $extraServiceSumAmount,
                'currency' => $currency,
            ]);
        }
        return redirect()->to(route('payments.custom.fail', ['account' => $domain]));
    }
}
