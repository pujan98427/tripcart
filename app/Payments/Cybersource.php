<?php

declare(strict_types=1);

namespace App\Payments;

use App\Enums\PaymentGatewayCredentialFieldKeyType;
use App\Enums\PaymentGatewayType;
use App\Enums\PaymentStatusType;
use App\Models\Payment as PaymentModel;
use App\Services\Booking\BookingService;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;

class CyberSource extends Payment
{
    public function setConfig(): void
    {
        $this->setPaymentGatewayType(PaymentGatewayType::CYBERSOURCE);
        $userCredentials = $this->getUserCredentials();
        $this->config = [
            'profileId' => $userCredentials[PaymentGatewayCredentialFieldKeyType::PROFILE_ID->value],
            'accessKey' => $userCredentials[PaymentGatewayCredentialFieldKeyType::PUBLIC->value],
            'secretKey' => $userCredentials[PaymentGatewayCredentialFieldKeyType::SECRET->value],
        ];
    }

    // public function processPayment()
    // {
    //     $this->setConfig();
    //     $orderAmount = $this->booking->deposit_amount ? $this->booking->deposit_amount : $this->booking->amount;
    //     $payment = $this->createPayment(PaymentStatusType::STARTED);
    //     $currency  = BookingService::getCurrencyCode($this->booking, false);
    //     // dd($this->booking);
    //     // $access_key = "010e7e0d515f307a945bae2db62473c3";
    //     // $secret_key = "ae836b31dd7b4fc6b7c8ac147ed4be0b92777fdc02f243ea9512a788bf6298ea628e8efb53124d3cb975d5c0728733ab7eab8dfa916a4ad7a43855694d06e2aeb173d1bf02a84e7faacc1b57723469bcf037b20c28444d86b34187422f75eff778c922fffdd240069cb4e68277ff6a1dfd56ec467d134e81876bf80cd30a9630";
    //     // $profile_id = "B0E5384F-8E66-493C-8984-E6896B54061E";

    //     $access_key = $this->config['accessKey'];
    //     $secret_key = $this->config['secretKey'];
    //     $profile_id = $this->config['profileId'];
    //     /**
    //      * Signed Fields
    //      */
    //     $signed_field_names = "access_key,profile_id,transaction_uuid,signed_field_names,unsigned_field_names,signed_date_time,locale,transaction_type,reference_number,amount,currency,payment_method,bill_to_forename,bill_to_surname,bill_to_email,bill_to_phone,bill_to_address_line1,bill_to_address_city,bill_to_address_state,bill_to_address_country,bill_to_address_postal_code";
    //     $unsigned_field_name = "card_type,card_number,card_expiry_date";
    //     $signed_date = gmdate("Y-m-d\TH:i:s\Z");
    //     $locale = "en";
    //     $transaction_uuid = uniqid();
    //     $transaction_type = "sale";
    //     $reference_number = $transaction_uuid;
    //     $amount = $orderAmount;
    //     $currency = $currency;
    //     $payment_method = "card";
    //     $bill_to_forename = "John";
    //     $bill_to_surname = "Doe";
    //     $bill_to_email = "johndoe@gmail.com";
    //     $bill_to_phone = "9800000000";
    //     $bill_to_address_line1 = "Chandol";
    //     $bill_to_address_city = "Kathmandu";
    //     $bill_to_address_state = "NP-BA";
    //     $bill_to_address_country = "NP";
    //     $bill_to_address_postal_code = "44600";

    //     $params = array(
    //         "access_key" => $access_key,
    //         "profile_id" => $profile_id,
    //         "signed_field_names" => $signed_field_names,
    //         "unsigned_field_names" => $unsigned_field_name,
    //         "signed_date_time" => $signed_date,
    //         "locale" => $locale,
    //         "transaction_uuid" => $transaction_uuid,
    //         "transaction_type" => $transaction_type,
    //         "reference_number" => $reference_number,
    //         "amount" => $amount,
    //         "currency" => $currency,
    //         "payment_method" => $payment_method,
    //         "bill_to_forename" => $bill_to_forename,
    //         "bill_to_surname" => $bill_to_surname,
    //         "bill_to_email" => $bill_to_email,
    //         "bill_to_phone" => $bill_to_phone,
    //         "bill_to_address_line1" => $bill_to_address_line1,
    //         "bill_to_address_city" => $bill_to_address_city,
    //         "bill_to_address_state" => $bill_to_address_state,
    //         "bill_to_address_country" => $bill_to_address_country,
    //         "bill_to_address_postal_code" => $bill_to_address_postal_code,
    //         "success_url" => urlencode(route('payments.success', $payment->id)),
    //         "override_custom_cancel_page" => urlencode(route('payments.cancel', $payment->id)),
    //     );
    //     $signature = $this->sign($params, $secret_key);
    //     $params['signature'] = $signature;

