<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Http\Resources\CustomBooking\CustomInvoiceResource;
use App\Http\Resources\CustomBooking\CustomBookingResource;
use App\Models\CustomPayment\CustomBooking;
use App\Models\CustomPayment\CustomBookingTraveler;
use App\Models\CustomPayment\CustomInvoice;
use App\Models\CustomPayment\CustomInvoiceTraveler;
use App\Models\CustomPayment\CustomPayment;
use App\Models\Trip;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CustomBookingRepository
{
    public function filters($request)
    {
        try {
            $searchKey = $request->input('searchKey');
            $bookings = CustomBooking::with(['trip', 'leadTraveler'])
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
                })->filterByUserAgency()->orderByDesc('created_at')->paginate(10);
            return $bookings ? CustomBookingResource::collection($bookings) : [];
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
                return $booking ? CustomBookingResource::collection([$booking])[0] : [];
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
                    'invoice_code' => generateFlag(10),
                    'payment_flag' => 'InV' . generateFlag(10),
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
                    $payload['booking_code'] = $bookingCode ?? generateFlag(10);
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
                        'invoice_code' => $bookingCode ?? generateFlag(10),
                        'payment_flag' => 'InV' . generateFlag(10),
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
        $booking_count = CustomBooking::filterByUserAgency()->count();
        if ($isCreate) {
            $payload['booking_code'] = generateFlag(20);
            $payload['booking_id'] = $booking_count + 1;
            $payload['payment_flag'] = "BoK" . generateFlag(10);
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
        try {
            if ($request->has('lead_traveler') && !empty($request->lead_traveler['first_name']) && !empty($request->lead_traveler['last_name'])) {
                $leadTraveler = $request->lead_traveler + [
                    'custom_booking_id' => $customBooking->id
                ];
                /**
                 * Lead Traveller's dob is not required here.
                 */
                $leadTraveler['dob'] = null;
                CustomBookingTraveler::create($leadTraveler);
            }
        } catch (Exception $e) {
            Log::error($e->getMessage());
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

    public function updateTravelers($type, $bookingCode, $generalTravellers)
    {
        try {
            $generalTravellers = collect($generalTravellers);
            $generalTravellers->each(function ($traveller) use ($type) {
                $dob = $traveller["dob"];
                if ($dob['year'] && $dob['month'] && $dob['day']) {
                    $traveller["dob"] = Carbon::createFromDate($dob['year'], $dob['month'], $dob['day'])->format('Y-m-d');
                } else {
                    $traveller["dob"] = null;
                }
                if ($type == 'custom-booking') {
                    CustomBookingTraveler::where('id', $traveller['id'])->update($traveller);
                } else if ($type == 'invoice') {
                    CustomInvoiceTraveler::where('id', $traveller['id'])->update($traveller);
                }
            });
            return true;
        } catch (\Exception $e) {
            Log::error('Error updating general travelers: ' . $e->getMessage());
        }
    }

    public function updateCustomBooking($type, $bookingCode, $booking)
    {
        try {
            if ($type == 'custom-booking') {
                $booking = collect($booking);
                $booking = $booking->only([
                    'start_at',
                    'end_at',
                    'admin_notes',
                    'booking_code',
                ])->toArray();
                $booking['start_at'] = Carbon::createFromDate($booking['start_at'])->format('Y-m-d');
                $booking['end_at'] = Carbon::createFromDate($booking['end_at'])->format('Y-m-d');
                CustomBooking::where('booking_code', $booking['booking_code'])->update($booking);
                return true;
            }
        } catch (\Exception $e) {
            Log::error('Error updating general travelers: ' . $e->getMessage());
        }
    }

    public function deleteCustomBookingAndRelatedData($code): bool
    {
        $customPayment = CustomPayment::filterByUserAgency()->with(['paymentGateway' => function ($q) {
            $q->select('id', 'name');
        }, 'bookingTravelers', 'invoiceTravelers', 'booking'])->select('id', 'payment_gateway_id', 'payment_code', 'payment_flag', 'title', 'currency', 'amount', 'status', 'created_at as booked_at')
            ->where('payment_code', $code)
            ->first();

        if (!$customPayment) {
            return false;
        }

        try{
            DB::beginTransaction();
            // Delete travelers
            $customPayment->bookingTravelers()->delete();
            $customPayment->invoiceTravelers()->delete();
            
            // Finally delete the payment itself
            $customPayment->delete();

            // Delete the booking
            if($customPayment->booking){
                $customPayment->booking->current_travelers -= 1;
                $customPayment->booking->save();
            }

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error deleting custom payment: ' . $e->getMessage());
            return false;
        }
    }
}
