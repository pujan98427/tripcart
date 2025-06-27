<?php

namespace App\Http\Resources;

use App\Models\BookingTraveller;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Str;

class BookingShowResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $bookingDate = [];
        if ($this->bookingDate) {
            $bookingDate = [
                'date' => Carbon::parse($this->bookingDate->date)->format('d M, Y (D)'),
                'time' => $this->bookingDate->time ? Carbon::parse($this->bookingDate->time)->format('h:i A') : null,
            ];
        }
        $bookingPayment = in_array($this->status, ['Started', 'Pending', 'Processing']) ? $this->incompletedPayment : $this->completedPayment;
      
        return [
            'trip'                       => [
                'name'            => $this->trip->name,
                'type'            => $this->trip->type,
                'hours'           => $this->trip->hours,
                'minutes'         => $this->trip->minutes,
                'slug'            => $this->trip->slug,
                'duration'        => $this->trip->duration_value_day . ' ' . Str::plural(
                    $this->trip->duration_type,
                    $this->trip->duration_value_day
                ),
                'group_discount'  => $this->trip->group_discount,
                'group_discounts' => $this->trip->groupDiscounts->map(function ($discount) {
                    return [
                        'min'                    => $discount->min_person,
                        'max'                    => $discount->max_person,
                        'price'                  => $discount->price,
                        'trip_price_category_id' => $discount->discountable->trip_price_category_id ?? null,
                    ];
                })->groupBy('trip_price_category_id'),
            ],
            'date'                       => [
                'booked' => $this->created_at->format('d M, Y'),
                'start'  => $this->starts_at->format('d M, Y'),
                'end'    => $this->ends_at ? $this->ends_at->format('d M, Y') : $this->provisionEndDate(
                    $this->starts_at,
                    $this->trip->duration_value_day,
                    $this->trip->duration_type
                ),
            ],
            'travelers'                  => [
                'leader' => $this->provisionTripLeader($this->leadTraveller),
                'total'  => $this->travellers->count(),
                'price_per_traveller' => $this->price_per_traveller,
                'list'   => $this->travellers->map(function (BookingTraveller $traveller) {
                    $travelerData=[];
                    if(!$traveller->is_dynamic_traveller){
                        $travelerData=[
                            'id'         => $traveller->id,
                            'honorific'  => !empty($traveller->honorific) ? $traveller->honorific : '',
                            'name'       => !empty($traveller->full_name) ? $traveller->full_name : '',
                            'first_name' => !empty($traveller->full_name) ? explode(' ', $traveller->full_name)[0] : '',
                            'last_name'  => !empty($traveller->full_name) && count(explode(' ', $traveller->full_name)) > 1 ? explode(' ', $traveller->full_name)[1] : '',
                            'email'      => !empty($traveller->email) ? $traveller->email : '',
                            'phone'      => !empty($traveller->phone) ? $traveller->phone : '',
                            'dob'        => [
                                'day'   => isset($traveller->dob) ? $traveller->dob->format('d') : '',
                                'month' => isset($traveller->dob) ? $traveller->dob->format('m') : '',
                                'year'  => isset($traveller->dob) ? $traveller->dob->format('Y') : '',
                            ],
                            'child'      => isset($traveller->dob) && $traveller->dob->age < 18,
                            'adult'      => isset($traveller->dob) && $traveller->dob->age >= 18,
                            'country'    => !empty($traveller->nationality) ? $traveller->nationality : '',
                            'category'   => !empty($traveller->category?->label) ? $traveller->category->label : ''
                        ];
                    }
                    $additionalInfo = null;
                    $nameWithValues = [];
                    if($traveller->is_dynamic_traveller){
                        $travellerFieldInfo = mapTravellerFieldInfo($traveller);
                        $additionalInfo = $travellerFieldInfo['mappedFields'];
                        $nameWithValues = $travellerFieldInfo['nameWithValues'];
                    }
                    return $travelerData + $nameWithValues + [
                        'id'         => $traveller->id,
                        'leader'     => isset($this->leadTraveller->id) && $this->leadTraveller->id == $traveller->id,
                        'trip_price_category_id' => $traveller->trip_price_category_id,
                        'additional_info' => $additionalInfo,
                    ];
                }),
            ],
            "booking_id"                 => $this->booking_id ?? $this->slug,
            'package_name'               => $this->package_name,
            'note'                       => $this->note,
            'customer_note'              => $this->customer_note,
            'status'                     => $this->status,
            'payment'                    => $this->provisionPayment($this->completedPayment),
            'incompletepayment'          => $this->provisionPayment($this->incompletedPayment),
            'deposit_amount'             => $this->deposit_amount,
            'bookingDate'                => $bookingDate,
            'is_payment_settled'         => $this->is_payment_settled,
            'amount'                     => $this->amount,
            'manually_completed'         => $this->manually_completed,
            'manually_completed_by_user' => $this->manuallyCompletedByUser ? $this->manuallyCompletedByUser->full_name : null,
            'manually_completed_at'      => $this->manually_completed_at ? $this->manually_completed_at->format('F d, Y') : null,
            'coupon_discount'            => $this->coupon_discount,
            'discount_on_full_payment'   => $this->discount_on_full_payment,
            'is_status_updated'          => $bookingPayment->is_status_updated,
            'status_updated_at'          => $bookingPayment->status_updated_at ? Carbon::parse($bookingPayment->status_updated_at)->format('d M, Y') : null,
            'status_updated_by_user'     => $this->user ? $this->user->full_name : null,
        ];
    }

    private function provisionEndDate(Carbon $date, int $time, string $type): string
    {
        if (strtolower($type) === 'day') {
            return $date->addDays($time)->format('d M, Y');
        }

        return $date->addHours($time)->format('d M, Y');
    }

    private function provisionTripLeader(?BookingTraveller $leader): array
    {
        if (!$leader) {
            return [];
        }

        return [
            'name'        => $leader->honorific . ' ' . $leader->full_name,
            'email'       => $leader->email ?? '',
            'phone'       => $leader->phone ?? '',
            'nationality' => $leader->nationality ?? '',
            'updated'     => $leader->updated_at->format('d M, Y'),
        ];
    }

    private function provisionPayment(?Payment $payment): array
    {
        if (!$payment) {
            return [];
        }
        $totalAmount = $this->subtotal - $this->discount;

        return [
            'id'         => $payment->id,
            'status'     => $payment->status ? ucfirst($payment->status->value) : 'Unpaid',
            'vendor'     => $payment->paymentGateway ? $payment->paymentGateway->name : 'Unknown',
            'total'      => (int) $totalAmount,
            'paid'       => (int) $this->paid_amount,
            'due_amount' => (int) $totalAmount - (int) $this->paid_amount,
            'updated'    => $payment->updated_at->format('d M, Y'),
        ];
    }
}
