<?php

declare(strict_types=1);

namespace App\Http\Controllers\Frontend;

use App\Constants\OnlinePaymentGateways;
use App\Enums\PaymentGatewayType;
use App\Http\Controllers\Controller;
use App\Http\Resources\Email\EmailSequenceGlobalResource;
use App\Jobs\Email\ProcessSequenceEntriesJob;
use App\Jobs\NabilLog;
use App\Models\Booking;
use App\Models\Bookkeeping;
use App\Models\Client\ClientUser;
use App\Models\Coupon;
use App\Models\CouponUseLog;
use App\Models\EmailIntegration;
use Illuminate\Support\Facades\Config;
use App\Models\ExtraServiceItem;
use App\Models\Payment;
use App\Models\PaymentGateway;
use App\Models\PaymentLabel;
use App\Models\Trip;
use App\Models\TripPriceCategory;
use App\Models\TripRoomSetting;
// use App\Notifications\Client\AccountCreationNotification;
use App\Mail\AccountCreationNotification;
use App\Models\EmailSequenceGlobal;
use App\Notifications\Client\DuePayment;
use App\Observers\BookingObserver;
use App\Observers\PaymentObserver;
use App\Services\Booking\BookingService;
use App\Services\Email\AccountEmailTemplateFormattingService;
use App\Services\Payment\PaymentService;
use App\Services\UserPaymentGatewayCredential\UserPaymentGatewayCredentialService;
use App\Traits\AgencyHomePage;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Illuminate\Support\Str;
use Illuminate\Mail\Mailer;
use Symfony\Component\Mailer\Transport\Smtp\EsmtpTransport;
class PaymentController extends Controller
{
    use AgencyHomePage;

    public function __construct(
        private readonly PaymentService $paymentService,
        private readonly UserPaymentGatewayCredentialService $credentialService
    ) {}

    public function fail(Booking $booking = null): View
    {
        $navigations = agency()->navigationMenuProvider();
        if ($booking) {
            $booking->travellers()->delete();
            $booking->bookkeepings()->delete();
            $booking->delete();
        }
        return view('frontend.payment.fail', ['home' => route('agency.home'), 'navigations' => $navigations]);
    }

