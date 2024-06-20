<?php

declare(strict_types = 1);

namespace App\Http\Controllers\PaymentGateway;

use App\Http\Controllers\Controller;
use App\Http\Requests\PaymentGateway\PaymentGatewayMailRequest;
use App\Http\Resources\PaymentGateway\PaymentGatewayResource;
use App\Response\ApiResponse;
use App\Services\PaymentGateway\PaymentGatewayService;
use Illuminate\Http\JsonResponse;

class PaymentGatewayController extends Controller
{
    public function __construct(private readonly PaymentGatewayService $paymentGatewayService)
    {
    }

    public function index(): JsonResponse
    {
        return ApiResponse::success(
            PaymentGatewayResource::collection($this->paymentGatewayService->findAll())->resolve()
        );
    }

    public function sendRequestPaymentGatewayMail(PaymentGatewayMailRequest $request): JsonResponse
    {
        if ($this->paymentGatewayService->sendRequestPaymentGatewayMail($request->validated())) {
            return ApiResponse::success([], 'Your request for payment gateway has been sent. Thank You!');
        }

        return ApiResponse::error([], 'Something went wrong. Please try again.');
    }

    public function updateStatus($type): JsonResponse{
        try {
            $this->paymentGatewayService->updateStatus($type);
            return ApiResponse::success([], 'Payment Gateway status updated successfully.');
        } catch (\Exception $e) {
            return ApiResponse::error([], $e->getMessage());
        }
    }

    public function getPaymentGateways()
    {
        return agencyPaymentMethods();
    }
}
