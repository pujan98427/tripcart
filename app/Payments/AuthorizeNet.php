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
use net\authorize\api\contract\v1 as AnetAPI;
use net\authorize\api\controller as AnetController;

class AuthorizeNet extends Payment
{
    public function setConfig(): void
    {
        $this->setPaymentGatewayType(PaymentGatewayType::AUTHORIZE_NET);
        $userCredentials = $this->getUserCredentials();
        $this->config = [
            'loginId' => $userCredentials["loginId"],
            'transactionKey' => $userCredentials["transactionKey"],
        ];
    }

    public function processPayment()
    {
        $merchantAuthentication = new AnetAPI\MerchantAuthenticationType();
        $merchantAuthentication->setName($this->config['loginId']);
        $merchantAuthentication->setTransactionKey($this->config['transactionKey']);

        $refId = 'ref' . time();

        $opaqueData = new AnetAPI\OpaqueDataType();
        $opaqueData->setDataDescriptor('COMMON.ACCEPT.INAPP.PAYMENT');
        $opaqueData->setDataValue($request->input('transactionId'));

        $paymentOne = new AnetAPI\PaymentType();
        $paymentOne->setOpaqueData($opaqueData);

        $transactionRequestType = new AnetAPI\TransactionRequestType();
        $transactionRequestType->setTransactionType("authCaptureTransaction");
        $transactionRequestType->setAmount($request->input('amount'));
        $transactionRequestType->setPayment($paymentOne);

        $request = new AnetAPI\CreateTransactionRequest();
        $request->setMerchantAuthentication($merchantAuthentication);
        $request->setRefId($refId);
        $request->setTransactionRequest($transactionRequestType);

        $controller = new AnetController\CreateTransactionController($request);
        $response = $controller->executeWithApiResponse(\net\authorize\api\constants\ANetEnvironment::SANDBOX);

        if ($response != null) {
            if ($response->getMessages()->getResultCode() == "Ok") {
                $tresponse = $response->getTransactionResponse();
                if ($tresponse != null && $tresponse->getMessages() != null) {
                    return response()->json(['success' => true, 'transactionId' => $tresponse->getTransId()]);
                } else {
                    return response()->json(['success' => false, 'error' => $tresponse->getErrors()[0]->getErrorText()]);
                }
            } else {
                return response()->json(['success' => false, 'error' => $response->getMessages()->getMessage()[0]->getText()]);
            }
        } else {
            return response()->json(['success' => false, 'error' => 'No response returned']);
        }
        $orderAmount = $this->booking->deposit_amount ? $this->booking->deposit_amount : $this->booking->amount;
        $payment = $this->createPayment(PaymentStatusType::STARTED);
        $traveler = $this->booking->travellers[0];
        $nameParts = explode(" ", $traveler->full_name);
        $firstName = $nameParts[0];
        $lastName = $nameParts[1];
        $currency  = BookingService::getCurrencyCode($this->booking, false);

        /**
         * Credentials
         */
        $access_key = $this->config['accessKey'];
        $secret_key = $this->config['secretKey'];
        $profile_id = $this->config['profileId'];

        /**
         * Required Fields for CyberSource checkout API
         * Signed Fields
         */
        $signed_field_names = "override_custom_cancel_page,override_custom_receipt_page,access_key,profile_id,transaction_uuid,signed_field_names,unsigned_field_names,signed_date_time,locale,transaction_type,reference_number,amount,currency,payment_method,bill_to_forename,bill_to_surname,bill_to_email";
        $unsigned_field_name = "card_type,card_number,card_expiry_date";
        $signed_date = gmdate("Y-m-d\TH:i:s\Z");
        $locale = "en";
        $transaction_uuid = uniqid();
        $transaction_type = "sale";
        $reference_number = $transaction_uuid;
        $amount = $orderAmount;
        $currency = $currency;
        $payment_method = "card";
        $bill_to_forename = $firstName;
        $bill_to_surname = $lastName;
        $bill_to_email = $traveler->email;

        $encPaymentId = base64_encode((string)$payment->id);

        $params = array(
            "override_custom_cancel_page" => secureURL(route(
                'payments.cancel',
                ['paymentId' => $encPaymentId]
            )),
            "override_custom_receipt_page" => secureURL(route(
                'payments.success',
                ['paymentId' => $encPaymentId]
            )),
            "access_key" => $access_key,
            "profile_id" => $profile_id,
            "signed_field_names" => $signed_field_names,
            "unsigned_field_names" => $unsigned_field_name,
            "signed_date_time" => $signed_date,
            "locale" => $locale,
            "transaction_uuid" => $transaction_uuid,
            "transaction_type" => $transaction_type,
            "reference_number" => $reference_number,
            "amount" => $amount,
            "currency" => $currency,
            "payment_method" => $payment_method,
            "bill_to_forename" => $bill_to_forename,
            "bill_to_surname" => $bill_to_surname,
            "bill_to_email" => $bill_to_email,
        );
        $signature = $this->sign($params, $secret_key);
        $params['signature'] = $signature;

        /**
         * Unsigned Fields
         */
        $card_type = "";
        $card_number = "";
        $card_expiry_date = "";

        $params['card_type'] = $card_type;
        $params['card_number'] = $card_number;
        $params['card_expiry_date'] = $card_expiry_date;

        Session::put($payment->session_id, $params);
        return route('cybersource-pay', $payment->session_id);
    }

    public function success(array $request, PaymentModel $payment): PaymentModel|null
    {
        $this->setConfig();
        if (
            !blank($request) &&
            $request['decision'] === 'ACCEPT'
            && $this->verifyAmount($request['req_amount'])
            && $this->paymentRepository->updateStatus(
                $payment,
                PaymentStatusType::COMPLETED,
                $this->booking->user_id
            )
        ) {
            return $payment;
        }
        return null;
    }

    private function verifyAmount($amount): bool
    {
        $bookingAmount = $this->booking->deposit_amount ? $this->booking->deposit_amount : $this->booking->amount;
        if ((float)$amount == (float)$bookingAmount) {
            return true;
        }
        return false;
    }

    private function sign($params, $secretKey)
    {
        return $this->signData($this->buildDataToSign($params), $secretKey);
    }

    private function signData($data, $secretKey)
    {
        return base64_encode(hash_hmac('sha256', $data, $secretKey, true));
    }

    private function buildDataToSign($params)
    {
        $signedFieldNames = explode(",", $params["signed_field_names"]);
        foreach ($signedFieldNames as $field) {
            $dataToSign[] = $field . "=" . $params[$field];
        }
        return $this->commaSeparate($dataToSign);
    }

    private function commaSeparate($dataToSign)
    {
        return implode(",", $dataToSign);
    }
}
