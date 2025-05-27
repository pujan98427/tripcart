<?php

namespace App\Http\Controllers\CustomPayment;

use App\Http\Controllers\Controller;
use App\Http\Requests\CustomPayment\CustomBookingRequest;
use App\Response\ApiResponse;
use App\Services\CustomPayment\CustomBookingService;
use Illuminate\Http\Request;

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
    public function store($paymentType, CustomBookingRequest $request)
    {
        return $this->customBookingService->createPaymentLink($paymentType, $request);
    }
    public function update($paymentType, $bookingCode, CustomBookingRequest $request)
    {
        return $this->customBookingService->updatePayment($paymentType, $bookingCode, $request);
    }

    public function updateBookingDetails($bookingCode, Request $request)
    {
        return $this->customBookingService->updateCustomBooking($bookingCode, $request);
    }

    public function deleteBookingBySlug($bookingCode)
    {
        return $this->customBookingService->deleteCustomBooking($bookingCode);
    }
    public function multiDeleteCustomBooking(Request $request)
    {
        return $this->customBookingService->deleteMultipleCustomBooking($request->bookingId);
    }
}
