<div class="hr mt-5 mb-6"></div>
<strong class="text-6xl block text-center">Booking Summary!</strong>
<p class="  mt-2 text-center">Order Number #{{ $booking->booking_id }}</p>
<div class="hr mt-6 mb-8"></div>
<div class="space-y-4 bg-primary-10 rounded-lg p-6">
    <strong class="text-tc_lg text-left block ">Payment Summary:</strong>
    <div class="">
        <strong class="font-medium">Base Price</strong>
        @if ($booking->bookkeepings)
            @foreach ($booking->bookkeepings as $keeping)
                @if ($keeping->accountable_type === 'App\\Models\\TripPriceCategory')
                    <p class="flex">
                        <span class="block text-base-70 text-sm mt-1 w-2/4">
                            {{ $keeping->accountable->label }}: {{ $keeping->quantity }} x
                            {{ $currency }}{{ $keeping->base_price }}
                            @if ($booking->discount > 0 && $keeping->base_price > 0)
                                <span class="text-alert-green block">
                                    {{ roundOff(($keeping->discount_amount / ($keeping->base_price + $keeping->discount_amount)) * 100, $booking->agency) }}%
                                    Off
                                </span>
                            @endif
                        </span>
                        <strong class="text-base-100 w-2/4 text-right">
                            {{ $currency }}{{ $keeping->base_price * $keeping->quantity }}
                        </strong>
                    </p>
                @endif
            @endforeach
        @endif
    </div>
    @if ($extraServiceSum > 0)
        <div class="">
            <strong class="font-medium">Add-ons</strong>
            @foreach ($booking->bookkeepings as $keeping)
                @if ($keeping->accountable_type === 'App\\Models\\ExtraServiceItem')
                    <p class="flex justify-between">
                        <span class="block text-sm text-base-70 mt-1">
                            {{ $keeping->accountable ? $keeping->accountable->title : null }}: {{ $keeping->quantity }}
                            x
                            {{ $currency }}{{ $keeping->base_price }}
                        </span>
                        <strong class="text-base-100 w-2/4 text-right">
                            {{ $currency }}{{ $keeping->base_price * $keeping->quantity }}
                        </strong>
                    </p>
                @endif
            @endforeach
        </div>
    @endif
    @if ($tripRoomSum > 0)
        <div class="">
            <strong class="font-medium">Accommodation(s)</strong>
            @foreach ($booking->bookkeepings as $keeping)
                @if ($keeping->accountable_type === 'App\\Models\\TripRoomSetting')
                    <p class="flex justify-between">
                        <span class="block text-sm text-base-70 mt-1 w-2/4">
                            {{ $keeping->accountable->globalRoomSetting?->room_type ?? 'Deleted Room' }}:
                            {{ $keeping->quantity }} x
                            {{ $currency }}{{ $keeping->base_price }}
                        </span>
                        <strong class="text-base-100 w-2/4 text-right">
                            {{ $currency }}{{ $keeping->base_price * $keeping->quantity }}
                        </strong>
                    </p>
                @endif
            @endforeach
        </div>
    @endif
    @if ($showBookingFee && $bookingFeeAmount > 0)
        <div class="flex justify-between">
            <p class=" text-sm w-2/4">
                {{ $bookingFeeLabel }}
            </p>
            <strong class="text-base-100 w-2/4 text-right">
                {{ $currency }}{{ $bookingFeeAmount }}
            </strong>
        </div>
    @endif
    @if (!blank($booking->coupon_discount) && $booking->coupon_discount > 0)
        <div class="flex justify-between">
            <p class=" text-sm w-2/4">
                Coupon Discount
            </p>
            <strong class="text-base-100 w-2/4 text-right">
                -{{ $currency }}{{ $booking->coupon_discount }}
            </strong>
        </div>
    @endif
    @if (!blank($booking->discount_on_full_payment) && $booking->discount_on_full_payment > 0)
        <div class="flex justify-between">
            <p class=" text-sm w-2/4">
                Discount
            </p>
            <strong class="text-base-100 w-2/4 text-right">
                -{{ $currency }}{{ $booking->discount_on_full_payment }}
            </strong>
        </div>
    @endif
    <div class="flex   ">
        <strong class="w-2/4">Total Price</strong>
        <strong class="w-2/4 text-right">
            {{ $currency }}{{ $booking->amount }}
        </strong>
    </div>
