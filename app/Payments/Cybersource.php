<?php

declare(strict_types=1);

namespace App\Payments;

use App\Enums\PaymentGatewayCredentialFieldKeyType;
use App\Enums\PaymentGatewayType;
use App\Enums\PaymentStatusType;
use App\Exceptions\PaymentException;
use App\Exceptions\UserPaymentCredentialNotFoundException;
use App\Models\Payment as PaymentModel;
use App\Repositories\PaymentGatewayRepository;
use App\Repositories\PaymentRepository;
use App\Services\Booking\BookingService;
use CyberSource\Api\PaymentsApi;
use CyberSource\ApiClient;
use CyberSource\Model\CreatePaymentRequest;
use CyberSource\Configuration;
use Exception;
use Illuminate\Support\Facades\Log;

class CyberSource extends Payment
{
    private $apiClient;

    public function __construct(
        PaymentGatewayRepository $paymentGatewayRepository,
        PaymentRepository $paymentRepository
    ) {
        // Initialize the parent class with required dependencies
        parent::__construct($paymentGatewayRepository, $paymentRepository);

        // Initialize CyberSource-specific configurations
        $this->apiClient = new Configuration();
    }

    public function processPayment(): string | int
    {
        $requestBody = '{
  "clientReferenceInformation": {
    "code": "TC50171_3"
  },
  "paymentInformation": {
    "card": {
      "number": "4111111111111111",
      "expirationMonth": "12",
      "expirationYear": "2031"
    }
  },
  "orderInformation": {
    "amountDetails": {
      "totalAmount": "102.21",
      "currency": "USD"
    },
    "billTo": {
      "firstName": "John",
      "lastName": "Doe",
      "address1": "1 Market St",
      "locality": "san francisco",
      "administrativeArea": "CA",
      "postalCode": "94105",
      "country": "US",
      "email": "test@cybs.com",
      "phoneNumber": "4158880000"
    }
  }
}';
        // $requestBody = json_encode([
        //     'clientReferenceInformation' => [
        //         'code' => 'TC50171_3'
        //     ],
        //     'paymentInformation' => [
        //         'card' => [
        //             'number' => '4111111111111111',
        //             'expirationMonth' => '12',
        //             'expirationYear' => '2031',
        //             'securityCode' => '123'
        //         ]
        //     ],
        //     'orderInformation' => [
        //         'amountDetails' => [
        //             'totalAmount' => '102.21',
        //             'currency' => 'USD'
        //         ],
        //         'billTo' => [
        //             'firstName' => 'John',
        //             'lastName' => 'Doe',
        //             'address1' => '1 Market St',
        //             'locality' => 'San Francisco',
        //             'administrativeArea' => 'CA',
        //             'postalCode' => '94105',
        //             'country' => 'US',
        //             'email' => 'test@cybs.com',
        //             'phoneNumber' => '4158880000'
        //         ]
        //     ]
        // ]);
        $hashedBody = hash('sha256', $requestBody, true);
        // dd($hashedBody);
        // Step 2: Base64 encode the hashed body
        $base64Digest = base64_encode($hashedBody);

        // Step 3: Format the Digest header as "SHA-256=<Base64_encoded_hash>"
        $digestHeader = 'SHA-256=' . $base64Digest;

        $signature = $this->generateSignature(
            "100710070000596",
            "64b546f7-a19a-4faa-b037-a48148bdc188",
            "xDw2jyrpXgaheP7BR60kxRkBCuzmNYZhYCEV/eWvLWw=",
            '(request-target): post /pts/v2/payments',
            'apitest.cybersource.com',
            $digestHeader,
            date('r')
        );
        dd($signature);

        // try {
        $this->setConfig();

        $orderAmount = $this->booking->deposit_amount ? $this->booking->deposit_amount : $this->booking->amount;
        // dd($orderAmount);
        $payment = $this->createPayment(PaymentStatusType::STARTED);
        // dd($payment);
        $currency = BookingService::getCurrencyCode($this->booking, false);

