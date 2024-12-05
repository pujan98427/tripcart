<?php

namespace App\Http\Controllers\PaymentGateway;

use App\Models\BookingFee;
use Illuminate\Http\Request;
use App\Response\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\PaymentGateway\BookingFeeResource;
use Spatie\FlareClient\Api;

class BookingFeeController extends Controller
{
    public function index()
    {
        $agency = auth()->user()->agency;
        $bookingFee = $agency->bookingfee;
        if ($bookingFee) {
            $bookingFee = new BookingFeeResource($bookingFee);
            return ApiResponse::successObject($bookingFee, 'Booking fee retrieved successfully.');
        }
        return ApiResponse::error([], 'Booking fee not found.', 404);
    }

    private function canAddBookingFee()
    {
        $agency = userAgency();
        $agencyUsages = agencyUsages($agency->id);
        if ($agencyUsages['booking_fee'] == 0) {
            return false;
        }
        return true;
    }

    public function store(Request $request)
    {

        /**
         * Return with error message if booking fee feature is not on subscribed plan.
         */
        if (!$this->canAddBookingFee()) {
            return ApiResponse::error([], "Your plan does not have booking fee feature enabled.", 422);
        }
        $this->validate($request, [
            'booking_fee_label' => 'required|string|max:255',
            'booking_fee_percentage' => 'required|numeric|min:0|max:100',
            'show_booking_fee' => 'required|boolean',
            'booking_fee_tooltip' => 'nullable|string',
        ]);

        $agency = auth()->user()->agency;
        $bookingFee = BookingFee::updateOrCreate(
            [
                'agency_id' => $agency->id,
            ],
            [
                'user_id' => auth()->id(),
                'booking_fee_label' => $request->booking_fee_label,
                'booking_fee_percentage' => $request->booking_fee_percentage,
                'show_booking_fee' => $request->show_booking_fee,
                'booking_fee_tooltip' => $request->booking_fee_tooltip,
            ]
        );
        return ApiResponse::success(
            [],
            'Booking fee updated successfully.'
        );
    }
}
