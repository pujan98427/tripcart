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
    public function filters($request)
    {
        return $this->customBookingRepository->filters($request);
    }
    public function show($paymentType, $bookingCode)
    {
        $booking = $this->customBookingRepository->show($paymentType, $bookingCode);
        if ($booking) {
            return ApiResponse::success(['booking' => $booking], "Payment record fetched successfully.");
        }
        return ApiResponse::error([], "An error occurred. Please try again later.", HttpResponse::HTTP_INTERNAL_SERVER_ERROR);
    }
    public function destroy($bookingCode)
    {
        $customBooking = $this->customBookingRepository->destroy($bookingCode);
        if ($customBooking) {
            return ApiResponse::success([], "The custom payment has been successfully deleted.");
        }
        return ApiResponse::error([], "An error occurred. Please try again later.", HttpResponse::HTTP_INTERNAL_SERVER_ERROR);
    }
    public function bulkDelete($bookingCodes)
    {
        $customBooking = $this->customBookingRepository->bulkDelete($bookingCodes);
        if ($customBooking) {
            return ApiResponse::success([], "The custom payments has been successfully deleted.");
        }
        return ApiResponse::error([], "An error occurred. Please try again later.", HttpResponse::HTTP_INTERNAL_SERVER_ERROR);
    }
    /**
     * Create a payment link based on the provided request data.
     *
     * @param array $request
     * @return string|null
     */
    public function createPaymentLink($paymentType, $request)
    {
        $customBooking = $this->customBookingRepository->createCustomBooking($paymentType, $request);
        if ($customBooking) {
            $paymentLink = trailSlash($this->useAgencyHomePage(userAgency())) . "payments/$customBooking->payment_flag";
            if ($paymentType == 'custom-booking') {
                $bookingCode = $customBooking->booking_code;
            } else if ($paymentType == 'invoice') {
                $bookingCode = $customBooking->invoice_code;
            }
            return ApiResponse::success(['booking_code' => $bookingCode, 'payment_link' => $paymentLink], "The payment link has been successfully created.");
        }
        return ApiResponse::error([], "An error occurred. Please try again later.", HttpResponse::HTTP_INTERNAL_SERVER_ERROR);
    }
    public function updatePayment($paymentType, $bookingCode, $request)
    {
        $customBooking = $this->customBookingRepository->updatePayment($paymentType, $bookingCode, $request);
        if ($customBooking) {
            if ($paymentType == 'custom-booking') {
                $bookingCode = $customBooking->booking_code;
            } else if ($paymentType == 'invoice') {
                $bookingCode = $customBooking->invoice_code;
            }
            $paymentLink = trailSlash($this->useAgencyHomePage(userAgency())) . "payments/$customBooking->payment_flag";
            return ApiResponse::success(['booking_code' => $bookingCode, 'payment_link' => $paymentLink], "Custom payment has been successfully updated.");
        }
        return ApiResponse::error([], "An error occurred. Please try again later.", HttpResponse::HTTP_INTERNAL_SERVER_ERROR);
    }

    public function updateCustomBooking($bookingCode, $request)
    {
        $travellers = $request['travellers'];
        $source = $request['source'];
        $this->customBookingRepository->updateCustomBooking($request->type, $bookingCode, $source);
        $response = $this->customBookingRepository->updateTravelers($request->type, $bookingCode, $travellers);
        if ($response) {
            return ApiResponse::success([], "Success");
        }
        return ApiResponse::error([], "An error occurred.", HttpResponse::HTTP_INTERNAL_SERVER_ERROR);
    }

    public function deleteCustomBooking($bookingCode)
    {
        $response = $this->customBookingRepository->deleteCustomBookingAndRelatedData($bookingCode);
        if ($response) {
            return ApiResponse::success([], "Success");
        }
        return ApiResponse::error([], "An error occurred. Please try again later.", HttpResponse::HTTP_INTERNAL_SERVER_ERROR);
    }

    public function deleteMultipleCustomBooking($bookingCodes)
    {
        foreach($bookingCodes as $bookingCode){
            $response = $this->customBookingRepository->deleteCustomBookingAndRelatedData($bookingCode);
            if(!$response){
                return ApiResponse::error([], "An error occurred. Please try again later.", HttpResponse::HTTP_INTERNAL_SERVER_ERROR);
                break;
            }
        }
        return ApiResponse::success([], "Success");
    }
}
