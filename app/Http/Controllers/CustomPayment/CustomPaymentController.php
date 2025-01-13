<?php

namespace App\Http\Controllers\CustomPayment;

use App\Http\Controllers\Controller;
use App\Services\CustomPayment\CustomBookingService;
use Illuminate\Http\Request;

class CustomPaymentController extends Controller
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
    public function index()
    {
        return $this->customBookingService->filters(request());
    }

    public function payment($paymentFlag)
    {
        return view('frontend.custom-payments', compact(['paymentFlag']));
    }
    public function show($paymentType, $bookingCode)
    {
        return $this->customBookingService->show($paymentType, $bookingCode);
    }
    public function destroy($bookingCode)
    {
        return $this->customBookingService->destroy($bookingCode);
    }
    public function bulkDelete()
    {
        if (request()->has('bookingCodes')) {
            return $this->customBookingService->bulkDelete(request('bookingCodes'));
        }
    }
}
