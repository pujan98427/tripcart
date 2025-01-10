<?php

namespace App\Http\Controllers\CustomPayment;

use App\Http\Controllers\Controller;
use App\Http\Requests\CustomPayment\CustomBookingRequest;
use App\Services\CustomPayment\CustomBookingService;

class CustomBookingController extends Controller
{
    /**
     * @var CustomBookingService
     */
    protected $customBookingService;

    /**
     * CustomBookingController constructor.
     *
     * @param CustomBookingService $customBookingService
     */
    public function __construct(CustomBookingService $customBookingService)
    {
        $this->customBookingService = $customBookingService;
    }
    /**
     * Store a new booking and generate a payment link.
     *
     * @param CustomBookingRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(CustomBookingRequest $request)
    {
        return $this->customBookingService->createPaymentLink($request);
    }
    public function update($bookingCode, CustomBookingRequest $request)
    {
        return $this->customBookingService->updatePayment($bookingCode, $request);
    }
}
