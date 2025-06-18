<?php

declare(strict_types=1);

namespace App\Payments;

use App\Enums\PaymentGatewayType;
use App\Enums\PaymentStatusType;
use App\Models\Payment as PaymentModel;
use App\Services\Booking\BookingService;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class Getnet extends Payment
{
    protected string $url;

    public function processPayment(): string
    {
        $this->url = env('GETNET_CHECKOUT_URL') ?? 'https://checkout.test.getnet.cl/api/session';
        $this->setConfig();
        $payment = $this->createPayment(PaymentStatusType::STARTED);
        $redirectUrls = $this->getPaymentUrls($payment->id);
        $amount = (int) $this->getPaymentAmount();
        $currency = BookingService::getCurrencyCode($this->booking, true);

        // Payment Gateway Credentials
        $nonceRaw = Str::random(16);
        $nonce = base64_encode($nonceRaw);
        $seed = Carbon::now()->toIso8601String();
        $tranKey = base64_encode(hash('sha256', $nonceRaw . $seed . $this->config['secret'], true));

        try {
            $payload = [
                "auth" => [
                    "login"   => $this->config['login'],
                    "tranKey" => $tranKey,
                    "nonce"   => $nonce,
                    "seed"    => $seed,
                ],
                "locale" => "en_US",
                "payment" => [
                    "reference"   => "sdb-".uniqid(),
                    "description" => strlen($this->booking->trip->name) > 45 ? substr($this->booking->trip->name, 0, 45) . '...' : $this->booking->trip->name,
                    "amount" => [
                        "currency" => $currency,
                        "total"    => $amount,
                    ],
                ],
                "expiration" => Carbon::now()->addMinutes(15)->toIso8601String(),
                "ipAddress"  => request()->ip(),
                "returnUrl"  => $redirectUrls['success_url'],
                "cancelUrl"  => $redirectUrls['fail_url'],
                "userAgent"  => request()->userAgent(),
            ];

            \Log::info("Payload created");
            
            $response = Http::withHeaders([
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ])->post($this->url, $payload);

            \Log::info("Response received");
    
            $responseData = $response->json();

            \Log::info("Response json created");


            \Log::info("Response data: " . json_encode($responseData));
            if ($response->successful()) {
                \Log::info("Response successful");
                Session::put('getnet_cred_id_' . $payment->id, [
                    'login' => $this->config['login'],
                    'secret' => $this->config['secret'],
                    'nonce' => $nonce,
                    'seed' => $seed,
                    'tranKey' => $tranKey,
                    'request_id' => $responseData['requestId'],
                ]);
                \Log::info("Session data stored");
                return $responseData['processUrl'];
            } else {
                return $redirectUrls['fail_url'];
            }
        } catch (\Exception $e) {
            \Log::error($e->getMessage());
            return $redirectUrls['fail_url'];
        }
    }

    public function setConfig(): void
    {
        $this->setPaymentGatewayType(PaymentGatewayType::GETNET);
        $userCredentials = $this->getUserCredentials();
        $this->config = [
            'login' => $userCredentials['login'],
            'secret' => $userCredentials['secret'],
        ];
    }

    public function success(array $request, PaymentModel $payment): PaymentModel|null
    {
        $sessionKey = 'getnet_cred_id_' . $payment->id;
        $sessionData = Session::get($sessionKey);

        if (!$sessionData) {
            \Log::warning("Getnet session data missing for payment ID: {$payment->id}");
            return null;
        }

        $this->url = env('GETNET_CHECKOUT_URL') ?: 'https://checkout.test.getnet.cl/api/session/' . $sessionData['request_id'];

        $authPayload = [
            'auth' => [
                'login'   => $sessionData['login'],
                'tranKey' => $sessionData['tranKey'],
                'nonce'   => $sessionData['nonce'],
                'seed'    => $sessionData['seed'],
            ],
        ];
        try {

            $response = Http::withHeaders([
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ])->post($this->url, $authPayload);
            
            $responseData = $response->json();
            $status      = data_get($responseData, 'status.status');
            $reason      = data_get($responseData, 'status.reason');
            $isApproved  = $status === 'APPROVED' && $reason === '00';

            $newStatus = $isApproved ? PaymentStatusType::COMPLETED : PaymentStatusType::PENDING;
            $this->paymentRepository->updateStatus($payment, $newStatus, $this->booking->user_id);
        } catch (Exception $e){
            \Log::error("Getnet session check failed for payment ID {$payment->id}: {$e->getMessage()}");
        }
        return $payment;
    }

    private function getPaymentUrls($orderId): array
    {
        $encryptedOrderId = encrypt($orderId);
        return [
            'success_url' => secureURL(route('payments.success', ['paymentId' => $encryptedOrderId])),
            'fail_url' => secureURL(route('payments.cancel', ['paymentId' => $encryptedOrderId])),
        ];
    }
}
