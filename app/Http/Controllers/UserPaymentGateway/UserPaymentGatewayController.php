<?php

declare(strict_types = 1);

namespace App\Http\Controllers\UserPaymentGateway;

use App\Http\Controllers\Controller;
use App\Http\Resources\PaymentGateway\PaymentGatewayResource;
use App\Response\ApiResponse;
use App\Services\UserPaymentGatewayCredential\UserPaymentGatewayCredentialService;
use Illuminate\Http\JsonResponse;

class UserPaymentGatewayController extends Controller
{
    public function __construct(
        private readonly UserPaymentGatewayCredentialService $credentialService
    ) {
    }

    public function __invoke(): JsonResponse
    {
        return ApiResponse::success(
            PaymentGatewayResource::collection($this->credentialService->getPaymentGateways())->resolve()
        );
    }
}
