<?php

declare(strict_types=1);

namespace App\CustomPayments;

use App\Enums\PaymentGatewayType;
use App\Enums\PaymentStatusType;
use App\Models\CustomPayment\CustomPayment as PaymentModel;
use App\Services\CustomBooking\BookingService;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class Getnet extends Payment
{
    protected string $url;

    public function processPayment(): string
    {
        $this->url = env('GETNET_CHECKOUT_URL') ?? 'https://checkout.test.getnet.cl/api/session';
        $this->setConfig();
        $payment = $this->createPayment(PaymentStatusType::STARTED);
        $redirectUrls = $this->getPaymentUrls($payment);
        $amount = (int) $this->booking->amount;
        $currency = BookingService::getCurrencyCode($this->booking, true);
        $description = $this->booking->booking ? $this->booking->booking->title : $this->booking->invoice->title;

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
                    "reference"   => "sdb-" . uniqid(),
                    "description" => strlen($description) > 45 ? substr($description, 0, 45) . '...' : $description,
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

            $response = Http::withHeaders([
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ])->post($this->url, $payload);

            $responseData = $response->json();

            if ($response->successful()) {
                Session::put('custom_getnet_cred_id_' . $payment->id, [
                    'login' => $this->config['login'],
                    'secret' => $this->config['secret'],
                    'nonce' => $nonce,
                    'seed' => $seed,
                    'tranKey' => $tranKey,
                    'request_id' => $responseData['requestId'],
                ]);
                return $responseData['processUrl'];
            } else {
                Log::error("Response not successful, response: " . json_encode($responseData));
                return $redirectUrls['fail_url'];
            }
        } catch (\Exception $e) {
            Log::error($e->getMessage());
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
        $sessionKey = 'custom_getnet_cred_id_' . $payment->id;
        $sessionData = Session::get($sessionKey);

        if (!$sessionData) {
            Log::warning("Getnet session data missing for payment ID: {$payment->id}");
            return null;
        }

        Session::forget($sessionKey);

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
            $payment->fill(['status' => $newStatus])->save();

            if($isApproved) {
                parent::incrementBookingCounter($payment);
            }
        } catch (Exception $e) {
            Log::error("Getnet session check failed for payment ID {$payment->id}: {$e->getMessage()}");
        }
        return $payment->refresh();
    }

    private function getPaymentUrls($payment): array
    {
        return [
            'success_url' => secureURL(route('payments.custom.success', ['payment_code' => $payment->payment_code, 'payment_flag' => $payment->payment_flag])),
            'fail_url' => secureURL(route('payments.custom.cancel', ['payment_code' => $payment->payment_code, 'payment_flag' => $payment->payment_flag])),
        ];
    }
}
