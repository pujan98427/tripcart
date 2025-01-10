<?php

namespace App\Services\CustomPayment;

use App\Repositories\CustomBookingRepository;
use App\Response\ApiResponse;
use App\Traits\AgencyHomePage;
use Symfony\Component\HttpFoundation\Response as HttpResponse;

class CustomBookingService
{
    use AgencyHomePage;
    /**
     * @var CustomBookingRepository
     */
    protected $customBookingRepository;

    /**
     * CustomBookingService constructor.
     *
     * @param CustomBookingRepository $customBookingRepository
     */
    public function __construct(CustomBookingRepository $customBookingRepository)
    {
        $this->customBookingRepository = $customBookingRepository;
    }

    /**
     * Create a payment link based on the provided request data.
     *
     * @param array $request
     * @return string|null
     */
    public function createPaymentLink($request)
    {
        $customBooking = $this->customBookingRepository->createCustomBooking($request);
        if ($customBooking) {
            $paymentLink = trailSlash($this->useAgencyHomePage(userAgency())) . "payments/$customBooking->payment_flag";
            return ApiResponse::success(['payment_link' => $paymentLink], "The payment link has been successfully created.");
        }
        return ApiResponse::error([], "An error occurred. Please try again later.", HttpResponse::HTTP_INTERNAL_SERVER_ERROR);
    }
}
