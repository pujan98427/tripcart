<div>
    <strong class="text-tc_xl block text-center">Booking Summary!</strong>
    <p class="text-center text-tc_xs">Order Number #{{ $booking->booking_id }}</p>
</div>
<table width="100%" cellpadding="0" cellspacing="0" style="font-size: 14px; line-height: 1.7;">
    <tbody>
        <tr>
            <td colspan="2" style="padding-bottom: 12px;">
                <strong class="text-base">Payment Summary:</strong>
            </td>
        </tr>
        <tr>
            <td colspan="2" style="padding-bottom: 4px;">
                <strong>Base Price</strong>
            </td>
        </tr>
        @if ($booking->bookkeepings)
            @foreach ($booking->bookkeepings as $keeping)
                @if ($keeping->accountable_type === 'App\\Models\\TripPriceCategory')
                    <tr>
                        <td valign="top" style="padding-bottom: 4px; font-style: italic;">
                            {{ $keeping->accountable->label }}: {{ $keeping->quantity }} x
                            {{ $currency }}{{ $keeping->base_price }}
                            @if ($keeping->discount_amount > 0)
                                <span class="text-alert-green block">
                                    {{ roundOff(($keeping->discount_amount / ($keeping->base_price + $keeping->discount_amount)) * 100, $booking->agency) }}%
                                    Off
                                </span>
                            @endif
                        </td>
                        <td valign="top" class="text-right" style="padding-bottom: 4px;">
                            <strong>{{ $currency }}{{ $keeping->base_price * $keeping->quantity }}</strong>
                        </td>
                    </tr>
                @endif
            @endforeach
        @endif
        @if ($tripRoomSum > 0)
            <tr>
                <td colspan="2" style="padding-bottom: 4px; padding-top: 4px;">
                    <strong>Accommodation(s)</strong>
                </td>
            </tr>
            @foreach ($booking->bookkeepings as $keeping)
                @if ($keeping->accountable_type === 'App\\Models\\TripRoomSetting')
                    <tr>
                        <td valign="top" style="padding-bottom: 4px; font-style: italic;">
                            {{ $keeping->accountable->globalRoomSetting?->room_type ?? 'Deleted Room' }}:
                            {{ $keeping->quantity }} x
                            {{ $currency }}{{ $keeping->base_price }}
                        </td>
                        <td valign="top" class="text-right" style="padding-bottom: 4px;">
                            <strong>{{ $currency }}{{ $keeping->base_price * $keeping->quantity }}</strong>
                        </td>
                    </tr>
                @endif
            @endforeach
        @endif
        @if ($extraServiceSum > 0)
            <tr>
                <td colspan="2" style="padding-bottom: 4px; padding-top: 4px;">
                    <strong>Add-ons</strong>
                </td>
            </tr>
            @foreach ($booking->bookkeepings as $keeping)
                @if ($keeping->accountable_type === 'App\\Models\\ExtraServiceItem')
                    <tr>
                        <td valign="top" style="padding-bottom: 4px; font-style: italic;">
                            {{ $keeping->accountable ? $keeping->accountable->title : null }}: {{ $keeping->quantity }}
                            x
                            {{ $currency }}{{ $keeping->base_price }}
                        </td>
                        <td valign="top" class="text-right" style="padding-bottom: 4px;">
                            <strong>{{ $currency }}{{ $keeping->base_price * $keeping->quantity }}</strong>
                        </td>
                    </tr>
                @endif
            @endforeach
        @endif
        @if ($insuranceAmt > 0)
            <tr>
                <td colspan="2" style="padding-bottom: 4px; padding-top: 4px;">
                    <strong>Travel Insurance</strong>
                </td>
            </tr>
            <tr>
                <td valign="top" style="padding-bottom: 4px; font-style: italic;">
                    {{ $booking->bookingInsurance?->traveler_count ?? '' }}
                    {{ $booking->bookingInsurance?->insurance_plan_name }}
                    x
                    {{ $currency }}{{ $booking->bookingInsurance?->insurance_price_per_traveler }}
                </td>
                <td valign="top" class="text-right" style="padding-bottom: 4px;">
                    <strong>{{ $currency }}{{ $booking->bookingInsurance?->insurance_total }}</strong>
                </td>
            </tr>
        @endif
        <tr>
            <td colspan="2" style="padding-bottom: 12px; padding-top: 6px;">
                <hr class="border-base-30">
            </td>
        </tr>
        @if ($showBookingFee && $bookingFeeAmount > 0)
            <tr>
                <td valign="top" style="padding-bottom: 4px;">
                    {{ $bookingFeeLabel }}
                </td>
                <td valign="top" class="text-right" style="padding-bottom: 4px;">
                    <strong>{{ $currency }}{{ $bookingFeeAmount }}</strong>
                </td>
            </tr>
        @endif
        @if (!blank($booking->coupon_discount))
            <tr>
                <td valign="top" style="padding-bottom: 4px;" class="text-alert-green">
                    Coupon Discount
                </td>
                <td valign="top" class="text-right text-alert-green" style="padding-bottom: 4px;">
                    <strong>-{{ $currency }}{{ $booking->coupon_discount }}</strong>
                </td>
            </tr>
        @endif
        <tr>
            <td colspan="2" style="padding-bottom: 12px; padding-top: 4px;">
                <table width="100%" cellpadding="0" cellspacing="0" style="background-color: rgba(17, 19, 34, 0.06);border-radius: 40px; font-size: 16px; padding: 8px 16px;">
                    <tr>
                        <td width="50%">
                            <strong>Total</strong>
                        </td>
                        <td width="50%" class="text-right">
                            <strong>{{ $currency }}{{ $booking->amount }}</strong>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td colspan="2" style="padding-bottom: 12px;">
                <strong class="text-base">Booking Details:</strong>
            </td>
        </tr>
        <tr>
            <td valign="top" style="padding-bottom: 4px;">
                Date of Booking:
            </td>
            <td valign="top" class="text-right" style="padding-bottom: 4px;">
                <strong>{{ $booking->created_at->format('d M, Y') }}</strong>
            </td>
        </tr>
        <tr>
            <td valign="top" style="padding-bottom: 6px;">
                Total:
            </td>
            <td valign="top" class="text-right" style="padding-bottom: 4px;">
                <strong>{{ $currency }}{{ $booking->amount }}</strong>
            </td>
        </tr>
        @if ($booking->deposit_amount and $booking->deposit_amount > 0)
            <tr>
                <td valign="top" style="padding-bottom: 4px;">
                    Deposit Amount:
                </td>
                <td valign="top" class="text-right" style="padding-bottom: 4px;">
                    <strong>{{ $currency }}{{ $booking->deposit_amount }}</strong>
                </td>
            </tr>
        @endif
        <tr>
            <td valign="top" style="padding-bottom: 4px;">
                Payment Method:
            </td>
            <td valign="top" class="text-right" style="padding-bottom: 4px;">
                <strong>{{ $paymentProcessor }}</strong>
            </td>
        </tr>
        @if ($booking->group_size)
            <tr>
                <td valign="top" style="padding-bottom: 4px;">
                    Group Size:
                </td>
                <td valign="top" class="text-right" style="padding-bottom: 4px;">
                    <strong>{{ $booking->group_size }}</strong>
                </td>
            </tr>
        @endif
        @if ($booking->package_name)
            <tr>
                <td valign="top" style="padding-bottom: 4px;">
                    Package:
                </td>
                <td valign="top" class="text-right" style="padding-bottom: 4px;">
                    <strong>{{ $booking->package_name }}</strong>
                </td>
            </tr>
        @endif
        <tr>
            <td colspan="2" style="padding-bottom: 12px; padding-top: 6px;">
                <hr class="border-base-30">
            </td>
        </tr>
        <tr>
            <td colspan="2" style="padding-bottom: 12px;">
                <strong class="text-base">{{ $trip->name }}</strong>
            </td>
        </tr>
        @if ($trip && isset($trip->type) && $trip->type == 'single day')
            <tr>
                <td valign="top" style="padding-bottom: 4px;">
                    Start Date:
                </td>
                <td valign="top" class="text-right" style="padding-bottom: 4px;">
                    <strong>
                        @if ($booking->bookingDate)
                            {{ \Carbon\Carbon::parse($booking->bookingDate->date)->format('d M, Y (D)') }}
                        @else
                            {{ $booking->starts_at?$booking->starts_at->format('j M, Y (D)'):$booking->start_at }}
                        @endif
                    </strong>
                </td>
            </tr>
            <tr>
                <td valign="top" style="padding-bottom: 4px;">
                    Duration:
                </td>
                <td valign="top" class="text-right" style="padding-bottom: 4px;">
                    <strong>{{ $trip->hours ? "$trip->hours hrs" : '' }} {{ $trip->minutes ? "$trip->minutes min" : '' }}</strong>
                </td>
            </tr>
            @if ($booking->bookingDate && $booking->bookingDate->time)
                <tr>
                    <td valign="top" style="padding-bottom: 4px;">
                        Time:
                    </td>
                    <td valign="top" class="text-right" style="padding-bottom: 4px;">
                        <strong>{{ \Carbon\Carbon::parse($booking->bookingDate->time)->format('h:i A') }}</strong>
                    </td>
                </tr>
            @endif
        @else
            <tr>
                <td valign="top" style="padding-bottom: 4px;">
                    Starts on:
                </td>
                <td valign="top" class="text-right" style="padding-bottom: 4px;">
                    <strong>
                        {{ $booking->starts_at?$booking->starts_at->format('j M, Y (D)'):$booking->start_at }}
                    </strong>
                </td>
            </tr>
            <tr>
                <td valign="top" style="padding-bottom: 4px;">
                    Ends on:
                </td>
                <td valign="top" class="text-right" style="padding-bottom: 4px;">
                    <strong>
                        {{ \Carbon\Carbon::parse($endsOn)->format('j M, Y (D)') }}
                    </strong>
                </td>
            </tr>
        @endif
        <tr>
            <td colspan="2" style="padding-bottom: 12px; padding-top: 6px;">
                <hr class="border-base-30">
            </td>
        </tr>
        @foreach ($booking->travellers as $traveller)
            <tr>
                <td colspan="2" style="padding-bottom: 8px; padding-top: 4px;" class="text-base">
                <strong class="text-base">Traveler {{ $loop->iteration }}
                    @if ($traveller->email || $loop->index === 0)
                        <span>(Lead Traveler)</span>
                    @endif
                </strong>
                </td>
            </tr>
            @if (! $traveller->is_dynamic_traveller)
                @if (isset($traveller->honorific) || (isset($traveller->full_name) && !empty($traveller->full_name)))
                    <tr>
                        <td valign="top" style="padding-bottom: 4px;">
                            Full Name:
                        </td>
                        <td valign="top" class="text-right" style="padding-bottom: 4px;">
                            <strong>
                            {{ isset($traveller->honorific) ? $traveller->honorific : '' }}
                            {{ isset($traveller->full_name) ? $traveller->full_name : '' }}
                            </strong>
                        </td>
                    </tr>
                @endif
                @if (isset($traveller->phone) && $traveller->phone)
                    <tr>
                        <td valign="top" style="padding-bottom: 4px;">
                            Phone:
                        </td>
                        <td valign="top" class="text-right" style="padding-bottom: 4px;">
                            <strong>{{ $traveller->phone }}</strong>
                        </td>
                    </tr>
                @endif
                @if (isset($traveller->dob) && $traveller->dob)
                    <tr>
                        <td valign="top" style="padding-bottom: 4px;">
                            Date of Birth:
                        </td>
                        <td valign="top" class="text-right" style="padding-bottom: 4px;">
                            <strong>
                                {{ $traveller->dob->format('j M, Y') }}
                            </strong>
                        </td>
                    </tr>
                @endif
                @if (isset($traveller->email) && $traveller->email)
                    <tr>
                        <td valign="top" style="padding-bottom: 4px;">
                            Email Address:
                        </td>
                        <td valign="top" class="text-right" style="padding-bottom: 4px;">
                            <strong>{{ $traveller->email }}</strong>
                        </td>
                    </tr>
                @endif
                @if (isset($traveller->nationality) && $traveller->nationality)
                    <tr>
                        <td valign="top" style="padding-bottom: 4px;">
                            Nationality:
                        </td>
                        <td valign="top" class="text-right" style="padding-bottom: 4px;">
                            <strong>{{ $traveller->nationality }}</strong>
                        </td>
                    </tr>
                @endif
            @else
                @php
                    $flattenedFields = mapCustomTravellerInfo($traveller) ?? [];
                @endphp
                @foreach ($flattenedFields as $field)
                    <tr>
                        <td valign="top" style="padding-bottom: 4px;">
                            @if ($field['label'])
                                {{ $field['label'] }}:
                            @elseif ($field['groupLabel'])
                                {{ $field['groupLabel'] }}:
                            @else
                                -
                            @endif
                        </td>
                        <td valign="top" class="text-right" style="padding-bottom: 4px;">
                            @php
                                $value = $field["value"] ?? '';
                            @endphp
                            <strong>{{ is_array($value) ? implode(', ', $value) : $value }}</strong>
                        </td>
                    </tr>
                @endforeach
            @endif
        @endforeach
        <tr>
            <td colspan="2" style="padding-bottom: 12px; padding-top: 6px;">
                <hr class="border-base-30">
            </td>
        </tr>
        @if ($booking->customer_note)
            <tr>
                <td colspan="2" style="padding-bottom: 4px;">
                    <strong class="text-base">Special Requests/Comments</strong>
                </td>
            </tr>
            <tr>
                <td colspan="2" class="text-tc_xs" style="padding-bottom: 12px;">
                    {{ $booking->customer_note }}
                </td>
            </tr>
            <tr>
                <td colspan="2" style="padding-top: 6px;">
                    <hr class="border-base-30">
                </td>
            </tr>
        @endif
    </tbody>
</table>
