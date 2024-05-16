<?php

declare(strict_types=1);

namespace App\Payments;

use App\Enums\PaymentGatewayType;
use App\Enums\PaymentStatusType;
use App\Exceptions\PaymentException;
use App\Models\Agency;
use App\Models\Booking;
use App\Models\Payment as PaymentModel;
use Exception;
use Illuminate\Support\Facades\Route;

class BookNowAndPayLater extends Payment
{
    protected Booking $booking;

    public function processPayment(): string
    {
        try {
            if (Route::current()->parameter('account')) {
                $subdomain = Route::current()->parameter('account');
            }else{
                $url = request()->getHttpHost();
                $agency = Agency::where('custom_domain',"https://$url")->first();
                $subdomain = $agency->domain;
            }
            $paymentGateway = $this->paymentGatewayRepository->firstOrFail(
                PaymentGatewayType::BOOK_NOW_AND_PAY_LATER->value
            );
            $paymentData = [
                'payment_gateway_id' => $paymentGateway->id,
                'booking_id' => $this->booking->id,
                'status' => PaymentStatusType::COMPLETED
            ];

            $payment = $this->paymentRepository->create($paymentData);
            if (Route::current()->parameter('account')) {
                return route('payments.success', ['account' => $subdomain, 'paymentId' => encrypt($payment->id)]);
            }else{
                return route('payments.custom.success', ['account' => $subdomain, 'paymentId' => encrypt($payment->id)]);
            }
        } catch (Exception $exception) {
            throw new PaymentException($exception->getMessage());
        }
    }

    public function success(array $request, PaymentModel $payment): PaymentModel|null
    {
        return $payment;
    }

    public function setConfig(): void
    {
    }

    public function setBooking(Booking $booking): void
    {
        $this->booking = $booking;
    }
}
