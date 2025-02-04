<?php

declare(strict_types=1);

namespace App\CustomPayments;

use App\Enums\PaymentGatewayType;
use App\Enums\PaymentStatusType;
use App\Models\CustomPayment\CustomPayment as PaymentModel;
use Illuminate\Support\Facades\Log;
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

    public function processPayment(): string
    {
        $this->setConfig();
        $orderAmount = $this->booking->amount;
        $merchantAuthentication = new AnetAPI\MerchantAuthenticationType();
        $merchantAuthentication->setName($this->config['loginId']);
        $merchantAuthentication->setTransactionKey($this->config['transactionKey']);

        $opaqueData = json_decode(request()->input('transaction_details'),true);
        $opaqueDataType = new AnetAPI\OpaqueDataType();
        $opaqueDataType->setDataDescriptor($opaqueData['dataDescriptor']);
        $opaqueDataType->setDataValue($opaqueData['dataValue']);

        $payment = new AnetAPI\PaymentType();
        $payment->setOpaqueData($opaqueDataType);

        $transactionRequestType = new AnetAPI\TransactionRequestType();
        $transactionRequestType->setTransactionType("authCaptureTransaction");
        $transactionRequestType->setAmount($orderAmount);
        $transactionRequestType->setPayment($payment);

        $request = new AnetAPI\CreateTransactionRequest();
        $request->setMerchantAuthentication($merchantAuthentication);
        $request->setTransactionRequest($transactionRequestType);
        $environment = app()->hasDebugModeEnabled()?
        \net\authorize\api\constants\ANetEnvironment::SANDBOX:
        \net\authorize\api\constants\ANetEnvironment::PRODUCTION ;
        $controller = new AnetController\CreateTransactionController($request);
        $response = $controller->executeWithApiResponse($environment);
        $payment = $this->createPayment(PaymentStatusType::STARTED);
        if ($response != null) {
            if ($response->getMessages()->getResultCode() == "Ok") {
                $tresponse = $response->getTransactionResponse();
                if ($tresponse != null && $tresponse->getMessages() != null) {
                    return route('payments.custom.success', ['payment_code' => $payment->payment_code, 'payment_flag' => $payment->payment_flag]);
                } else {
                    return route('payments.custom.cancel',['payment_code' => $payment->payment_code, 'payment_flag' => $payment->payment_flag]);
                }
            } else {
                return route('payments.custom.cancel',['payment_code' => $payment->payment_code, 'payment_flag' => $payment->payment_flag]);
            }
        } else {
            return response()->json(['success' => false, 'error' => 'No response returned']);
        }
    }

    public function success(array $request, PaymentModel $payment): PaymentModel|null
    {
        $payment->fill(['status' => PaymentStatusType::COMPLETED])->save();
        parent::incrementBookingCounter($payment);
        return $payment->refresh();
        return $payment;
    }
}
