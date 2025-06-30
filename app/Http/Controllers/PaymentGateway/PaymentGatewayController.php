<?php

declare(strict_types = 1);

namespace App\Http\Controllers\PaymentGateway;

use App\Http\Controllers\Controller;
use App\Http\Requests\PaymentGateway\PaymentGatewayMailRequest;
use App\Http\Resources\PaymentGateway\PaymentGatewayResource;
use App\Models\Agency;
use App\Models\GatewayMethod;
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
            [
                'payment_gateways'=>PaymentGatewayResource::collection($this->paymentGatewayService->findAll())->resolve(),
                'stripe_methods'=>$this->paymentGatewayService->findAllWithStripeMethods()
            ]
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
        $agency = Agency::where('id',userAgency('id'))->first();
        if ($agency && $methodSlugs = optional($agency->defaultGatewayMethodConset)->gateway_methods) {
            return GatewayMethod::whereIn('slug', $methodSlugs)->where('is_active', true)->orderBy('sort_order')->get(['name', 'slug', 'icon']);
        }
        return ApiResponse::error([], 'Payment Gateway not found.', 200);
    }
}
