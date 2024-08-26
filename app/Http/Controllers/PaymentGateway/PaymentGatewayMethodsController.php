<?php

namespace App\Http\Controllers\PaymentGateway;
use App\Http\Controllers\Controller;
use App\Http\Requests\PaymentGateway\GatewayConsentRequest;
use App\Http\Resources\PaymentGateway\GatewayMethodConsetResource;
use App\Http\Resources\PaymentGateway\PaymentGatewayMethodResource;
use App\Services\PaymentGateway\PaymentGatewayMethodService;
use Illuminate\Http\Request;
use App\Response\ApiResponse;
use Illuminate\Http\JsonResponse;

class PaymentGatewayMethodsController extends Controller
{
    public function __construct(private readonly PaymentGatewayMethodService $gatewayMethodService)
    {
    }

    public function index(): JsonResponse
    {
        return ApiResponse::success(
            [
                'pages' => $this->gatewayMethodService->pages(),
                'payment_gateways' => GatewayMethodConsetResource::collection($this->gatewayMethodService->activePaymentGateways())->resolve(),
                'payment_gateway_methods' => PaymentGatewayMethodResource::collection($this->gatewayMethodService->findAll())->resolve()
            ]
        );
    }

    public function consentStore(GatewayConsentRequest $request): JsonResponse
    {
        if ($this->gatewayMethodService->consentStore($request->validated())) {
            return ApiResponse::success([], 'Payment method saved successfully');
        }

        return ApiResponse::error([], 'Something went wrong. Please try again.');
    }
    
    public function arrangement(Request $request): JsonResponse
    {
        if ($this->gatewayMethodService->arrangement($request->all())) {
            return ApiResponse::success([], 'Payment method arranged successfully');
        }

        return ApiResponse::error([], 'Something went wrong. Please try again.');
    }
}
