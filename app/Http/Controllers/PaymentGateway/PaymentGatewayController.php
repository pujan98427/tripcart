<?php

declare(strict_types = 1);

namespace App\Http\Controllers\PaymentGateway;

use App\Http\Controllers\Controller;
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
}
