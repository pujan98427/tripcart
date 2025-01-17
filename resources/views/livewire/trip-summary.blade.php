<div x-data="{
    isSticky: false,
    windowHeight: window.innerHeight,
    divHeight: 0,
    updateSticky() {
        this.divHeight = this.$refs.tripDetails.offsetHeight;
        this.isSticky = this.divHeight + 100 < this.windowHeight;
    },
    tripType: @entangle('type')
}" x-init="updateSticky()" x-resize.window="updateSticky()" x-ref="tripDetails"
    :class="{
        'flex-[0_0_380px] sticky top-8 hidden lg:block': isSticky && tripType === 'desktop',
        '': !(isSticky && tripType === 'desktop')
    }">
    <div class="bg-[rgb(var(--white-color))] shadow-6 p-6 border border-[rgb(var(--base-color-30))] rounded-2xl">
        <div class="flex items-center gap-4">
            <figure class="w-[100px] h-[100px]">
                @if ($trip->defaultImage)
                    <img class="rounded-2xl w-full h-full object-cover" loading="lazy"
                        src="{{ DIRECTORY_SEPARATOR . $trip->defaultImage->image->full_path }}" height="100px"
                        width="100px" alt="{{ $trip->defaultImage->image->title }}" />
                @else
                    <img class="rounded-2xl w-full h-full object-cover" loading="lazy"
                        src="/images/blocks/activities/activities-1.jpg" height="100px" width="100px"
                        alt="fallback-img" />
                @endif
            </figure>
            <h3 class="flex-1 text-tc_sm">{{ $trip->name }}</h3>
        </div>
        <div class="border-b border-[rgb(var(--base-color-30))] my-6"></div>
        <div class="space-y-1.5">
            @if ($trip['type'] == 'single day')
                @if ($trip->hours || $trip->minutes)
                    <div class="flex items-center gap-4 text-tc_xs lg:gap-12">
                        <label class="max-w-[130px] w-full" for="">{{ $translations['Duration'] }}:</label>
                        <span
                            class="flex-1 font-semibold text-[rgb(var(--base-color-100))]">{{ $trip->hours ? "$trip->hours hrs" : '' }}
                            {{ $trip->minutes ? "$trip->minutes min" : '' }}</span>
                    </div>
                @endif

                <div class="flex items-center text-tc_xs gap-4 lg:gap-12">
                    <label class="max-w-[130px] w-full" for="">{{ $translations['Date'] }}:</label>
                    <span class="flex-1 font-semibold text-[rgb(var(--base-color-100))]">
                        {{ \Carbon\Carbon::parse($params['on'])->format('d') }}
                        {{ $translations[\Carbon\Carbon::parse($params['on'])->format('M')] }},
                        {{ \Carbon\Carbon::parse($params['on'])->format('Y') }}
                        ({{ $translations[\Carbon\Carbon::parse($params['on'])->format('D')] }})
                    </span>
                </div>

                @if (isset($params['time']) && $params['time'])
                    <div class="flex items-center gap-4 text-tc_xs lg:gap-12">
                        <label class="max-w-[130px] w-full" for="">{{ $translations['Time'] }}:</label>
                        <span class="flex-1 font-semibold text-[rgb(var(--base-color-100))]">
                            {{ isset($params['time']) && $params['time'] ? Carbon\Carbon::parse($params['time'])->format('h:i A') : '-' }}
                        </span>
                    </div>
                @endif
            @else
                @if ($trip->duration_value_day)
                    <div class="flex items-center gap-4 text-tc_xs lg:gap-12">
                        <label class="max-w-[130px] w-full" for="">{{ $translations['Duration'] }}:</label>
                        @if (strtolower($trip->duration_type) === 'day')
                            <span class="flex-1 font-semibold text-[rgb(var(--base-color-100))]">
                                {{ $trip->duration_value_day }}
                                {{ $trip->duration_value_day > 1 ? $translations['Days'] : $translations['Day'] }}
                            </span>
                        @endif

                        @if (strtolower($trip->duration_type) === 'hour')
                            <span class="flex-1 font-semibold text-[rgb(var(--base-color-100))]">
                                {{ $trip->duration_value_day }}
                                {{ str($trip->duration_type)->plural($trip->duration_value_day) }}
                            </span>
                        @endif
                    </div>
                @endif

                <div class="flex items-center text-tc_xs gap-4 lg:gap-12">
                    <label class="max-w-[130px] w-full" for="">{{ $translations['Starts on'] }}:</label>
                    <span class="flex-1 font-semibold text-[rgb(var(--base-color-100))]">
                        @php
                            $exploded_date = explode(' ', $tripDates['start']);
                            $month = explode(',', $exploded_date[1]);
                            $day = trim($exploded_date[3], '()');
                            $start_date =
                                $exploded_date[0] .
                                ' ' .
                                $translations[$month[0]] .
                                ', ' .
                                $exploded_date[2] .
                                ' (' .
                                $translations[$day] .
                                ')';
                        @endphp
                        {{ $start_date }}
                    </span>
                </div>

                <div class="flex items-center gap-4 text-tc_xs lg:gap-12">
                    <label class="max-w-[130px] w-full" for="">{{ $translations['Ends on'] }}:</label>
                    <span class="flex-1 font-semibold text-[rgb(var(--base-color-100))]">
                        @php
                            $exploded_date = explode(' ', $tripDates['end']);
                            $month = explode(',', $exploded_date[1]);
                            $day = trim($exploded_date[3], '()');
                            $end_date =
                                $exploded_date[0] .
                                ' ' .
                                $translations[$month[0]] .
                                ', ' .
                                $exploded_date[2] .
                                ' (' .
                                $translations[$day] .
                                ')';
                        @endphp
                        {{ $end_date }}
                    </span>
                </div>
            @endif
            <div class="flex items-center gap-4 text-tc_xs lg:gap-12">
                <label class="max-w-[130px] w-full" for="">
                    {{ $translations['No. of Travellers'] }}:
                </label>
                <span class="flex-1 font-semibold text-[rgb(var(--base-color-100))]" id="total-traveller">
                    {{ $this->totalTraveller }}
                </span>
            </div>
        </div>
        <div class="border-b border-[rgb(var(--base-color-30))] my-3"></div>
        <div class="space-y-2">

            {{-- Coupon discount --}}
            @if ($selectedCoupon)
                <?php $selectedCoupon = json_decode($selectedCoupon); ?>
                <div
                    class="applied-discount-wrapper text-alert-green bg-alert-green/5 text-tc_sm flex items-center justify-between py-2 pl-2 pr-1 gap-4 border border-alert-green rounded">
                    <div class="flex items-center gap-2 discount-content">
                        <span class="inline-flex tick">
                            <svg width="32" height="31" viewBox="0 0 32 31" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <mask id="mask0_8335_29141" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="0"
                                    y="0" width="32" height="31">
                                    <path
                                        d="M15.9996 29.8158C17.891 29.8181 19.7642 29.4467 21.5116 28.7229C23.259 27.9991 24.8461 26.9371 26.1818 25.5981C27.5209 24.2623 28.5829 22.6752 29.3067 20.9278C30.0305 19.1804 30.4019 17.3072 30.3996 15.4158C30.4019 13.5244 30.0305 11.6512 29.3067 9.90385C28.5829 8.15646 27.5209 6.56931 26.1818 5.23358C24.8461 3.8945 23.259 2.83254 21.5116 2.10872C19.7642 1.38491 17.891 1.01349 15.9996 1.01583C14.1082 1.01349 12.235 1.38491 10.4876 2.10872C8.74025 2.83254 7.1531 3.8945 5.81738 5.23358C4.47829 6.56931 3.41634 8.15646 2.69252 9.90385C1.9687 11.6512 1.59729 13.5244 1.59962 15.4158C1.59729 17.3072 1.9687 19.1804 2.69252 20.9278C3.41634 22.6752 4.47829 24.2623 5.81738 25.5981C7.1531 26.9371 8.74025 27.9991 10.4876 28.7229C12.235 29.4467 14.1082 29.8181 15.9996 29.8158Z"
                                        fill="white" stroke="white" stroke-width="2" stroke-linejoin="round" />
                                    <path d="M10 15.4158L14 19.4158L22 11.4158" stroke="black" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </mask>
                                <g mask="url(#mask0_8335_29141)">
                                    <path d="M-1.27979 -1.86417H33.2802V32.6958H-1.27979V-1.86417Z" fill="#12B76A" />
                                </g>
                            </svg>
                        </span>
                        <div class="space-y-0.5">
                            <span
                                class="block text-tc_sm coupon-code leading-4 font-semibold text-[rgb(var(--base-color-100))]">{{ $selectedCoupon->code ?? '' }}</span>
                            <span class="block text-[13px] discount-value leading-4 text-[rgb(var(--base-color-70))]">
                                @if ($selectedCoupon->value_type == 'fixed')
                                    -{{ $selectedCoupon->currency }}{{ $selectedCoupon->value ?? '' }}
                                @elseif($selectedCoupon->value_type == 'percentage')
                                    {{ $selectedCoupon->value ?? '' }}% discount
                                    (-{{ $selectedCoupon->currency }}{{ $couponDiscount }})
                                @endif
                            </span>
                        </div>
                    </div>
                    <button class="text-alert-red p-1 close-btn" href="#" wire:click="removeCoupon">
                        <svg width="24" height="25" viewBox="0 0 24 25" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path d="M17 7.41583L7 17.4158M7 7.41583L17 17.4158" stroke="#F04438" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </button>
                </div>
            @else
                <div class="discount-field-wrapper">
                    <span
                        class="text-tc_xs leading-6 text-[rgb(var(--primary-color-100))] font-medium underline underline-offset-4 mb-2">
                        {{ $translations['Have a discount coupon?'] }}</span>
                    <div class="relative">
                        <input value="" type="text" name="" id=""
                            placeholder="Add discount code"
                            class="text-tc_sm coupon-input leading-6 bg-[rgb(var(--base-color-10))] border border-[rgb(var(--base-color-20)] rounded w-full py-3 pl-3.5 pr-16"
                            wire:model="couponCode" />
                        <button
                            class="text-tc_sm coupon-btn text-[rgb(var(--primary-color-100))] leading-6 font-medium px-3.5 py-3 absolute right-0 top-1/2 transform -translate-y-1/2 underline-offset-2 hover:underline hover:underline-offset-4 transition-all duration-300"
                            wire:click="applyDiscountCoupon">Apply</button>
                    </div>

                </div>
            @endif
            @if ($couponAlertMessage)
                <div>
                    <p class="text-alert-red text-tc_xs my-2">{{ $couponAlertMessage }}</p>
                </div>
            @endif
            {{-- Coupon discount end --}}
            <div class="border-b border-[rgb(var(--base-color-30))] !my-3"></div>

            <h4 class="text-tc_base">{{ $translations['Price Details'] }}</h4>
            <div class="space-y-1">
                <label
                    class="text-tc_sm font-semibold block text-[rgb(var(--base-color-100))]">{{ $translations['Traveller(s)'] }}:</label>
                <label class=" block align-middle w-full leading-[1.5] space-y-1" for="">
                    @foreach ($initialPriceForReference as $price)
                        @if ($travellerDetail[$price['category']] > 0)
                            <div class="flex  justify-between items-center gap-4 ">
                                <div class="text-tc_xs" wire:key="{{ strtolower($price['label']) }}">
                                    <div class="{{ $price['discount_percentage'] ? 'has-group-discount' : '' }}">
                                        <span>
                                            {{ $price['label'] }}:
                                        </span>
                                        <span>
                                            {{ $travellerDetail[$price['category']] }}
                                        </span>
                                        {{-- Traveller{{ $travellerDetail[$price["category"]] > 1 ? "s" : "" }} --}}
                                        {{-- @if (count($initialPriceForReference) > 1)
                                                ({{ $price["label"] }})
                                        @endif --}}

                                        x
                                        {{ $currency }}{{ $price['selling_price'] }}

                                        @if ($price['discount_percentage'])
                                            <span
                                                class="bg-alert-green  py-[1px] px-2 text-[12px] align-text-bottom rounded-[32px] font-semibold text-white">
                                                {{ roundOff($price['discount_percentage']) }}%
                                                {{ $translations['Off'] }}
                                            </span>
                                        @endif
                                    </div>
                                    @if ($travellerDetail[$price['category']])
                                        <input type="hidden" name="category[{{ $loop->index }}][category]"
                                            form="checkout-form" value="{{ $price['category'] }}" />
                                        <input type="hidden"
                                            name="category[{{ $loop->index }}][categoryDiscountAmount]"
                                            form="checkout-form" value="{{ $price['discount_amount'] }}" />
                                        <input type="hidden" name="category[{{ $loop->index }}][price]"
                                            form="checkout-form" value="{{ $price['initial_selling_price'] }}" />
                                        <input type="hidden" name="category[{{ $loop->index }}][quantity]"
                                            form="checkout-form"
                                            value="{{ $travellerDetail[$price['category']] }}" />
                                    @endif
                                </div>
                                <span
                                    class="font-semibold whitespace-nowrap text-tc_sm text-[rgb(var(--base-color-100))]">
                                    {{ $currency }}{{ $price['subtotal'] }}
                                </span>
                            </div>
                        @endif
                    @endforeach
                </label>


            </div>


            @if (count($tripRoomsSummary))
                <div class="space-y-1">
                    <label
                        class="text-tc_sm font-semibold block text-[rgb(var(--base-color-100))]">{{ $translations['Accommodation'] }}</label>
                    <div class="space-y-1">
                        @foreach ($tripRoomsSummary as $tripRoom)
                            <div class="flex justify-between items-center gap-4 ">
                                <div class="max-w-[220px]">
                                    <div class="[rgb(var(--base-color-80))] text-tc_xs">
                                        {{ $tripRoom['room_type'] }}:
                                        <span class="[rgb(var(--base-color-70))] ">
                                            {{ $tripRoom['quantity'] }} x
                                            {{ $currency }}{{ $tripRoom['price'] }}
                                        </span>

                                        <input type="hidden" name="trip_rooms[{{ $loop->index }}][global]"
                                            form="checkout-form"
                                            value="{{ $tripRoom['global_room_setting_slug'] }}" />
                                        <input type="hidden" name="trip_rooms[{{ $loop->index }}][price]"
                                            form="checkout-form" value="{{ $tripRoom['price'] }}" />
                                        <input type="hidden" name="trip_rooms[{{ $loop->index }}][quantity]"
                                            form="checkout-form" value="{{ $tripRoom['quantity'] }}" />
                                        <input type="hidden"
                                            name="trip_rooms[{{ $loop->index }}][travellers_count]"
                                            form="checkout-form" value="{{ $tripRoom['travellers_count'] }}" />

                                    </div>
                                </div>
                                <span class="font-semibold text-tc_sm text-[rgb(var(--base-color-100))]">
                                    {{ $currency }}{{ $tripRoom['quantity'] * $tripRoom['price'] }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            @if (count($initialServicesForReference))
                <div class="space-y-1">
                    <label class="text-tc_sm font-semibold block">{{ $translations['Add-ons'] }}</label>
                    <div class="space-y-1">
                        @foreach ($initialServicesForReference as $service)
                            @if ($service['quantity'] > 0)
                                <div class="flex justify-between gap-4 items-center ">
                                    <div class="max-w-[220px]">
                                        <div class="[rgb(var(--base-color-80))] text-tc_xs">
                                            {{ $service['service_title'] }}:
                                            <span class="[rgb(var(--base-color-70))] ">
                                                {{ $service['quantity'] }} x
                                                {{ $currency }}{{ $service['price'] }}
                                            </span>
                                            <input type="hidden" name="extra[{{ $loop->index }}][extra]"
                                                form="checkout-form" value="{{ $service['service_item_slug'] }}" />
                                            <input type="hidden" name="extra[{{ $loop->index }}][price]"
                                                form="checkout-form" value="{{ $service['price'] }}" />
                                            <input type="hidden" name="extra[{{ $loop->index }}][quantity]"
                                                form="checkout-form" value="{{ $service['quantity'] }}" />
                                        </div>
                                    </div>
                                    <span
                                        class="font-semibold whitespace-nowrap text-tc_sm text-[rgb(var(--base-color-100))]">
                                        {{ $currency }}{{ $service['initialServicesForReference'] }}
                                    </span>
                                </div>
                            @endif
                        @endforeach
                    </div>

                </div>
            @endif

            <div class="discount justify-between gap-4 text-tc_sm hidden">
                <label class="max-w-[160px] text-alert-green w-full" for="">
                    {{ $translations['Discount'] }}
                </label>
                <span class="text-alert-green font-semibold text-[rgb(var(--base-color-100))]">
                    {{ $currency }}{{ $travellerDiscount }}
                </span>
                <input type="hidden" name="discount" value="{{ $travellerDiscount }}" form="checkout-form" />
            </div>
            @if ($bookingFee && $bookingFee->show_booking_fee)
                <div class="flex justify-between gap-4">
                    {{-- <div class="basis-[200px] inline-flex items-center gap-1.5"> --}}
                    <span class="inline-flex gap-2 text-tc_xs">
                        {{ $bookingFee->booking_fee_label }}
                        @if ($bookingFee->booking_fee_tooltip)
                            <span class="cursor-pointer text-[rgb(var(--base-color-50))] group relative">
                                <x-svgs.TooltipSvg />
                                <span
                                    class="invisible z-10 absolute opacity-0 origin-[50%_0] text-[16px] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[250px] sm:max-w-[300px] shadow-9 p-5 text-[rgb(var(--white-color))] bg-[rgb(var(--base-color-90))] font-normal bottom-[calc(100%_+_20px)] rounded-lg block custom-transition">
                                    <span
                                        class="border-[12px] -bottom-6 inline-block drop-shadow-1 absolute left-1/2 -translate-x-1/2 border-transparent border-t-base-90"></span>
                                    <span>
                                        {{ $bookingFee->booking_fee_tooltip }}
                                    </span>
                                </span>
                            </span>
                        @endif
                    </span>
                    {{-- </div> --}}
                    <span class="font-semibold whitespace-nowrap text-tc_sm text-[rgb(var(--base-color-100))]">
                        {{ $currency }}{{ $this->travellerBookingFee }}
                    </span>
                    <input type="hidden" name="booking_fee" value="{{ $this->travellerBookingFee }}"
                        form="checkout-form" />
                </div>
            @else
                <input type="hidden" name="booking_fee" value="0" form="checkout-form" />
            @endif
        </div>

        {{-- Discount Coupon --}}
        @if ($couponDiscount)
            <div class="border-b border-[rgb(var(--base-color-30))] my-2"></div>
            <div class="space-y-1">
                <div class="flex items-center justify-between">
                    <span class="text-tc_sm font-semibold block text-[rgb(var(--base-color-100))]">Subtotal</span>
                    <span
                        class="text-tc_sm font-semibold block text-[rgb(var(--base-color-100))]">{{ $currency }}{{ $this->travellerTotalGrandPrice + $couponDiscount ?? '' }}</span>
                </div>
                <div class="flex justify-between items-center gap-4 text-tc_xs leading-6 text-alert-green">
                    <span>
                        {{ $translations['Discount'] }}
                        @if ($selectedCoupon->value_type == 'percentage')
                            ({{ $selectedCoupon->value ?? '' }}%)
                        @endif
                    </span>
                    <span class="font-semibold">
                        @if ($selectedCoupon->value_type == 'fixed')
                            - {{ $selectedCoupon->currency }}{{ $selectedCoupon->value ?? '' }}
                        @elseif($selectedCoupon->value_type == 'percentage')
                            - {{ $selectedCoupon->currency }}{{ $couponDiscount }}
                        @endif
                    </span>
                </div>
            </div>

        @endif

        <div class="border-b border-[rgb(var(--base-color-30))] my-3"></div>
        <div class="flex r justify-between gap-4">
            <label class="text-tc_sm text-[rgb(var(--base-color-100))] font-semibold"
                for="">{{ $translations['Total'] }} </label>
            <span
                class="font-semibold  text-[rgb(var(--base-color-100))] {{ !$partialPayment ? 'text-tc_xl' : 'text-tc_sm' }}">
                {{ $currency }}{{ $this->travellerTotalGrandPrice }}
            </span>
            <input type="hidden" name="amount" value="{{ $this->travellerTotalGrandPrice }}"
                form="checkout-form" />
        </div>

        @if ($partialPayment)
            <div class="border-b border-[rgb(var(--base-color-30))] my-3"></div>
            <div class="flex r justify-between gap-4">
                <label class="text-tc_xs " for="">{{ $translations['Deposit Today'] }}:</label>
                <span class="font-semibold text-tc_xl text-[rgb(var(--base-color-100))]">
                    {{ $currency }}{{ $depositAmount }}
                </span>
            </div>
            <div class="flex r justify-between gap-4 mt-1">
                <label class="text-tc_xs" for="">{{ $translations['Amount Due'] }}:</label>
                <span class="font-semibold text-[rgb(var(--base-color-100))]">
                    {{ $currency }}{{ $this->travellerTotalGrandPrice - $depositAmount }}
                </span>
            </div>
        @endif
    </div>
</div>
