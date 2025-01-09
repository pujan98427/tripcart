<?php

declare(strict_types=1);

namespace App\Payments;

use App\Enums\PaymentGatewayType;
use App\Enums\PaymentStatusType;
use App\Models\Payment as PaymentModel;
use App\Services\Booking\BookingService;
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
        $orderAmount = $this->booking->deposit_amount ? $this->booking->deposit_amount : $this->booking->amount;
        $paymentGateway = $this->paymentGatewayRepository->firstOrFail(
            PaymentGatewayType::AUTHORIZE_NET->value
        );

        $merchantAuthentication = new AnetAPI\MerchantAuthenticationType();
        $merchantAuthentication->setName($this->config['loginId']);
        $merchantAuthentication->setTransactionKey($this->config['transactionKey']);
        \Log::info(request()->input('transactionId'));
        $refId = 'ref' . time();

        $opaqueData = new AnetAPI\OpaqueDataType();
        $opaqueData->setDataDescriptor('COMMON.ACCEPT.INAPP.PAYMENT');
        $opaqueData->setDataValue(request()->input('transactionId'));

        $paymentOne = new AnetAPI\PaymentType();
        $paymentOne->setOpaqueData($opaqueData);

        $transactionRequestType = new AnetAPI\TransactionRequestType();
        $transactionRequestType->setTransactionType("authCaptureTransaction");
        $transactionRequestType->setAmount($orderAmount);
        $transactionRequestType->setPayment($paymentOne);

        $request = new AnetAPI\CreateTransactionRequest();
        $request->setMerchantAuthentication($merchantAuthentication);
        $request->setRefId($refId);
        $request->setTransactionRequest($transactionRequestType);

        $controller = new AnetController\CreateTransactionController($request);
        if (env('APP_ENV') == 'production') {
            $response = $controller->executeWithApiResponse(\net\authorize\api\constants\ANetEnvironment::PRODUCTION);
        }else{
            $response = $controller->executeWithApiResponse(\net\authorize\api\constants\ANetEnvironment::SANDBOX);
        }

        $paymentData = [
            'payment_gateway_id' => $paymentGateway->id,
            'booking_id' => $this->booking->id,
            'status' => PaymentStatusType::PENDING
        ];
        $payment = $this->paymentRepository->create($paymentData);
        if ($response != null) {
            if ($response->getMessages()->getResultCode() == "Ok") {
                $tresponse = $response->getTransactionResponse();
                if ($tresponse != null && $tresponse->getMessages() != null) {
                    return route('payments.success', ['transactionId' => $tresponse->getTransId()]);
                } else {
                    return route('payments.cancel',['paymentId' => encrypt($payment->id)]);
                }
            } else {
                return route('payments.cancel',['paymentId' => encrypt($payment->id)]);
            }
        } else {
            return response()->json(['success' => false, 'error' => 'No response returned']);
        }
    }

    public function success(array $request, PaymentModel $payment): PaymentModel|null
    {
        $this->paymentRepository->updateStatus($payment, PaymentStatusType::COMPLETED, $this->booking->user_id);
        return $payment;
    }
}