</div>
<div class="hr mt-6 mb-8"></div>
<div class="bg-primary-10 rounded-lg p-6">
    <strong class="text-tc_lg text-center block mb-6">Booking Details:</strong>
    <div class="space-y-4">
        <div class="flex">
            <p class="text-base-70 w-2/4 leading-[1.5] flex">
                <span class="mr-3 ">
                    <img src='{{ asset('images/calendar-date.png') }}' alt="" srcset="">
                </span>
                Date of Booking:
            </p>
            <p class="text-base-100  w-2/4 text-right">
                {{ $booking->created_at->format('d M, Y') }}
            </p>
        </div>
        <div class="flex justify-between">
            <p class="text-base-70 w-2/4 leading-[1.5] flex">
                <span class="mr-3">
                    <img src='{{ asset('images/receipt-check.png') }}' alt="" srcset="">
                </span>
                Total:
            </p>
            <p class=" text-base-100 w-2/4 text-right">
                {{ $currency }}{{ $booking->amount }}
            </p>
        </div>
        @if ($booking->deposit_amount and $booking->deposit_amount > 0)
            <div class="flex justify-between">
                <p class="text-base-70 w-2/4 leading-[1.5] flex">
                    <span class="mr-3">
                        <img src='{{ asset('images/receipt-check.png') }}' alt="" srcset="">
                    </span>
                    Deposit Amount:
                </p>
                <p class="text-base-100  w-2/4 text-right">
                    {{ $currency }}{{ $booking->deposit_amount }}
                </p>
            </div>
        @endif
        <div class="flex justify-between">
            <p class="text-base-70 w-2/4 leading-[1.5] flex">
                <span class="mr-3">
                    <img src='{{ asset('images/credit-card-02.png') }}' alt="" srcset="">
                </span>
                Payment Method:
            </p>
            <p class=" text-base-100 w-2/4 text-right">{{ $paymentProcessor }}</p>
        </div>
        @if ($booking->group_size)
            <div class="flex justify-between">
                <p class="text-base-70 w-2/4 leading-[1.5] flex">
                    <span class="mr-3">
                        <img src='{{ asset('images/users.png') }}' alt="" srcset="">
                    </span>
                    Group Size:
                </p>
                <p class=" text-base-100 w-2/4 text-right">{{ $booking->group_size }}</p>
            </div>
        @endif
        @if ($booking->package_name)
            <div class="flex justify-between">
                <p class="text-base-70 w-2/4 leading-[1.5] flex">
                    <span class="mr-3">
                        <img src='{{ asset('images/package_img.png') }}' alt="" srcset="">
                    </span>
                    Package:
                </p>
                <p class=" text-base-100 w-2/4 text-right">{{ $booking->package_name }}</p>
            </div>
        @endif
    </div>
</div>
<div class="hr mt-6 mb-8"></div>
<strong class="text-tc_lg leading-[1.5]">
    {{ $trip->name }}
</strong>
@if ($trip->type == 'single day')
    <div class="flex mt-6">
        <div class="w-2/4">
            <span class="text-base-70">Start Date:</span>
            <strong class="mt-2 font-semibold block">
                @if ($booking->bookingDate)
                    {{ \Carbon\Carbon::parse($booking->bookingDate->date)->format('d M, Y (D)') }}
                @else
                    {{ $booking->starts_at ? $booking->starts_at->format('j M, Y (D)') : $booking->start_at }}
                @endif
            </strong>
        </div>
        <div class="text-right">
            <span class="inline-block text-[rgb(var(--primary-color-100))]">
                <img src='{{ asset('images/arrow-right.png') }}' alt="" srcset="">
            </span>
        </div>
        <div class="w-2/4 text-right">
            <span class="text-base-70">Duration:</span>
            <strong class="font-semibold mt-2 block">
                {{ $trip->hours ? "$trip->hours hrs" : '' }} {{ $trip->minutes ? "$trip->minutes min" : '' }}
            </strong>
        </div>
        @if ($booking->bookingDate && $booking->bookingDate->time)
            <div class="text-right">
                <span class="inline-block text-[rgb(var(--primary-color-100))]">
                    <img src='{{ asset('images/arrow-right.png') }}' alt="" srcset="">
                </span>
            </div>
            <div class="w-2/4 text-right">
                <span class="text-base-70">Time:</span>
                <strong class="mt-2 font-semibold block">
                    {{ \Carbon\Carbon::parse($booking->bookingDate->time)->format('h:i A') }}
                </strong>
            </div>
        @endif
    </div>
@else
    <div class="flex mt-6">
        <div class="w-2/4">
            <span class="text-base-70">Starts on:</span>
            <strong class="mt-2 font-semibold block">
                {{ $booking->starts_at ? $booking->starts_at->format('j M, Y (D)') : $booking->start_at }}
            </strong>
        </div>
        <div class="text-right">
            <span class="inline-block text-[rgb(var(--primary-color-100))]">
                <img src='{{ asset('images/arrow-right.png') }}' alt="" srcset="">
            </span>
        </div>
        <div class="w-2/4 text-right">
            <span class="text-base-70">Ends on:</span>
            <strong class="mt-2 font-semibold block">
                {{ \Carbon\Carbon::parse($endsOn)->format('j M, Y (D)') }}
            </strong>
        </div>
    </div>
