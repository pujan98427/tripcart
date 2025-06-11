<?php

declare(strict_types=1);

namespace App\Services\PaymentGateway\HBL;

use Carbon\Carbon;
use App\Services\PaymentGateway\HBL\ActionRequest;
use App\Services\PaymentGateway\HBL\SecurityData;
use Exception;

class Payment extends ActionRequest
{
    public function ExecutePaymentNow($officeId, $merchantSigningPrivateKey, $merchantDecryptionPrivateKey, $pacoSigningPublicKey, $pacoEncryptionPublicKey, $curr, $amt, $success_url, $failed_url, $cancel_url, $backend_url, $description): string
    {
        set_time_limit(60);
        try {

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
                "productDescription" => strlen($description) > 45 ? substr($description, 0, 45) . '...' : $description,
                "paymentType" => 'CC',
                "paymentCategory" => 'ECOM',
                "mcpFlag" => 'N',
                'request3dsFlag'=> config('travel-sass.himalayan_bank_checkout_url') === 'https://core.demo-paco.2c2p.com/' ? 'N' : 'Y',
                "transactionAmount" => [
                    "amountText" => str_pad((string)(($amt == null ? 0 : $amt) * 100), 12, "0", STR_PAD_LEFT),
                    "currencyCode" => $curr,
                    "decimalPlaces" => 2,
                    "amount" => $amt
                ],
                "notificationURLs" => [
                    "confirmationURL" => $success_url,
                    "failedURL" => $cancel_url,
                    "cancellationURL" => $cancel_url,
                    "backendURL" => $backend_url
                ],
            ];


            $payload = [
                "request" => $request,
                "iss" => SecurityData::$AccessToken,
                "aud" => 'PacoAudience',
                "CompanyApiKey" => SecurityData::$AccessToken,
                "iat" => $now->unix(),
                "nbf" => $now->unix(),
                "exp" => $now->addHour()->unix(),
            ];


            $stringPayload = json_encode($payload);
            $signingKey = $this->GetPrivateKey($merchantSigningPrivateKey);
            $encryptingKey = $this->GetPublicKey($pacoEncryptionPublicKey);

            $body = $this->EncryptPayload($stringPayload, $signingKey, $encryptingKey);

            //third-party http client https://github.com/guzzle/guzzle

            $response = $this->client->post('api/1.0/Payment/prePaymentUi', [
                'headers' => [
                    'Accept' => 'application/jose',
                    'CompanyApiKey' => SecurityData::$AccessToken,
                    'Content-Type' => 'application/jose; charset=utf-8',
                ],
                'body' => $body,
            ]);

            $responseContent = $response->getBody()->getContents();
            $decryptingKey = $this->GetPrivateKey($merchantDecryptionPrivateKey);
            $signatureVerificationKey = $this->GetPublicKey($pacoSigningPublicKey);

            return $this->DecryptToken($responseContent, $decryptingKey, $signatureVerificationKey);
        } catch (\Throwable $th) {
            throw $th;
        }
    }
}