    public function cancel(Request $request, $paymentId): View
    {
        $paymentId = $this->decodePaymentId($paymentId);
        $payment = Payment::with('booking')->where('id', $paymentId)->firstOrFail();

        if ($payment->paymentGateway->type->value == PaymentGatewayType::NABIL_BANK->value) {
            //Log the response
            NabilLog::dispatch("Payment Response xmlout for order id: {$request['orderId']}\n{$request['xmlmsg']}");
        }
        $domain = agencyDomain();
        $checkoutURI = route('trip.detail', [
            'trip' => $payment->booking->user->seo->trip,
            'slug' => $payment->booking->trip->slug
        ]);

        // Linking to the client dashboard's specific booking
        if ($payment && $payment->is_due_payment) {
            $checkoutURI = secureURL(route('client.dashboard') . "/?booking={$payment->booking->slug}");
        }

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
        $paymentId = $this->decodePaymentId($paymentId);
        $payment = Payment::with('booking.trip')->where('id', $paymentId)->firstOrFail();
        $paymentDetail = $this->paymentService->success($request->toArray(), $payment);

        if (!$paymentDetail && isset($payment->booking->trip->slug)) {
            return redirect(route('trip.detail', $payment->booking->trip->slug));
        }

        //        if payment is due payment, then update the booking as paid and redirect to client dashboard
        if ($paymentDetail && $paymentDetail->is_due_payment) {
            return $this->handleDuePaymentSuccess($paymentDetail);
        }

        // update CouponUseLog status
        if ($paymentDetail) {
            $couponLog = CouponUseLog::where('booking_id', $paymentDetail->booking_id)->first();
            if ($couponLog) {
                $couponLog->is_used = true;
                $couponLog->save();

                $coupon = Coupon::find($couponLog->coupon_id);
                if ($coupon) {
                    $coupon->increment('usage_count');
                }
            }
        }

        $agency = agency();
        $booking = Booking::with(['trip', 'travellers.category', 'bookingDate', 'bookkeepings' => fn($query) => $query->with('accountable')])
            ->where('id', $paymentDetail->booking_id)
            ->first();
        try {
            if (!$paymentDetail) {
                return redirect()->to(route('payments.fail'));
            }
            $bankDetails = null;
            if ($paymentDetail->paymentGateway->name == 'Bank Transfer') {
                $paymentGateways = $this->credentialService->getPaymentGateways();
                $paymentGateway = $paymentGateways->where('type', PaymentGatewayType::BANK_TRANSFER->value)->first();
                if ($paymentGateway) {
                    $credential_data = $paymentGateway->userCredentials->first();
                    $bankDetails = $credential_data && $credential_data->value ? $credential_data->value : '';
                }
            }

            // if payment is PayPal or Stripe or Nabil Bank and deposit amount is 0(means full payment), then update the booking as paid
            $paymentGatewayType = $paymentDetail->paymentGateway->type;

            if (in_array($paymentGatewayType->value, OnlinePaymentGateways::ALL_GATEWAYS)) {
                $booking->paid_amount = $booking->deposit_amount;
                if ($booking->deposit_amount == 0) {
                    $booking->paid_amount = $booking->amount;
                    $booking->is_payment_settled = 1;
                }
                $booking->save();
            }

            $travellerSumAmount = 0;
            $extraServiceSumAmount = 0;
            $bookingFeeAmount = 0;
            $showBookingFee = false;
            $bookingFeeLabel = null;
            $bookingFeeTooltip = null;
            $tripRoomSumAmount = 0;
            $insuranceAmount = $booking->bookingInsurance?->insurance_price ?? 0;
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

//            $trip = Trip::where('id', $booking->trip_id)->first(['duration_type', 'duration_value_day', 'name', 'type', 'hours', 'minutes', 'created_at']);
            $trip = Trip::select('type', 'duration_type', 'duration_value_day', 'name', 'hours', 'minutes', 'created_at')
                ->where('id', $booking->trip_id)
                ->first();

            $bookingFee = $agency->bookingfee;
            if ($bookingFee && $bookingFee->show_booking_fee == true) {
                $showBookingFee = true;
                $bookingFeeLabel = $bookingFee->booking_fee_label;
                $bookingFeeAmount = ceil((int)$booking->booking_fee);
                $bookingFeeTooltip = $bookingFee->booking_fee_tooltip;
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

            $paymentProcessor = PaymentGateway::where('id', $paymentDetail->payment_gateway_id)->select('name', 'id')->first();
            $paymentLabelData = PaymentLabel::where('payment_gateway_id', $paymentProcessor->id)->where('agency_id', $agency->id)->first();
            if ($paymentLabelData) {
                $paymentLabel = $paymentLabelData->payment_label;
            } else {
                $paymentLabel = $paymentProcessor->name;
            }
            $currency = $agency->currency;
            $navigations = $agency->navigationMenuProvider();

            if ($paymentDetail) {
                ProcessSequenceEntriesJob::dispatch($booking->id, Booking::class, $agency->user_id, $booking->travellers->first()->full_name, $booking->travellers->first()->email, $paymentLabel, $booking->starts_at, $endsOn, $trip->toArray(), $travellerSumAmount, $extraServiceSumAmount, $tripRoomSumAmount, $insuranceAmount, $currency, $agency);

                // Updating the booked seats count of the trip for specific date
                if ($booking->is_payment_settled || $booking->paid_amount > 0) {
                    $isSameTransaction = DB::table('trip_booking_status')->where('last_transaction', sha1($booking->slug))->first();
                    if (!$isSameTransaction) {
                        BookingService::bookingCount($booking);
                        
                        $payment = $payment->refresh();
                        $paymentObserver = new PaymentObserver();
                        $booking = $booking->refresh();
                        $bookingObserver = new BookingObserver();

                        $isRecentlyCreated = $payment->created_at && $payment->updated_at && $payment->created_at->diffInSeconds($payment->updated_at) < 40;
                        $isBookingCreated = $booking->created_at && $booking->updated_at && $booking->created_at->diffInSeconds($booking->updated_at) < 40;
                        
                        if ($isBookingCreated) {
                            $bookingObserver->created($booking);
                        }
                        if ($isRecentlyCreated) {
                            $paymentObserver->created($payment);
                        }

                        if ($booking->is_payment_settled) {
                            $paymentObserver->completed($payment);
                        }
                        if (!$isBookingCreated) {
                            $bookingObserver->updated($booking);
                        }
                    }
                }
                $this->makeClientUser($booking);
                return view('frontend.payment.success', [
                    'payment'          => $paymentDetail,
                    'booking'          => $booking,
                    'paymentProcessor' => $paymentLabel,
                    'endsOn'           => $endsOn,
                    'trip'             => $trip,
                    'travellerSum'     => $travellerSumAmount,
                    'extraServiceSum'  => $extraServiceSumAmount,
                    'showBookingFee'   => $showBookingFee,
                    'bookingFeeLabel'  => $bookingFeeLabel,
                    'bookingFeeAmount' => $bookingFeeAmount,
                    'bookingFeeTooltip' => $bookingFeeTooltip,
                    'tripRoomPrice'    => $tripRoomSumAmount,
                    'insurancePrice'    => $insuranceAmount,
                    'currency'         => $currency,
                    'navigations'      => $navigations,
                    'bankDetails'      => $bankDetails,
                    'customerNote'     => $booking->customer_note
                ]);
            }
            return redirect()->to(route('payments.fail'));
        } catch (\Exception $e) {
            Log::error("Error in success page", ['error' => $e->getMessage()]);
            return redirect()->to(route('payments.fail', ['booking' => $booking]));
        }
    }

    private function makeClientUser($booking = [])
    {
        try {
            if ($booking) {
                $agency = $booking->agency;
                $traveler = $booking->travellers->first();
                $clientUser = ClientUser::where(['agency_id' => $agency->id, 'email' => $traveler->email])->first();
                if (!$clientUser) {
                    $slug = sha1(Str::beforeLast($traveler->email, '@') . "-$agency->id");
                    $user = ClientUser::create(['agency_id' => $agency->id, 'name' => $traveler->full_name, 'email' => $traveler->email, 'slug' => $slug, 'phone' => $traveler->phone, 'is_active' => false]);
                    $userIntegration = EmailIntegration::select([
                        'integration_type', 'sender_name', 'sender_email'
                    ])->where('agency_id', $agency->id)->first();
                    if ($userIntegration) {
                        $sender_information['sender_name']    = $userIntegration->sender_name;
                        if ($userIntegration && $userIntegration->integration_type == 'other') {
                            $smtpConfig                           = $agency->smtp;
                            $sender_information['sender_address'] = $userIntegration->sender_email;
                            $encryption = strtolower($smtpConfig->encryption ?? '');
                            $isSsl = $encryption === 'ssl';
                            $port = isset($mail_config['port']) ? intval($mail_config['port']) : ($isSsl ? 465 : 587);

                            $smtpTransport = new EsmtpTransport(
                                $smtpConfig->host,
                                $port,
                                $isSsl
                            );
                            $smtpTransport->setUsername($smtpConfig->username);
                            $smtpTransport->setPassword($smtpConfig->password);
                        } else {
                            // throw new \Exception("Other smtp integration not found");
                            $mail_config = config('travel-sass.secondary_smtp_config');
                            $sender_information['sender_address'] = $mail_config['from_address'];
                            $encryption = strtolower($mail_config['encryption'] ?? '');
                            $isSsl = $encryption === 'ssl';
                            $port = isset($mail_config['port']) ? intval($mail_config['port']) : ($isSsl ? 465 : 587);
                            $smtpTransport = new EsmtpTransport(
                                $mail_config['host'],
                                $port,
                                $isSsl
                            );
                            $smtpTransport->setUsername($mail_config['username']);
                            $smtpTransport->setPassword($mail_config['password']);

                        }
                    }
                    $emailService = new AccountEmailTemplateFormattingService();
                    $emailTemplate = $emailService->getTemplate('new-account', (string)$agency->id);
                    // if ($emailTemplate) {
                        $url = route('client.verify.email',$user->slug);
                        $formatedTemplate = $emailService->replaceEmailKeyWords($emailTemplate, $user, $url);

                    $mailer = new Mailer(
                        'dynamic_smtp',
                        app('view'),
                        $smtpTransport,
                        app('events')
                    );
                    $email_header_footer_setting = [
                        'header_image'     => null,
                        'header_text'      => $agency->title,
                        'footer_note'      => null,
                        'redirection_link' => domainToFullURL($agency->custom_domain ?? $agency->sub_domain),
                    ];
                    $globalEmailSequence = null;

                    if ($emailSequenceGlobal = EmailSequenceGlobal::where('agency_id', $agency->id)->with('galleries')->first()) {
                        $globalEmailSequence = new EmailSequenceGlobalResource($emailSequenceGlobal);
                        $globalEmailSequence = $globalEmailSequence->resolve();
                    }
                    $headerImage = $globalEmailSequence ? $globalEmailSequence['image'] : null;
                    $footerNote  = $globalEmailSequence ? $globalEmailSequence['footer_note'] : $agency->title;

                    $email_header_footer_setting = [
                        'header_image'     => $headerImage,
                        'header_text'      => $agency->title,
                        'footer_note'      => $footerNote,
                        'redirection_link' => domainToFullURL($agency->custom_domain ?? $agency->sub_domain),
                    ];
                    $sender_information['to_email'] = $user->email;
                    $sender_information['user_name'] = $userIntegration->sender_name;
                    $sender_information['from_email'] = $userIntegration->sender_email;
                    $mailer->to($user)->send(new AccountCreationNotification($booking->agency, $sender_information, $formatedTemplate, $email_header_footer_setting));
                }
            }
        } catch (\Exception $e) {
            Log::error('Client User :: ', ['error' => $e]);
            return null;
        }
    }


    private function decodePaymentId($paymentId)
    {
        try {
            if ((int)base64_decode($paymentId, true)) {
                $id = (int)base64_decode($paymentId, true);
            } else {
                $id = decrypt($paymentId);
            }
            return $id;
        } catch (\Exception $e) {
            Log::error('Error decoding payment id', ['error' => $e->getMessage()]);
            return null;
        }
    }

    /**
     * @param  Payment  $paymentDetail
     * @return View
     */
    private function handleDuePaymentSuccess(Payment $payment): View
    {
        $booking = $payment->booking;
        //            remove paying_due_amount flag
        unset($booking->paying_due_amount);
        $booking->update(['is_payment_settled' => 1, 'paid_amount' => $booking->amount]);
        $agency = agency();
        $currency = $agency->currency;
        $paymentProcessor = PaymentGateway::where('id', $payment->payment_gateway_id)->select('name', 'id')->first();
        $paymentLabelData = PaymentLabel::where('payment_gateway_id', $paymentProcessor->id)->where('agency_id', $agency->id)->first();
        if ($paymentLabelData) {
            $paymentLabel = $paymentLabelData->payment_label;
        } else {
            $paymentLabel = $paymentProcessor->name;
        }
        $trip = $booking->trip;

        $endsOn = Carbon::parse($booking->starts_at);

        if (strtolower($trip->duration_type) === 'day') {
            $endsOn->addDays($trip->duration_value_day - 1);
        } else {
            $endsOn->addHours($trip->duration_value_day - 1);
        }

        //        fire DuePayment notification$notificationData = [
        $notificationData = [
            $booking->leadTraveller->full_name,
            $payment,
            $booking,
            $paymentLabel,
            $endsOn,
            $trip,
            $currency
        ];

        $booking->leadTraveller->notify(new DuePayment(...$notificationData));
        $booking->agency->user->notify(new DuePayment(...array_merge($notificationData, ['admin'])));
        $bookingObserver = new BookingObserver();
        $bookingObserver->updated($booking->refresh());
        $paymentObserver = new PaymentObserver();
        $paymentObserver->completed($payment->refresh());
        return view('client.payment.success', ['payment' => $payment, 'booking' => $booking, 'currency' => $currency, 'paymentLabel' => $paymentLabel, 'trip' => $trip, 'endsOn' => $endsOn]);
    }
}
