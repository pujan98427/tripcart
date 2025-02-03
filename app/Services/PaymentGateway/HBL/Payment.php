<?php

declare(strict_types=1);

namespace App\Services\PaymentGateway\HBL;

use Carbon\Carbon;
use App\Services\PaymentGateway\HBL\ActionRequest;
use App\Services\PaymentGateway\HBL\SecurityData;
use Exception;

class Payment extends ActionRequest
{
    public function ExecutePaymentNow($officeId, $merchantSigningPrivateKey, $merchantDecryptionPrivateKey, $pacoSigningPublicKey, $pacoEncryptionPublicKey, $curr, $amt, $success_url, $failed_url, $cancel_url, $backend_url): string
    {
        set_time_limit(60);
        try {

            \Log::info('HBL Payment Gateway Entry');
            $now = Carbon::now();
            $orderNo = $now->getPreciseTimestamp(3);

            $request = [
                "apiRequest" => [
                    "requestMessageID" => $this->Guid(),
                    "requestDateTime" => $now->utc()->format('Y-m-d\TH:i:s.v\Z'),
                    "language" => "en-US",
                ],
                "officeId" => $officeId,
                "orderNo" => $orderNo,
                "productDescription" => "Booking",
                "paymentType" => "CC",
                "paymentCategory" => "ECOM",
                "mcpFlag" => "N",
                "transactionAmount" => [
                    "amountText" => str_pad((string)(($amt == null ? 0 : $amt) * 100), 12, "0", STR_PAD_LEFT),
                    "currencyCode" => $curr,
                    "decimalPlaces" => 2,
                    "amount" => $amt
                ],
                "notificationURLs" => [
                    "confirmationURL" => $success_url,
                    "failedURL" => $failed_url,
                    "cancellationURL" => $cancel_url,
                    "backendURL" => $backend_url
                ],
                "customFieldList" => [
                    [
                        "fieldName" => "TestField",
                        "fieldValue" => "This is test"
                    ]
                ]
            ];

            $payload = [
                "request" => $request,
                "iss" => SecurityData::$AccessToken,
                "aud" => "PacoAudience",
                "CompanyApiKey" => SecurityData::$AccessToken,
                "iat" => $now->unix(),
                "nbf" => $now->unix(),
                "exp" => $now->addHour()->unix(),
            ];

            $stringPayload = json_encode($payload);
            \Log::info('Initiate getting keys');
            $signingKey = $this->GetPrivateKey($merchantSigningPrivateKey);
            $encryptingKey = $this->GetPublicKey($pacoEncryptionPublicKey);

            \Log::info("Initiate payload encryption");
            $body = $this->EncryptPayload($stringPayload, $signingKey, $encryptingKey);

            \Log::info('Payload encryption completed');
            //third-party http client https://github.com/guzzle/guzzle

            $response = $this->client->post('api/1.0/Payment/prePaymentUi', [
                'headers' => [
                    'Accept' => 'application/jose',
                    'CompanyApiKey' => SecurityData::$AccessToken,
                    'Content-Type' => 'application/jose; charset=utf-8',
                ],
                'body' => $body,
            ]);

            \Log::info('Response received successfully');
            $responseContent = $response->getBody()->getContents();
            \Log::info('Response body received successfully');
            $decryptingKey = $this->GetPrivateKey($merchantDecryptionPrivateKey);
            $signatureVerificationKey = $this->GetPublicKey($pacoSigningPublicKey);
            \Log::info('Received keys for decryption');

            return $this->DecryptToken($responseContent, $decryptingKey, $signatureVerificationKey);
        } catch (Exception $e) {
            \Log::info($e->getMessage());
            return $e->getMessage();
        }
    }
}
