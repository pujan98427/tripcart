<?php

declare(strict_types=1);

namespace App\CustomPayments;

use App\Enums\PaymentGatewayType;
use App\Enums\PaymentStatusType;
use App\Models\CustomPayment\CustomPayment as PaymentModel;
use App\Services\CustomBooking\BookingService;
use Illuminate\Support\Facades\Session;

class CyberSource extends Payment
{
    public function setConfig(): void
    {
        $this->setPaymentGatewayType(PaymentGatewayType::CYBERSOURCE);
        $userCredentials = $this->getUserCredentials();
        $this->config = [
            'profileId' => $userCredentials["profileId"],
            'accessKey' => $userCredentials["accessKey"],
            'secretKey' => $userCredentials["secretKey"],
        ];
    }

    public function processPayment()
    {
        $this->setConfig();
        $payment = $this->createPayment(PaymentStatusType::STARTED);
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
        $signed_field_names = "override_custom_cancel_page,override_custom_receipt_page,access_key,profile_id,transaction_uuid,signed_field_names,unsigned_field_names,signed_date_time,locale,transaction_type,reference_number,amount,currency,payment_method,payment_code";
        $unsigned_field_name = "card_type,card_number,card_expiry_date";
        $signed_date = gmdate("Y-m-d\TH:i:s\Z");
        $locale = "en";
        $transaction_uuid = uniqid();
        $transaction_type = "sale";
        $reference_number = $transaction_uuid;
        $currency = $currency;
        $payment_method = "card";
        $params = array(
            "override_custom_cancel_page" => secureURL(route(
                'payments.custom.cancel',
                ['payment_code' => $payment->payment_code, 'payment_flag' => $payment->payment_flag]
            )),
            "override_custom_receipt_page" => secureURL(route(
                'payments.custom.success',
                [
                    'payment_code' => $payment->payment_code,
                    'payment_flag' => $payment->payment_flag
                ]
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
            "amount" => $this->booking->amount,
            "currency" => $currency,
            "payment_method" => $payment_method,
            "payment_code" => $this->booking->payment_code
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
        if (!blank($request) && $request['decision'] === 'ACCEPT') {
            $payment->fill(['status' => PaymentStatusType::COMPLETED])->save();
            parent::incrementBookingCounter($payment);
            return $payment->refresh();
        }
        return null;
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