    //     /**
    //      * Unsigned Fields
    //      */
    //     $card_type = "";
    //     $card_number = "";
    //     $card_expiry_date = "";

    //     $params['card_type'] = $card_type;
    //     $params['card_number'] = $card_number;
    //     $params['card_expiry_date'] = $card_expiry_date;

    //     Session::forget('params');
    //     Session::put('params', $params);
    //     return route('cybersource-pay');
    // }

    public function processPayment()
    {
        $this->setConfig();
        $orderAmount = $this->booking->deposit_amount ? $this->booking->deposit_amount : $this->booking->amount;
        // $payment = $this->createPayment(PaymentStatusType::STARTED);

        $currency  = BookingService::getCurrencyCode($this->booking, false);

        // $access_key = "5fd1651f73f03e6b87d49fb482d6005a";
        // $profile_id = "BF700B9A-F35F-43D3-A952-4484D3F7635E";
        // $secret_key = "9e08385c305c4c9a911521e087884a89e8af8c2834dd45f7b0df80fe2d09f5f221059d61ee054607aa3222c7cc265052a3780c4c90014c4782c45e3b35f51898feb68dca9dda46678b06a9bd9879d5e2fb688a023c944193b18da7d6d330a17d6e36f2f107af4d7281118b8c7eb9618bf6c8e6a5bc7b4ca28aafae597ae76d07";

        $access_key = "010e7e0d515f307a945bae2db62473c3";
        $secret_key = "ae836b31dd7b4fc6b7c8ac147ed4be0b92777fdc02f243ea9512a788bf6298ea628e8efb53124d3cb975d5c0728733ab7eab8dfa916a4ad7a43855694d06e2aeb173d1bf02a84e7faacc1b57723469bcf037b20c28444d86b34187422f75eff778c922fffdd240069cb4e68277ff6a1dfd56ec467d134e81876bf80cd30a9630";
        $profile_id = "B0E5384F-8E66-493C-8984-E6896B54061E";
        /**
         * Signed Fields
         */
        $signed_field_names = "access_key,profile_id,transaction_uuid,signed_field_names,unsigned_field_names,signed_date_time,locale,transaction_type,reference_number,amount,currency,payment_method,bill_to_forename,bill_to_surname,bill_to_email,bill_to_phone,bill_to_address_line1,bill_to_address_city,bill_to_address_state,bill_to_address_country,bill_to_address_postal_code";
        $unsigned_field_name = "card_type,card_number,card_expiry_date";
        $signed_date = gmdate("Y-m-d\TH:i:s\Z");
        $locale = "en";
        $transaction_uuid = uniqid();
        $transaction_type = "sale";
        $reference_number = $transaction_uuid;
        $amount = $orderAmount;
        $currency = $currency;
        $payment_method = "card";
        $bill_to_forename = "Bishal";
        $bill_to_surname = "Khatri";
        $bill_to_email = "bishal.khatri343@gmail.com";
        $bill_to_phone = "9842721343";
        $bill_to_address_line1 = "Chandol";
        $bill_to_address_city = "Kathmendu";
        $bill_to_address_state = "Bagmati";
        $bill_to_address_country = "NP";
        $bill_to_address_postal_code = "44600";

        $params = array(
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
            "bill_to_phone" => $bill_to_phone,
            "bill_to_address_line1" => $bill_to_address_line1,
            "bill_to_address_city" => $bill_to_address_city,
            "bill_to_address_state" => $bill_to_address_state,
            "bill_to_address_country" => $bill_to_address_country,
            "bill_to_address_postal_code" => $bill_to_address_postal_code,
            "success_url" => route('payments.success', $this->booking->id),
            "override_custom_cancel_page" => route('payments.cancel', $this->booking->id),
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

        Session::put('params', $params);
        return route('cybersource-pay');
    }

    public function success(array $request, PaymentModel $payment): PaymentModel|null
    {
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
