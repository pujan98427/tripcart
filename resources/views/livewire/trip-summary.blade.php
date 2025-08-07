<div x-data="{ tripType: @entangle('type') }" class="space-y-6 trip-summary-component"
    :class="{
        '  md:flex-[0_0_380px] md:h-full  hidden lg:block ': tripType === 'desktop',
        '': !(tripType === 'desktop')
    }">
    <div class="bg-[rgb(var(--white-color))] shadow-6 py-4  border border-[rgb(var(--base-color-30))] rounded-2xl"
        x-data="{ tourInfo: true }" x-cloak>
        <div class="flex px-6 items-center justify-between filter-toggle cursor-pointer"
            x-on:click="tourInfo = !tourInfo">
            <strong class="font-semibold text-[rgb(var(--base-color-100))]">Tour Details</strong>
            <span class="text-[rgb(var(--base-color-50))] toggle-button transition duration-300 ease-in-out"
                :class="tourInfo ? 'rotate-0' : 'rotate-180'">
                <x-svgs.ChevronDownSvg />
            </span>
        </div>
        <div class="overflow-hidden bg-base-10 mt-4 py-4 px-3 mx-3 rounded-xl transition-all  filter-content duration-[350ms] ease-[cubic-bezier(0.5,0,0,1.25)]"
            x-show="tourInfo">
            <h3 class="text-tc_sm">{{ $trip->name }}</h3>
            <div class="space-y-1.5 mt-4">
                @if ($tripPackageName)
                    <div class="flex items-center gap-4 text-tc_xs lg:gap-12">
                        <label class="max-w-[130px] w-full" for="">{{ translation('package') }}:</label>
                        <span
                            class="flex-1 font-semibold text-[rgb(var(--base-color-100))]">{{ $tripPackageName }}</span>
                    </div>
                @endif

                @if ($trip['type'] == 'single day')
                    @if ($trip->hours || $trip->minutes)
                        <div class="flex items-center gap-4 text-tc_xs lg:gap-12">
                            <label class="max-w-[130px] w-full" for="">{{ translation('duration') }}:</label>
                            <span
                                class="flex-1 font-semibold text-[rgb(var(--base-color-100))]">{{ $trip->hours ? "$trip->hours hrs" : '' }}
                                {{ $trip->minutes ? "$trip->minutes min" : '' }}</span>
                        </div>
                    @endif

                    <div class="flex items-center text-tc_xs gap-4 lg:gap-12">
                        <label class="max-w-[130px] w-full" for="">{{ translation('date') }}:</label>
                        <span class="flex-1 font-semibold text-[rgb(var(--base-color-100))]">
                            {{ \Carbon\Carbon::parse($params['on'])->format('d') }}
                            {{ translation(\Carbon\Carbon::parse($params['on'])->format('M')) }},
                            {{ \Carbon\Carbon::parse($params['on'])->format('Y') }}
                            ({{ translation(\Carbon\Carbon::parse($params['on'])->format('D')) }})
                        </span>
                    </div>

                    @if (isset($params['time']) && $params['time'])
                        <div class="flex items-center gap-4 text-tc_xs lg:gap-12">
                            <label class="max-w-[130px] w-full" for="">{{ translation('time') }}:</label>
                            <span class="flex-1 font-semibold text-[rgb(var(--base-color-100))]">
                                {{ isset($params['time']) && $params['time'] ? Carbon\Carbon::parse($params['time'])->format('h:i A') : '-' }}
                            </span>
                        </div>
                    @endif
                @else
                    @if ($trip->duration_value_day)
                        <div class="flex items-center gap-4 text-tc_xs lg:gap-12">
                            <label class="max-w-[130px] w-full" for="">{{ translation('duration') }}:</label>
                            @if (strtolower($trip->duration_type) === 'day')
                                <span class="flex-1 font-semibold text-[rgb(var(--base-color-100))]">
                                    {{ $trip->duration_value_day }}
                                    {{ $trip->duration_value_day > 1 ? translation('days') : translation('day') }}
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
                        <label class="max-w-[130px] w-full" for="">{{ translation('starts-on') }}:</label>
                        <span class="flex-1 font-semibold text-[rgb(var(--base-color-100))]">
                            @php
                                $exploded_date = explode(' ', $tripDates['start']);
                                $month = explode(',', $exploded_date[1]);
                                $day = trim($exploded_date[3], '()');
                                $start_date =
                                    $exploded_date[0] .
                                    ' ' .
                                    translation($month[0]) .
                                    ', ' .
                                    $exploded_date[2] .
                                    ' (' .
                                    translation($day) .
                                    ')';
                            @endphp
                            {{ $start_date }}
                        </span>
                    </div>

                    <div class="flex items-center gap-4 text-tc_xs lg:gap-12">
                        <label class="max-w-[130px] w-full" for="">{{ translation('ends-on') }}:</label>
                        <span class="flex-1 font-semibold text-[rgb(var(--base-color-100))]">
                            @php
                                $exploded_date = explode(' ', $tripDates['end']);
                                $month = explode(',', $exploded_date[1]);
                                $day = trim($exploded_date[3], '()');
                                $end_date =
                                    $exploded_date[0] .
                                    ' ' .
                                    translation($month[0]) .
                                    ', ' .
                                    $exploded_date[2] .
                                    ' (' .
                                    translation($day) .
                                    ')';
                            @endphp
                            {{ $end_date }}
                        </span>
                    </div>
                @endif
                <div class="flex items-center gap-4 text-tc_xs lg:gap-12">
                    <label class="max-w-[130px] w-full" for="">
                        {{ translation('no-of-travelers') }}:
                    </label>
                    <span class="flex-1 font-semibold text-[rgb(var(--base-color-100))]" id="total-traveller">
                        {{ $this->totalTraveller }}
                    </span>
                    <span class="hidden" id="nomad-traveller">
                        {{ $this->nomadTraveller }}
                    </span>
                </div>
            </div>

        </div>
    </div>
    <div x-data="{
        isSticky: false,
        windowHeight: window.innerHeight,
        divHeight: 0,
        updateSticky() {
            this.divHeight = this.$refs.tripDetails.offsetHeight;
            this.isSticky = this.divHeight + 100 < this.windowHeight;
        },

    }" x-init="updateSticky()" x-resize.window="updateSticky()" x-ref="tripDetails"
        :class="{
            ' sticky top-8 ': isSticky && tripType === 'desktop',
            '': !(isSticky && tripType === 'desktop')
        }">
         
        <div class="bg-[rgb(var(--white-color))] shadow-6 p-6 border border-[rgb(var(--base-color-30))] rounded-2xl">
            <div class="w-full  animate-pulse "  wire:loading>
                <div class=" h-3 max-w-[150px] rounded-2xl w-full bg-gray-200"></div>
                <div class="border-b border-base-30 my-4"></div>
                <div class=" h-3 max-w-[150px] rounded-2xl w-full bg-gray-300 mb-4"></div>
                <div class="space-y-4 ">
                    @for ($i = 0; $i < 4; $i++)
                        <div class=" flex flex-row items-center justify-between gap-6 ">
                            <div class="max-w-[150px] w-full ">
                                <div class=" h-2 rounded-2xl w-full bg-gray-200"></div>
                            </div>
                            <div class="max-w-[100px] w-full ">
                                <div class=" h-3 rounded-2xl w-full bg-gray-300"></div>
                            </div>
                        </div>
                    @endfor
    
                </div>
                <div class="  rounded-full flex items-center justify-between w-full gap-4 bg-gray-200 py-4 px-3 mt-3  ">
                    <div class=" h-2 rounded-2xl max-w-[140px] w-full bg-gray-300"></div>
                    <div class=" h-2 rounded-2xl max-w-[85px] w-full bg-gray-300"></div>
                </div>
            </div>
            <div class="" wire:loading.remove>
                <div class="space-y-2" x-data="{ coupon: false }">
                    @if ($coupon_count > 0)
                        {{-- Coupon discount --}}
                        @if ($selectedCoupon)
                            <?php $selectedCoupon = json_decode($selectedCoupon); ?>
                            <div x-show="@entangle('$selectedCoupon')" x-cloak
                                class="applied-discount-wrapper text-alert-green bg-alert-green/5 text-tc_sm flex items-center justify-between py-2 pl-2 pr-1 gap-4 border border-alert-green rounded"
                                x-transition:enter="transition ease-out duration-300"
                                x-transition:enter-start="opacity-0 transform scale-90"
                                x-transition:enter-end="opacity-100 transform scale-100"
                                x-transition:leave="transition ease-in duration-300"
                                x-transition:leave-start="opacity-100 transform scale-100"
                                x-transition:leave-end="opacity-0 transform scale-90">
                                <div class="flex items-center gap-2 discount-content">
                                    <span
                                        class="inline-flex tick text-white bg-alert-green rounded-full w-8 h-8 items-center justify-center ">
                                        <x-svgs.CheckedSmallSvg />
                                    </span>
                                    <div class="space-y-0.5">
                                        <span
                                            class="block text-tc_sm coupon-code leading-4 font-semibold text-[rgb(var(--base-color-100))]"
                                            id="applied-coupon-code">{{ $selectedCoupon->code ?? '' }}</span>
                                        <span
                                            class="block text-[13px] discount-value leading-4 text-[rgb(var(--base-color-70))]">
                                            @if ($selectedCoupon->value_type == 'fixed')
                                                -{{ $selectedCoupon->currency }}{{ $selectedCoupon->value ?? '' }}
                                            @elseif($selectedCoupon->value_type == 'percentage')
                                                {{ $selectedCoupon->value ?? '' }}% discount
                                                (-{{ $selectedCoupon->currency }}{{ $couponDiscount }})
                                            @endif
                                        </span>
                                    </div>
                                </div>
                                <button class="text-alert-red hover:opacity-80 p-1 close-btn" href="#"
                                    onclick="if(window.updateAlpineState) window.updateAlpineState(true);"
                                    wire:click="removeCoupon,coupon=false ">
                                    <svg width="24" height="25" viewBox="0 0 24 25" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path d="M17 7.41583L7 17.4158M7 7.41583L17 17.4158" stroke="#F04438"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </button>
                            </div>
                        @else
                            <div class="discount-field-wrapper" x-show="@entangle('$selectedCoupon')">
                                <span
                                    class="text-tc_xs leading-6 cursor-pointer text-[rgb(var(--primary-color-100))] font-medium underline underline-offset-4 mb-2"
                                    x-show="!coupon" @click="coupon = !coupon">
                                    {{ translation('have-a-discount-coupon') }}</span>
                                <div class="relative" x-show="coupon" x-cloak
                                    x-transition:enter="transition ease-out duration-300"
                                    x-transition:enter-start="opacity-0 transform scale-90"
                                    x-transition:enter-end="opacity-100 transform scale-100"
                                    x-transition:leave="transition ease-in duration-300"
                                    x-transition:leave-start="opacity-100 transform scale-100"
                                    x-transition:leave-end="opacity-0 transform scale-90">
                                    <input value="" type="text" name="" id=""
                                        placeholder="Add discount code"
                                        class="text-tc_sm coupon-input leading-6 bg-[rgb(var(--base-color-10))] border border-[rgb(var(--base-color-20)] rounded w-full py-3 pl-3.5 pr-16"
                                        wire:model="couponCode" />
                                    <button
                                        class="text-tc_sm coupon-btn text-[rgb(var(--primary-color-100))] leading-6 font-medium px-3.5 py-3 absolute right-0 top-1/2 transform -translate-y-1/2 underline-offset-2 hover:underline hover:underline-offset-4 transition-all duration-300"
                                        onclick="if(window.updateAlpineState) window.updateAlpineState(true);"
                                        wire:click="applyDiscountCoupon" x-click>Apply</button>
                                </div>
    
                            </div>
                        @endif
    
                        <div x-show="@entangle('$couponAlertMessage')" x-transition:enter="transition ease-out duration-300"
                            x-transition:enter-start="opacity-0 transform scale-90"
                            x-transition:enter-end="opacity-100 transform scale-100"
                            x-transition:leave="transition ease-in duration-300"
                            x-transition:leave-start="opacity-100 transform scale-100"
                            x-transition:leave-end="opacity-0 transform scale-90">
                            <p id="coupon-alert-message" class="text-alert-red text-tc_xs my-2">{{ $couponAlertMessage }}</p>
                        </div>
    
                        {{-- Coupon discount end --}}
                    @endif
                   
               
                        <h4 class="text-tc_base">{{ translation('price-details') }}</h4>
                        <div class="border-t border-base-30 "></div>
                        <div class="space-y-1">
                            <label
                                class="text-tc_sm font-semibold block text-[rgb(var(--base-color-100))]">{{ translation('traveler-s') }}:</label>
                            <label class=" block align-middle w-full leading-[1.5] space-y-1" for="">
                                @foreach ($initialPriceForReference as $price)
                                    @if ($travellerDetail[$price['category']] > 0)
                                        <div class="flex  justify-between items-center gap-4 ">
                                            <div class="text-tc_xs" wire:key="{{ strtolower($price['label']) }}">
                                                <div class="{{ $price['discount_percentage'] ? 'has-group-discount' : '' }}">
                                                    <span>
                                                        {{ $price['label']=='Adult' ? translation('adult') : ($price['label']=='Child' ? translation('child') : $price['label']) }}:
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
                                                            {{ translation('off') }}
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
                                    class="text-tc_sm font-semibold block text-[rgb(var(--base-color-100))]">{{ translation('accommodation') }}</label>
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
                                <label class="text-tc_sm font-semibold block">{{ translation('add-ons') }}</label>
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
                                                            form="checkout-form"
                                                            value="{{ $service['service_item_slug'] }}" />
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
        
                        @if ($selectedInsurancePlan && $insuranceTotal > 0)
                            <div class="space-y-1">
                                <label class="text-tc_sm font-semibold block">{{ translation('insurance') ?? 'Insurance' }}</label>
                                <div class="space-y-1">
                                    <div class="flex justify-between gap-4 items-center">
                                        <div class="max-w-[220px]">
                                            <div class="[rgb(var(--base-color-80))] text-tc_xs">
                                                {{ translation('insurance-plan') ?? 'Insurance Plan' }}:
                                                <span class="[rgb(var(--base-color-70))] ">
                                                    {{ $this->totalTraveller }} x
                                                    {{ $currency }}{{ $insurancePricePerTraveler }}
                                                </span>
                                                <input type="hidden" name="insurance_plan_id" form="checkout-form" value="{{ $selectedInsurancePlan }}" />
                                                <input type="hidden" name="insurance_total" form="checkout-form" value="{{ $insuranceTotal }}" />
                                                <input type="hidden" name="insurance_price_per_traveler" form="checkout-form" value="{{ $insurancePricePerTraveler }}" />
                                            </div>
                                        </div>
                                        <span class="font-semibold whitespace-nowrap text-tc_sm text-[rgb(var(--base-color-100))]">
                                            {{ $currency }}{{ $insuranceTotal }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @endif
        
                        <div class="discount justify-between gap-4 text-tc_sm hidden">
                            <label class="max-w-[160px] text-alert-green w-full" for="">
                                {{ translation('discount') }}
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
                                                class="invisible z-10 absolute opacity-0 origin-[50%_0] text-[14px] md:text-[16px] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[250px] sm:max-w-[490px] shadow-9 p-5 text-[rgb(var(--white-color))] bg-[rgb(var(--base-color-90))] font-normal bottom-[calc(100%_+_20px)] rounded-lg block custom-transition">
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
    
                <?php
                    $subtotal = $this->actualSubTotal(true);
                ?>
                @if ($couponDiscount || $fullPaymentDiscountApplied)
                    <div class="border-b border-[rgb(var(--base-color-30))] my-2"></div>
                    <div class="space-y-1">
                        <div class="flex items-center justify-between">
                            <span class="text-tc_sm font-semibold block text-[rgb(var(--base-color-100))]">Subtotal</span>
                            <span class="text-tc_sm font-semibold block text-[rgb(var(--base-color-100))]">
                                {{ $currency }}{{ $subtotal }}
                            </span>
                        </div>
                        @if ($couponDiscount)
                            <div class="flex justify-between items-center gap-4 text-tc_xs leading-6 text-alert-green">
                                <span>
                                    {{ translation('discount') }}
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
                        @endif
                        @if ($fullPaymentDiscountApplied)
                            <div class="flex justify-between items-center gap-4 text-tc_xs leading-6 text-alert-green">
                                <span>
                                    {{ translation('discount') }}
                                    ({{ $fullPaymentDiscountPercent ?? '' }}%)
                                </span>
                                <span class="font-semibold">
                                    - {{ $currency }}{{ $fullPaymentDiscountValue }}
                                </span>
                            </div>
                        @endif
                    </div>
                @endif
    
    
                <div class="flex  justify-between gap-4 bg-base-10 rounded-[60px] py-2.5 px-3 mt-3 mx-[-12px]">
                    <label
                        class=" text-[rgb(var(--base-color-100))] font-semibold {{ !$partialPayment ? 'text-tc_base' : 'text-tc_sm' }}"
                        for="">{{ translation('total') }}: </label>
                    <span
                        class="font-semibold  text-[rgb(var(--base-color-100))] {{ !$partialPayment ? 'text-tc_base' : 'text-tc_sm' }}">
                        {{ $currency }}{{ $this->travellerTotalGrandPrice() }}
                    </span>
                    <input type="hidden" name="amount" value="{{ $this->travellerTotalGrandPrice() }}"
                        form="checkout-form" />
                </div>
    
                @if ($partialPayment)
                    <div class="" x-show="@entangle('partialPayment')"
                        x-transition:enter-start="opacity-0 transform scale-90"
                        x-transition:enter-end="opacity-100 transform scale-100"
                        x-transition:leave="transition ease-in duration-300"
                        x-transition:leave-start="opacity-100 transform scale-100"
                        x-transition:leave-end="opacity-0 transform scale-90">
                        <div class="flex items-center justify-between gap-4 mt-3">
                            <label class="text-tc_xs font-semibold text-[rgb(var(--base-color-100))]"
                                for="">{{ translation('deposit-today') }}:</label>
                            <span class="font-semibold text-tc_base text-[rgb(var(--base-color-100))]">
                                {{ $currency }}{{ $this->depositAmount() }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between gap-4 mt-1">
                            <label class="text-tc_xs" for="">{{ translation('amount-due') }}:</label>
                            <span class="font-semibold text-sm text-[rgb(var(--base-color-100))]">
                                {{ $currency }}{{ $this->travellerTotalGrandPrice() - $this->depositAmount() }}
                            </span>
                        </div>
                    </div>
                @endif

            </div>
        </div>

    </div>

    <div x-data="{ showToast: false, initialized: @entangle('initialized'), displayToast: @entangle('displayToast') }"
        @max-pax-reached.window="showToast = true;  setTimeout(() => { showToast = false }, 5000)" x-cloak>
        <div x-show="showToast && initialized && displayToast" x-transition:enter="transition transform ease-out duration-1000"
            x-transition:enter-start="translate-x-full opacity-0" x-transition:enter-end="translate-x-0 opacity-100"
            x-transition:leave="transition transform ease-in duration-1000"
            x-transition:leave-start="translate-x-0 opacity-100" x-transition:leave-end="translate-x-full opacity-0"
            class="toast-counter-summary fixed right-10 bottom-32 transition-transform duration-300 ease-in-out z-[99999]">
            <div class="rounded py-4 px-6 font-medium text-tc_xs bg-alert-red/10 border border-alert-red">
                <p>{{ translation('you-have-reached-the-maximum-capacity-for-selected-date') ?? 'You have reached the maximum capacity for selected date' }}.
                </p>
            </div>
        </div>
    </div>

</div>
