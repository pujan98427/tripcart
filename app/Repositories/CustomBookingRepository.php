<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Http\Resources\CustomBooking\CustomInvoiceResource;
use App\Http\Resources\CustomBooking\CustomPaymentResource;
use App\Models\CustomPayment\CustomBooking;
use App\Models\CustomPayment\CustomBookingTraveler;
use App\Models\CustomPayment\CustomInvoice;
use App\Models\CustomPayment\CustomInvoiceTraveler;
use App\Models\Trip;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CustomBookingRepository
{
    public function filters($request)
    {
        try {
            $searchKey = $request->input('searchKey');
            $bookings = CustomBooking::filterByUserAgency()->with(['trip', 'leadTraveler'])
                ->when($searchKey, function ($query, $searchKey) {
                    $isMultipleWords = str_contains(trim($searchKey), ' ');
                    $query->whereHas('leadTraveler', function ($travelerQuery) use ($searchKey, $isMultipleWords) {
                        if ($isMultipleWords) {
                            $travelerQuery->where(DB::raw("CONCAT(first_name, ' ', last_name)"), 'LIKE', "%{$searchKey}%");
                        } else {
                            $travelerQuery->where('first_name', 'LIKE', "%{$searchKey}%")
                                ->orWhere('email', 'LIKE', "%{$searchKey}%");
                        }
                    })
                        ->orWhereHas('trip', function ($tripQuery) use ($searchKey) {
                            $tripQuery->where('name', 'LIKE', "%{$searchKey}%");
                        })
                        ->orWhere('price', 'LIKE', "%{$searchKey}%");
                })->orderByDesc('created_at')->paginate(10);
            return $bookings ? CustomPaymentResource::collection($bookings) : [];
        } catch (\Exception $e) {
            Log::error('Error filtering custom booking: ' . $e->getMessage());
        }
    }
    public function destroy($bookingCode)
    {
        try {
            return CustomBooking::filterByUserAgency()->where('booking_code', $bookingCode)->delete();
        } catch (\Exception $e) {
            Log::error('Error destroy custom booking: ' . $e->getMessage());
        }
    }
    public function show($paymentType, $bookingCode)
    {
        try {
            if ($paymentType == 'custom-booking') {
                $booking = CustomBooking::filterByUserAgency()->with(['trip', 'leadTraveler'])->where('booking_code', $bookingCode)->first();
                return $booking ? CustomPaymentResource::collection([$booking])[0] : [];
            } else if ($paymentType == 'invoice') {
                $booking = CustomInvoice::filterByUserAgency()->with(['leadTraveler'])->where('invoice_code', $bookingCode)->first();
                return $booking ? CustomInvoiceResource::collection([$booking])[0] : [];
            }
        } catch (\Exception $e) {
            Log::error('Error destroy custom booking: ' . $e->getMessage());
        }
    }
    public function bulkDelete($bookingCodes)
    {
        try {
            return CustomBooking::filterByUserAgency()->whereIn('booking_code', $bookingCodes)->delete();
        } catch (\Exception $e) {
            Log::error('Error destroy custom booking: ' . $e->getMessage());
        }
    }
    /**
     * Create a custom booking.
     *
     * @param mixed $request
     * @return CustomBooking|null
     */
    public function createCustomBooking($paymentType, $request)
    {
        DB::beginTransaction();
        try {
            if ($paymentType == 'custom-booking') {
                $payload = $this->prepareBookingPayload($request);
                $customBooking = CustomBooking::create($payload);
                $this->attachLeadTraveler($request, $customBooking);
            } else if ($paymentType == 'invoice') {
                $payload = $request->only(['title', 'description', 'price']) + [
                    'agency_id' => userAgency('id'),
                    'invoice_code' => $this->generatePaymentFlag(10),
                    'payment_flag' => 'InV' . $this->generatePaymentFlag(15),
                ];
                $customInvoice = CustomInvoice::create($payload);
                $this->attachInvoiceLeadTraveler($request, $customInvoice);
            }
            DB::commit();
            return $paymentType == 'custom-booking' ? $customBooking : $customInvoice;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error creating custom booking: ' . $e->getMessage());
        }
    }
    public function updatePayment($paymentType, $bookingCode, $request)
    {
        DB::beginTransaction();
        try {
            if ($paymentType == 'custom-booking') {
                $customBooking = CustomBooking::filterByUserAgency()->where('booking_code', $bookingCode)->first();
                if ($customBooking) {
                    $customBooking->fill($this->prepareBookingPayload($request, false))->save();
                    CustomBookingTraveler::where(['custom_booking_id' => $customBooking->id])->delete();
                } else {
                    $payload = $this->prepareBookingPayload($request);
                    $payload['booking_code'] = $bookingCode ?? $this->generatePaymentFlag(10);
                    $customBooking = CustomBooking::create($payload);
                }
                $this->attachLeadTraveler($request, $customBooking);
            } else if ($paymentType == 'invoice') {
                $customInvoice = CustomInvoice::filterByUserAgency()->where('invoice_code', $bookingCode)->first();
                if ($customInvoice) {
                    $customInvoice->fill($request->only(['title', 'description', 'price']))->save();
                    CustomInvoiceTraveler::where(['custom_invoice_id' => $customInvoice->id])->delete();
                } else {
                    $payload = $request->only(['title', 'description', 'price']) + [
                        'agency_id' => userAgency('id'),
                        'invoice_code' => $bookingCode ?? $this->generatePaymentFlag(10),
                        'payment_flag' => 'InV' . $this->generatePaymentFlag(15),
                    ];
                    $customInvoice = CustomInvoice::create($payload);
                }
                $this->attachInvoiceLeadTraveler($request, $customInvoice);
            }
            DB::commit();
            return $paymentType == 'custom-booking' ? $customBooking : $customInvoice;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error creating custom booking: ' . $e->getMessage());
        }
    }

    /**
     * Generate a secure, alphanumeric payment flag.
     *
     * @param int $length
     * @return string
     */
    public function generatePaymentFlag(int $length = 10): string
    {
        $randomString = substr(str_shuffle(str_repeat(env('APP_KEY'), $length)), 0, $length);
        $cleanString = preg_replace('/[^a-zA-Z0-9]/', '', $randomString);

        if (strlen($cleanString) < $length) {
            $additionalChars = str_shuffle(str_repeat('0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ', $length));
            $cleanString .= substr($additionalChars, 0, $length - strlen($cleanString));
        }

        return substr($cleanString, 0, $length);
    }

    /**
     * Prepare the booking payload from the request.
     *
     * @param mixed $request
     * @return array
     */
    private function prepareBookingPayload($request, $isCreate = true): array
    {
        $payload = $request->only([
            'title',
            'description',
            'start_at',
            'end_at',
            'time',
            'max_travelers',
            'current_travelers',
            'payment_type',
            'price',
        ]);

        if ($request->has('trip') && !empty($request->trip)) {
            $trip = Trip::filterByUserAgency()
                ->where('slug', $request->trip['slug'])
                ->first();

            if ($trip) {
                $payload['trip_id'] = $trip->id;
            }
        }
        if ($isCreate) {
            $payload['booking_code'] = $this->generatePaymentFlag(20);
            $payload['payment_flag'] = "BoK" . $this->generatePaymentFlag(15);
            $payload['agency_id'] = userAgency('id');
        }
        return $payload;
    }

    /**
     * Attach the lead traveler to the custom booking.
     *
     * @param mixed $request
     * @param CustomBooking $customBooking
     * @return void
     */
    private function attachLeadTraveler($request, CustomBooking $customBooking): void
    {
        if ($request->has('lead_traveler') && !empty($request->lead_traveler['first_name']) && !empty($request->lead_traveler['last_name'])) {
            $leadTraveler = $request->lead_traveler + [
                'custom_booking_id' => $customBooking->id
            ];
            CustomBookingTraveler::create($leadTraveler);
        }
    }
    private function attachInvoiceLeadTraveler($request, CustomInvoice $customInvoice): void
    {
        if ($request->has('lead_traveler') && !empty($request->lead_traveler['first_name']) && !empty($request->lead_traveler['last_name'])) {
            $leadTraveler = $request->lead_traveler + [
                'custom_invoice_id' => $customInvoice->id
            ];
            CustomInvoiceTraveler::create($leadTraveler);
        }
    }
}
