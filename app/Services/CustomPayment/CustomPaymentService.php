<?php

namespace App\Services\CustomPayment;

use App\Http\Resources\CustomBooking\CustomInvoiceResource;
use App\Http\Resources\CustomBooking\CustomPaymentResource;
use App\Http\Resources\CustomBooking\CustomPaymentResources;
use App\Http\Resources\CustomBooking\TravelerMinResource;
use App\Http\Resources\CustomBooking\TravelerResource;
use App\Http\Resources\CustomPayment\CustomPaymentListResource;
use App\Jobs\Email\ProcessCustomPaymentSequenceEntries;
use App\Models\CustomPayment\CustomBooking;
use App\Models\CustomPayment\CustomBookingTraveler;
use App\Models\CustomPayment\CustomInvoice;
use App\Models\CustomPayment\CustomInvoiceTraveler;
use App\Models\CustomPayment\CustomPayment;
use App\Models\PaymentGateway;
use App\Traits\AgencyHomePage;
use Illuminate\Support\Facades\DB;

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
        $searchKey = $request->has('search_key') ? $request->search_key : '';
        $statusKey = $request->has('status') ? $request->status : '';
        $payments = CustomPayment::filterByUserAgency()->with(['booking.trip', 'booking.leadTraveler', 'invoice.leadTraveler'])
            ->where(function ($query) use ($searchKey, $statusKey) {
                $query->when($searchKey, function ($query, $searchKey) {
                    $query->where(function($q) use ($searchKey) {
                        $q->whereHas('booking.leadTraveler', function ($q) use ($searchKey) {
                            $q->where(DB::raw("CONCAT(first_name, ' ', last_name)"), 'like', '%' . $searchKey . '%');
                        })
                        ->orWhereHas('invoice.leadTraveler', function ($q) use ($searchKey) {
                            $q->where(DB::raw("CONCAT(first_name, ' ', last_name)"), 'like', '%' . $searchKey . '%');
                        })
                        ->orWhereHas('booking.trip', function ($q) use ($searchKey) {
                            $q->where('name', 'like', '%' . $searchKey . '%');
                        })
                        ->orWhere('amount', 'like', '%' . $searchKey . '%');
                    });
                })->when($statusKey && $statusKey !== 'all_status', function ($query) use ($statusKey) {
                    $query->where('status', $statusKey);
                });
            })
            ->orderByDesc('created_at')->paginate(10);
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
        },'bookingTravelers','invoiceTravelers'])->select('payment_gateway_id','payment_code', 'payment_flag', 'title', 'currency', 'amount', 'status', 'created_at as booked_at')
            ->where('payment_code', $paymentCode)
            ->first();
        if ($payment) {
            $booking = $this->getResourceWithTravelersByFlag($payment->payment_flag);
            if ($booking['data']) {
                $booking['data'] = $this->transformResource($booking['type'], $booking['data']);
            } else {
                $booking['data'] = [];
            }
            return [
                'type' => $booking['type'],
                'payment' => $payment,
                'travellers' => TravelerResource::collection($payment->bookingTravelers??$payment->invoiceTravelers),
                'source' => $booking['data'],
            ];
        }
        return [];
    }
    public function lists($paymentFlag)
    {
        $payments = CustomPayment::with(['bookingTravelers','invoiceTravelers'])->where('payment_flag', $paymentFlag)->paginate(10);
        return CustomPaymentListResource::collection($payments);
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
        $generateFlag = generateFlag(10);
        $booking = $this->getResourceByFlag($paymentID);
        switch ($booking['type']) {
            case 'custom-booking':
                foreach ($request->person as $key => $person) {
                    CustomBookingTraveler::create([
                        'custom_booking_id' => $booking['data']['id'],
                        'first_name' => $person['first_name'],
                        'last_name' => $person['last_name'],
                        'email' => $person['email'],
                        'notes' => $request->note,
                        'is_lead_traveler' => false,
                        'payment_code' => $generateFlag
                    ]);
                }
                break;
            case 'invoice':
                foreach ($request->person as $key => $person) {
                    CustomInvoiceTraveler::create([
                        'custom_invoice_id' => $booking['data']['id'],
                        'first_name' => $person['first_name'],
                        'last_name' => $person['last_name'],
                        'email' => $person['email'],
                        'notes' => $request->note,
                        'is_lead_traveler' => false,
                        'payment_code' => $generateFlag
                    ]);
                }
                break;
        }
        return CustomPayment::create([
            'agency_id'    => agency('id'),
            'payment_code' => $generateFlag,
            'payment_flag' => $paymentID,
            'trip_id'      => $booking['type'] === 'custom-booking' ? $booking['data']['trip_id'] : null,
            'session_id'   => session()->getId(),
            'title' => $booking['data']['title'],
            'amount' => $booking['data']['price'],
            'is_payment_settled' => false,
            'currency' => agency('currency'),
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
                    'data' => CustomBooking::with(['trip','leadTraveler'])
                        ->where('payment_flag', $paymentFlag)
                        ->first(),
                ];

            case 'inv':
                return [
                    'type' => 'invoice',
                    'data' => CustomInvoice::with(['leadTraveler'])->where('payment_flag', $paymentFlag)
                        ->first(),
                ];

            default:
                return [
                    'type' => '',
                    'data' => null,
                ];
        }
    }
    public function incrementCounterByFlag(CustomPayment $payment)
    {
        $prefix = strtolower(substr(trim($payment->payment_flag), 0, 3));
        switch ($prefix) {
            case 'bok':
                $customBooking = CustomBooking::with(['trip', 'leadTraveler', 'generalTravelers'])->where('payment_flag', $payment->payment_flag)
                    ->where(function ($query) use ($payment) {
                        $query->whereNull('payment_code')->orWhere('payment_code', '!=', $payment->payment_code);
                    })
                    ->first();
                if ($customBooking) {
                    if ($customBooking->payment_type == 0) {
                        $customBooking->current_travelers = $customBooking->max_travelers;
                    } else {
                        $customBooking->current_travelers = ++$customBooking->current_travelers;
                    }
                    $customBooking->payment_code = $payment->payment_code;
                    $customBooking->save();
                    $this->processPaymentSequenceEntries('booking', $payment, $customBooking->refresh());
                }
                break;
            case 'inv':
                $invoice = CustomInvoice::with(['leadTraveler', 'generalTravelers'])->where('payment_flag', $payment->payment_flag)
                    ->where(function ($query) use ($payment) {
                        $query->whereNull('payment_code')->orWhere('payment_code', '!=', $payment->payment_code);
                    })
                    ->first();
                if ($invoice) {
                    $invoice->current_travelers = ++$invoice->current_travelers;
                    $invoice->save();
                    $this->processPaymentSequenceEntries('invoice', $payment, $invoice->refresh());
                }
                break;
        }
    }

    public function processPaymentSequenceEntries($type, $payment, $source)
    {
        $paymentWithTravelers = $payment->load(['bookingTravelers','invoiceTravelers']);
        $travelersDetails = TravelerMinResource::collection($paymentWithTravelers->bookingTravelers??$paymentWithTravelers->invoiceTravelers);
        ProcessCustomPaymentSequenceEntries::dispatch($type, $payment, $source, $travelersDetails);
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
