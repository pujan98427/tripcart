<?php

namespace App\Services\CustomPayment;

use App\Http\Resources\CustomBooking\CustomInvoiceResource;
use App\Http\Resources\CustomBooking\CustomPaymentResource;
use App\Http\Resources\CustomBooking\CustomPaymentResources;
use App\Models\CustomPayment\CustomBooking;
use App\Models\CustomPayment\CustomBookingTraveler;
use App\Models\CustomPayment\CustomInvoice;
use App\Models\CustomPayment\CustomInvoiceTraveler;
use App\Models\CustomPayment\CustomPayment;
use App\Models\PaymentGateway;
use App\Traits\AgencyHomePage;

class CustomPaymentService
{
    use AgencyHomePage;

    /**
     * Show payment details based on the payment flag.
     *
     * @param string $paymentFlag
     * @return array
     */
    public function filters($request)
    {
        $payments = CustomPayment::filterByUserAgency()->with(['booking.leadTraveler', 'booking.leadTraveler', 'invoice.leadTraveler'])->paginate(10);
        return CustomPaymentResources::collection($payments);
    }
    public function show(string $paymentFlag): array
    {
        $booking = $this->getResourceByFlag($paymentFlag);
        if ($booking['data']) {
            $booking['data'] = $this->transformResource($booking['type'], $booking['data']);
        } else {
            $booking['data'] = [];
        }

        return $booking;
    }
    public function details(string $paymentCode): array
    {
        $payment = CustomPayment::with(['paymentGateway' => function ($q) {
            $q->select('id', 'name');
        }])->select('payment_gateway_id', 'payment_flag', 'title', 'currency', 'amount', 'status', 'created_at as booked_at')
            ->where('payment_code', $paymentCode)
            ->first();
        if ($payment) {
            $booking = $this->getResourceWithTravelersByFlag($payment->payment_flag);
            // dd($booking['data']['generalTravelers']);
            if ($booking['data']) {
                $booking['data'] = $this->transformResource($booking['type'], $booking['data']);
            } else {
                $booking['data'] = [];
            }
            return [
                'type' => $booking['type'],
                'payment' => $payment,
                'source' => $booking['data'],
            ];
        }
    }
    public function lists($paymentType, $bookingCode): array
    {
        switch ($paymentType) {
            case 'custom-booking':
                return CustomBooking::with(['trip', 'leadTraveler', 'generalTravelers', 'payments'])
                    ->where('booking_code', $bookingCode)
                    ->first();

            case 'invoice':
                return CustomInvoice::with(['leadTraveler', 'generalTravelers', 'payments'])
                    ->where('invoice_code', $bookingCode)
                    ->first();
            default:
                return [];
        }
    }

    /**
     * Save payment details.
     *
     * @param string $paymentID
     * @param \Illuminate\Http\Request $request
     * @return void
     */
    public function save(string $paymentID, $request)
    {
        $booking = $this->getResourceByFlag($paymentID);
        switch ($booking['type']) {
            case 'custom-booking':
                CustomBookingTraveler::create([
                    'custom_booking_id' => $booking['data']['id'],
                    'first_name' => $request->first_name,
                    'last_name' => $request->last_name,
                    'email' => $request->email,
                    'notes' => $request->note,
                    'is_lead_traveler' => false
                ]);
                break;
            case 'invoice':
                CustomInvoiceTraveler::create([
                    'custom_invoice_id' => $booking['data']['id'],
                    'first_name' => $request->first_name,
                    'last_name' => $request->last_name,
                    'email' => $request->email,
                    'notes' => $request->note,
                    'is_lead_traveler' => false
                ]);
                break;
        }
        return CustomPayment::create([
            'agency_id'    => agency('id'),
            'payment_code' => generateFlag(10),
            'payment_flag' => $paymentID,
            'trip_id'      => $booking['type'] === 'custom-booking' ? $booking['data']['trip_id'] : null,
            'session_id'   => session()->getId(),
            'title' => $booking['data']['title'],
            'amount' => $booking['data']['price'],
            'is_payment_settled' => false
        ]);
    }
    /**
     * Get the resource based on the payment flag.
     *
     * @param string $paymentFlag
     * @return array
     */
    public function getResourceByFlag(string $paymentFlag): array
    {
        $prefix = strtolower(substr(trim($paymentFlag), 0, 3));

        switch ($prefix) {
            case 'bok':
                return [
                    'type' => 'custom-booking',
                    'data' => CustomBooking::with(['trip', 'leadTraveler'])
                        ->where('payment_flag', $paymentFlag)
                        ->first(),
                ];

            case 'inv':
                return [
                    'type' => 'invoice',
                    'data' => CustomInvoice::with(['leadTraveler'])
                        ->where('payment_flag', $paymentFlag)
                        ->first(),
                ];

            default:
                return [
                    'type' => '',
                    'data' => null,
                ];
        }
    }
    public function getResourceWithTravelersByFlag(string $paymentFlag): array
    {
        $prefix = strtolower(substr(trim($paymentFlag), 0, 3));

        switch ($prefix) {
            case 'bok':
                return [
                    'type' => 'custom-booking',
                    'data' => CustomBooking::with(['trip', 'leadTraveler', 'generalTravelers'])
                        ->where('payment_flag', $paymentFlag)
                        ->first(),
                ];

            case 'inv':
                return [
                    'type' => 'invoice',
                    'data' => CustomInvoice::with(['leadTraveler', 'generalTravelers'])
                        ->where('payment_flag', $paymentFlag)
                        ->first(),
                ];

            default:
                return [
                    'type' => '',
                    'data' => null,
                ];
        }
    }
    public function incrementCounterByFlag(CustomPayment $booking)
    {
        $prefix = strtolower(substr(trim($booking->payment_flag), 0, 3));
        switch ($prefix) {
            case 'bok':
                $customBooking = CustomBooking::where('payment_flag', $booking->payment_flag)
                    ->where(function ($query) use ($booking) {
                        $query->whereNull('payment_code')->orWhere('payment_code', '!=', $booking->payment_code);
                    })
                    ->first();
                if ($customBooking) {
                    if ($customBooking->payment_type == 0) {
                        $customBooking->current_travelers = $customBooking->max_travelers;
                    } else {
                        $customBooking->current_travelers = ++$customBooking->current_travelers;
                    }
                    $customBooking->payment_code = $booking->payment_code;
                    $customBooking->save();
                }
                break;
            case 'inv':
                $invoice = CustomInvoice::where('payment_flag', $booking->payment_flag)
                    ->where(function ($query) use ($booking) {
                        $query->whereNull('payment_code')->orWhere('payment_code', '!=', $booking->payment_code);
                    })
                    ->first();
                if ($invoice) {
                    $invoice->current_travelers = ++$invoice->current_travelers;
                    $invoice->save();
                }
                break;
        }
    }

    /**
     * Transform the resource into the appropriate format.
     *
     * @param string $type
     * @param mixed $data
     * @return array
     */
    private function transformResource(string $type, $data): array
    {
        switch ($type) {
            case 'custom-booking':
                return CustomPaymentResource::make($data)->resolve();
            case 'invoice':
                return CustomInvoiceResource::make($data)->resolve();
            default:
                return [];
        }
    }

    public function paymentGateway(CustomPayment $payment)
    {
        return PaymentGateway::where('id', $payment->payment_gateway_id)->first();
    }
}
