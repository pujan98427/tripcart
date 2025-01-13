<?php

namespace App\Services\CustomPayment;

use App\Http\Resources\CustomBooking\CustomInvoiceResource;
use App\Http\Resources\CustomBooking\CustomPaymentResource;
use App\Models\CustomPayment\CustomBooking;
use App\Models\CustomPayment\CustomInvoice;
use App\Repositories\CustomBookingRepository;
use App\Response\ApiResponse;
use App\Traits\AgencyHomePage;
use Symfony\Component\HttpFoundation\Response as HttpResponse;

class CustomPaymentService
{
    use AgencyHomePage;
    public function show($paymentFlag)
    {
        $type = '';
        $data = [];
        switch (trim(strtolower(substr($paymentFlag, 0, 3)))) {
            case 'bok':
                $type = 'custom-booking';
                $booking = CustomBooking::with(['trip', 'leadTraveler'])->where('payment_flag', trim($paymentFlag))->first();
                $data = $booking ? CustomPaymentResource::collection([$booking])->resolve()[0] : [];
                break;
            case 'inv':
                $type = 'invoice';
                $invoice = CustomInvoice::with(['leadTraveler'])->where('payment_flag', $paymentFlag)->first();
                $data = $invoice ? CustomInvoiceResource::collection([$invoice])->resolve()[0] : [];
                break;
        }
        return [
            "type" => $type,
            'data' => $data
        ];
    }
}
