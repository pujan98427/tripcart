<?php

declare(strict_types = 1);

namespace App\Services\PaymentGateway;

use App\Mail\RequestPaymentGateway;
use App\Repositories\PaymentGatewayRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class PaymentGatewayService
{
    public function __construct(private readonly PaymentGatewayRepository $paymentGatewayRepository)
    {
    }

    public function findAll(): Collection
    {
        return $this->paymentGatewayRepository->findAll();
    }

    public function sendRequestPaymentGatewayMail(array $request): bool
    {
        try {
            $request['agency'] = userAgency();
            foreach(['hello@raushanjaiswal.com','nabinjaiswal@gmail.com','support@tripcart.com'] as $recipient){
                Mail::to($recipient)->queue(new RequestPaymentGateway($request));
            }

            return true;
        } catch (\Exception $exception) {
            Log::channel('mail')->error($exception);

            return false;
        }
    }
    public function updateStatus($type){
        try {
            $paymentGateway =  $this->paymentGatewayRepository->paymentGatewayByType($type);
            if ($paymentGateway) {
                $paymentGateway->is_active = !$paymentGateway->is_active;
                $paymentGateway->save();
            }
            return $paymentGateway->refresh();
        } catch (\Exception $e) {
        }
    }
}