@endif
<div class=" ">
    @foreach ($booking->travellers as $traveller)
        <p style="margin-top: 24px; padding-top: 16px; padding-bottom: 16px; border-top: 1px solid rgb(220, 223, 234, 1); border-bottom: 1px solid rgb(220, 223, 234, 1);">
            <strong class="text-tc_xl text-base-100">Traveller {{ $loop->iteration }}</strong>
            @if ($traveller->email || $loop->index === 0)
                <span class="text-tc_xl">(Lead Traveller)</span>
            @elseif($traveller->category && $traveller->category->label)
                <span class="text-tc_xl">({{ $traveller->category->label }})</span>
            @endif
        </p>
        @if (! $traveller->is_dynamic_traveller)
            <div class="flex mt-6">
                <div class="w-2/4">
                    @if (isset($traveller->honorific) || (isset($traveller->full_name) && !empty($traveller->full_name)))
                        <div>
                            <span class="text-base-70">Full Name:</span>
                            <strong class="font-semibold block mt-2">
                                {{ isset($traveller->honorific) ? $traveller->honorific : '' }}
                                {{ isset($traveller->full_name) ? $traveller->full_name : '' }}
                            </strong>
                        </div>
                    @endif
                    @if (isset($traveller->phone) && $traveller->phone)
                        <div class="mt-6">
                            <span class="text-base-70">Phone:</span>
                            <strong class="block mt-2">
                                {{ $traveller->phone }}
                            </strong>
                        </div>
                    @endif
                    @if (isset($traveller->dob) && $traveller->dob)
                        <div class="mt-6">
                            <span class="text-base-70 mt-6">Date of Birth:</span>
                            <strong class="block mt-2">
                                {{ $traveller->dob->format('j M, Y') }}
                            </strong>
                        </div>
                    @endif
                </div>
                @if (isset($traveller->email) || isset($traveller->nationality))
                <div class="w-2/4">
                    @if (isset($traveller->email) && $traveller->email)
                        <div>
                            <span class="text-base-70">Email Address:</span>
                            <strong class="block mt-2">
                                {{ $traveller->email }}
                            </strong>
                        </div>
                    @endif
                    @if (isset($traveller->nationality) && $traveller->nationality)
                        <div class="mt-6">
                            <span class="text-base-70">Nationality:</span>
                            <strong class="block mt-2">
                                {{ $traveller->nationality }}
                            </strong>
                        </div>
                    @endif
                </div>
                @endif
            </div>
        @else
            @php
                $flattenedFields = mapCustomTravellerInfo($traveller) ?? [];
            @endphp
            <table class="details-table" role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                @for ($i = 0; $i < count($flattenedFields); $i += 2)
                    <tr>
                        <td width="50%" valign="bottom" style="padding-top: 24px;">
                            @if ($flattenedFields[$i]["groupLabel"] && ($i === 0 || $flattenedFields[$i - 1]["groupLabel"] !== $flattenedFields[$i]["groupLabel"]))
                                <div>
                                    <span>
                                        {{ $flattenedFields[$i]["groupLabel"] }}
                                    </span>
                                </div>
                            @endif
                            @if ($flattenedFields[$i]["label"])
                                <span class="text-tc_sm text-[rgb(var(--base-color-70))]">
                                    {{ $flattenedFields[$i]["label"] }}:
                                </span>
                            @endif
                            <strong class="font-semibold block text-tc_sm text-[rgb(var(--base-color-90))]">
                                @php    
                                    $value = $flattenedFields[$i]["value"] ?? '';
                                @endphp
                                {{ is_array($value) ? implode(', ', $value) : $value }}
                            </strong>
                        </td>
                        @if (isset($flattenedFields[$i + 1]))
                            <td width="50%" valign="bottom" style="padding-top: 24px;">
                                @if ($flattenedFields[$i + 1]["groupLabel"] && ($i + 1 === 0 || $flattenedFields[$i]["groupLabel"] !== $flattenedFields[$i + 1]["groupLabel"]))
                                    <div>
                                        <span>
                                            {{ $flattenedFields[$i + 1]["groupLabel"] }}
                                        </span>
                                    </div>
                                @endif
                                @if ($flattenedFields[$i + 1]["label"])
                                    <span class="text-tc_sm text-[rgb(var(--base-color-70))]">
                                        {{ $flattenedFields[$i + 1]["label"] }}:
                                    </span>
                                @endif
                                <strong class="font-semibold block text-tc_sm text-[rgb(var(--base-color-90))]">
                                    @php
                                        $value = $flattenedFields[$i + 1]["value"] ?? '';
                                    @endphp
                                    {{ is_array($value) ? implode(', ', $value) : $value }}
                                </strong>
                            </td>
                        @endif
                    </tr>
                @endfor
            </table>
        @endif
    @endforeach
</div>
@if ($booking->customer_note)
    <div class="mt-6">
        <span class="text-base-70">Special Requests/Comments</span>
        <strong class="block mt-2">
            {{ $booking->customer_note }}
        </strong>
    </div>
@endif