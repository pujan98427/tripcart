<?php

declare(strict_types = 1);

namespace App\Http\Controllers\UserPaymentGatewayCredential;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserPaymentGatewayCredential\UserPaymentGatewayCredentialRequest;
use App\Http\Resources\UserPaymentGatewayCredential\UserPaymentGatewayCredentialResource;
use App\Models\UserPaymentGatewayCredential;
use App\Response\ApiResponse;
use App\Services\BrevoService;
use App\Services\UserPaymentGatewayCredential\UserPaymentGatewayCredentialService;
use Illuminate\Http\JsonResponse;

class UserPaymentGatewayCredentialController extends Controller
{
    public function __construct(
        private readonly UserPaymentGatewayCredentialService $userPaymentGatewayCredentialService
    ) {
    }

    public function show(string $paymentGatewayType): JsonResponse
    {
        return ApiResponse::success(
            UserPaymentGatewayCredentialResource::collection(
                $this->userPaymentGatewayCredentialService->getCredentials($paymentGatewayType)
            )->resolve()
        );
    }

    public function store(
        UserPaymentGatewayCredentialRequest $request,
        string $paymentGatewayType
    ): JsonResponse {
        $credentials = $request->validated();
        $this->userPaymentGatewayCredentialService->storeCredentials($paymentGatewayType, $credentials);
        $this->userPaymentGatewayCredentialService->updatePaymentLabel($paymentGatewayType, $request->paymentLabel);
        if($paymentGatewayType=="stripe"){
            $this->userPaymentGatewayCredentialService->updateStripeMethods($request->payment_methods??[]);
        }
        return ApiResponse::created("Payment gateway configuration saved successfully", 200);
    }

    public function destroy(string $paymentGatewayType): JsonResponse
    {
        $this->userPaymentGatewayCredentialService->deleteCredentials($paymentGatewayType);

        return ApiResponse::noContent();
    }

    public function checkIfUserHasCredentials(): JsonResponse
    {
        $credentials_count = UserPaymentGatewayCredential::where('agency_id', userAgency('id'))->count();
        if ($credentials_count >= 1 && $credentials_count < 2 && !userAgency()->setup_widget_complete) {
            $brevo = new BrevoService(intval(config('travel-sass.trip_cart_user_list_id')));
            $agency = userAgency();
            $res = $brevo->updatePaymentEnabled($agency->user->email);
        }
        return ApiResponse::success(['credentials_count'=>$credentials_count]);
    }
}
