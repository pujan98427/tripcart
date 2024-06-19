<?php

namespace App\Http\Controllers;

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
                'payment_gateways' => GatewayMethodConsetResource::collection($this->gatewayMethodService->activePaymentGateways())->resolve(),
                'payment_gateway_methods' => PaymentGatewayMethodResource::collection($this->gatewayMethodService->findAll())->resolve()
            ]
        );
    }
}