        $paymentRequest = new CreatePaymentRequest([
            'clientReferenceInformation' => [
                'code' => $this->booking->id // CHANGE THIS TO UNIQUE ORDER ID
            ],
            'processingInformation' => [
                'commerceIndicator' => 'internet',
            ],
            'paymentInformation' => [
                'card' => [
                    'number' => $this->booking->card_number ?? '4111111111111111',
                    'securityCode' => $this->booking->cvv ?? '123',
                    'expirationMonth' => $this->booking->expiration_month ?? '12',
                    'expirationYear' => $this->booking->expiration_year ?? '2031',
                ],
            ],
            'orderInformation' => [
                'amountDetails' => [
                    'totalAmount' => $orderAmount,
                    'currency' => $currency,
                ],
                'lineItems' => [
                    [
                        'productIdentifier' => $this->booking->trip->name,
                        'quantity' => 1,
                        'unitPrice' => $orderAmount,
                    ],
                ],
            ],
        ]);

        $paymentsApi = new PaymentsApi($this->apiClient);
        dd($paymentsApi);
        $response = $paymentsApi->createPayment($paymentRequest);

        $this->paymentRepository->updateTokenById($payment->id, $response->id, $this->booking->user_id);
        $this->paymentRepository->updateStatus($payment, PaymentStatusType::PENDING, $this->booking->user_id);

        return $response->id; // or any other relevant information
        // } catch (Exception $exception) {
        //     Log::error($exception->getMessage());
        //     abort(404, 'Payment failed');
        // }
    }

    function generateSignature($merchantId, $keyId, $secretKey, $requestTarget, $host, $digest, $date)
    {
        // Step 1: Define the headers you are signing
        $headersToSign = [
            "(request-target): $requestTarget",
            "host: $host",
            "date: $date",
            "digest: $digest",
            "v-c-merchant-id: $merchantId"
        ];

        // Step 2: Concatenate the headers into a single string
        $signatureString = implode("\n", $headersToSign);

        // Step 3: Hash the concatenated string using HMAC-SHA256 with the secret key
        $signatureHash = hash_hmac('sha256', $signatureString, base64_decode($secretKey), true);

        // Step 4: Base64 encode the result of the hash
        $base64Signature = base64_encode($signatureHash);

        // Step 5: Format the signature header
        $signatureHeader = sprintf(
            'keyid="%s", algorithm="HmacSHA256", headers="(request-target) host date digest v-c-merchant-id", signature="%s"',
            $keyId,
            $base64Signature
        );

        return $signatureHeader;
    }

    /**
     * @throws UserPaymentCredentialNotFoundException
     */
    public function setConfig(): void
    {
        $this->setPaymentGatewayType(PaymentGatewayType::CYBERSOURCE);
        $userCredentials = $this->getUserCredentials();
        $this->config = [
            'merchantId' => $userCredentials[PaymentGatewayCredentialFieldKeyType::PUBLIC->value],
            'apiKey' => $userCredentials[PaymentGatewayCredentialFieldKeyType::SECRET->value],
        ];
    }

    public function success(array $request, PaymentModel $payment): PaymentModel|null
    {
        $this->setConfig();

        // You might need to retrieve payment status from CyberSource
        // Here you should implement the logic to verify the payment
        // This is an example structure
        $response = $this->retrievePaymentStatus($request['paymentId']);

        if ($response && $response['status'] === 'COMPLETED' && $this->verifyAmount($response)) {
            $this->paymentRepository->updateStatus($payment, PaymentStatusType::COMPLETED, $this->booking->user_id);
            return $payment;
        }

        return null;
    }

    private function retrievePaymentStatus($paymentId)
    {
        $paymentsApi = new PaymentsApi($this->apiClient);
        return $paymentsApi->getPayment($paymentId);
    }

    private function verifyAmount(array $response): bool
    {
        $bookingAmount = $this->booking->deposit_amount ? $this->booking->deposit_amount : $this->booking->amount;
        return (float)$response['orderInformation']['amountDetails']['totalAmount'] === (float)$bookingAmount;
    }
}
