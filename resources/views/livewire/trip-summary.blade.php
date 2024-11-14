<div
    class="{{ $type == "desktop" ? "flex-[0_0_380px] sticky top-8 hidden lg:block" : "" }}"
>
    <div
        class="bg-[rgb(var(--white-color))] shadow-6 p-6 border border-[rgb(var(--base-color-30))] rounded-2xl"
    >
        <div class="flex items-center gap-4">
            <figure class="w-[100px] h-[100px]">
                @if ($trip->defaultImage)
                    <img
                        class="rounded-2xl w-full h-full object-cover"
                        loading="lazy"
                        src="{{ Storage::url(DIRECTORY_SEPARATOR . storageOrigin("gallery", $trip->user_id) . DIRECTORY_SEPARATOR . $trip->defaultImage->image->image) }}"
                        height="100px"
                        width="100px"
                        alt="{{ $trip->defaultImage->image->title }}"
                    />
                @else
                    <img
                        class="rounded-2xl w-full h-full object-cover"
                        loading="lazy"
                        src="/images/blocks/activities/activities-1.jpg"
                        height="100px"
                        width="100px"
                        alt="fallback-img"
                    />
                @endif
            </figure>
            <h3 class="flex-1 text-tc_sm">{{ $trip->name }}</h3>
        </div>
        <div class="border-b border-[rgb(var(--base-color-30))] my-6"></div>
        <div class="space-y-4">
        @if($trip['type']=="single day")
            <div class="flex items-center gap-4 text-tc_sm lg:gap-12">
                <label class="max-w-[130px] w-full" for="">Duration:</label>
                <span class="flex-1 font-semibold">{{ $trip->hours?"$trip->hours hrs":"" }} {{ $trip->minutes?"$trip->minutes mins":"" }}</span>
            </div>

            <div class="flex items-center text-tc_sm gap-4 lg:gap-12">
                <label class="max-w-[130px] w-full" for="">Date:</label>
                <span class="flex-1 font-semibold">
                    {{ \Carbon\Carbon::parse($params['on'])->format('d M, Y (D)') }}
                </span>
            </div>

            <div class="flex items-center gap-4 text-tc_sm lg:gap-12">
                <label class="max-w-[130px] w-full" for="">Time:</label>
                <span class="flex-1 font-semibold">
                {{ isset($params['time']) && $params['time'] ? Carbon\Carbon::parse($params['time'])->format('h:i A') : '-' }}
                </span>
            </div>
        @else
            <div class="flex items-center gap-4 text-tc_sm lg:gap-12">
                <label class="max-w-[130px] w-full" for="">Duration:</label>
                @if (strtolower($trip->duration_type) === "day")
                    <span class="flex-1 font-semibold">
                        {{ $trip->duration_value_day }}
                        {{ str($trip->duration_type)->plural($trip->duration_value_day) }}
                    </span>
                @endif

                @if (strtolower($trip->duration_type) === "hour")
                    <span class="flex-1 font-semibold">
                        {{ $trip->duration_value_day }}
                        {{ str($trip->duration_type)->plural($trip->duration_value_day) }}
                    </span>
                @endif
            </div>

            <div class="flex items-center text-tc_sm gap-4 lg:gap-12">
                <label class="max-w-[130px] w-full" for="">Starts on:</label>
                <span class="flex-1 font-semibold">
                    {{ $tripDates["start"] }}
                </span>
            </div>

            <div class="flex items-center gap-4 text-tc_sm lg:gap-12">
                <label class="max-w-[130px] w-full" for="">Ends on:</label>
                <span class="flex-1 font-semibold">
                    {{ $tripDates["end"] }}
                </span>
            </div>            
        @endif
            <div class="flex items-center gap-4 text-tc_sm lg:gap-12">
                <label class="max-w-[130px] w-full" for="">
                    No. of Travellers:
                </label>
                <span class="flex-1 font-semibold" id="total-traveller">
                    {{ $this->totalTraveller }}
                </span>
            </div>
        </div>
        <div class="border-b border-[rgb(var(--base-color-30))] my-6"></div>
        <div class="space-y-4">
            <h4 class="text-tc_lg">Price Details</h4>
            <div class="flex r justify-between gap-4">
                <label class="max-w-[210px] w-full leading-[1.5]" for="">
                    <span class="text-tc_sm">Base Price</span>
                    {{-- <span>{{ $this->totalTraveller }}</span> --}}
                    @foreach ($initialPriceForReference as $price)
                        @if ($travellerDetail[$price["category"]] > 0)
                            <div
                                class="text-tc_xs"
                                wire:key="{{ strtolower($price["label"]) }}"
                            >
                                <div>
                                    <span>
                                        {{ $travellerDetail[$price["category"]] }}
                                    </span>
                                    Traveller{{ $travellerDetail[$price["category"]] > 1 ? "s" : "" }}
                                    @if (count($initialPriceForReference) > 1)
                                            ({{ $price["label"] }})
                                    @endif

                                    x
                                    {{ $currency }}{{ $price["selling_price"] }}
                                    @if ($price["discount_percentage"])
                                        <span class="text-alert-green block">
                                            ({{ $price["discount_percentage"] }}%
                                            off)
                                        </span>
                                    @endif
                                </div>
                                @if ($travellerDetail[$price["category"]])
                                    <input
                                        type="hidden"
                                        name="category[{{ $loop->index }}][category]"
                                        form="checkout-form"
                                        value="{{ $price["category"] }}"
                                    />
                                    <input
                                        type="hidden"
                                        name="category[{{ $loop->index }}][categoryDiscountAmount]"
                                        form="checkout-form"
                                        value="{{ $price["discount_amount"] }}"
                                    />
                                    <input
                                        type="hidden"
                                        name="category[{{ $loop->index }}][price]"
                                        form="checkout-form"
                                        value="{{ $price["initial_selling_price"] }}"
                                    />
                                    <input
                                        type="hidden"
                                        name="category[{{ $loop->index }}][quantity]"
                                        form="checkout-form"
                                        value="{{ $travellerDetail[$price["category"]] }}"
                                    />
                                @endif
                            </div>
                        @endif
                    @endforeach
                </label>
                <span class="font-semibold whitespace-nowrap text-tc_sm">
                    {{ $currency }}{{ $this->travellerSubTotalPrice }}
                </span>
            </div>
            <div class="space-y-2">
                @foreach ($initialServicesForReference as $service)
                    @if ($service["quantity"] > 0)
                        <div class="flex justify-between gap-4 mt-4">
                            <div class="max-w-[220px]">
                                <div
                                    class="[rgb(var(--base-color-80))] text-tc_xs"
                                >
                                    {{ $service["service_title"] }}
                                    <span
                                        class="[rgb(var(--base-color-80))] pt-1"
                                    >
                                        {{ $service["quantity"] }} x
                                        {{ $currency }}{{ $service["price"] }}
                                    </span>
                                    <input
                                        type="hidden"
                                        name="extra[{{ $loop->index }}][extra]"
                                        form="checkout-form"
                                        value="{{ $service["service_item_slug"] }}"
                                    />
                                    <input
                                        type="hidden"
                                        name="extra[{{ $loop->index }}][price]"
                                        form="checkout-form"
                                        value="{{ $service["price"] }}"
                                    />
                                    <input
                                        type="hidden"
                                        name="extra[{{ $loop->index }}][quantity]"
                                        form="checkout-form"
                                        value="{{ $service["quantity"] }}"
                                    />
                                </div>
                            </div>
                            <span
                                class="font-semibold whitespace-nowrap text-tc_sm"
                            >
                                {{ $currency }}{{ $service["initialServicesForReference"] }}
                            </span>
                        </div>
                    @endif
                @endforeach
            </div>

            <div class="space-y-2">
                @foreach ($tripRoomsSummary as $tripRoom)
                    <div class="flex justify-between gap-4 mt-4">
                        <div class="max-w-[220px]">
                            <div class="[rgb(var(--base-color-80))] text-tc_xs">
                                {{ $tripRoom["room_type"] }}
                                <span class="[rgb(var(--base-color-80))] pt-1">
                                    {{ $tripRoom["quantity"] }} x
                                    {{ $currency }}{{ $tripRoom["price"] }}
                                </span>

                                <input
                                    type="hidden"
                                    name="trip_rooms[{{ $loop->index }}][global]"
                                    form="checkout-form"
                                    value="{{ $tripRoom["global_room_setting_slug"] }}"
                                />
                                <input
                                    type="hidden"
                                    name="trip_rooms[{{ $loop->index }}][price]"
                                    form="checkout-form"
                                    value="{{ $tripRoom["price"] }}"
                                />
                                <input
                                    type="hidden"
                                    name="trip_rooms[{{ $loop->index }}][quantity]"
                                    form="checkout-form"
                                    value="{{ $tripRoom["quantity"] }}"
                                />
                            </div>
                        </div>
                        <span class="font-semibold text-tc_sm">
                            {{ $currency }}{{ $tripRoom["quantity"] * $tripRoom["price"] }}
                        </span>
                    </div>
                @endforeach
            </div>

            <div class="discount justify-between gap-4 text-tc_sm hidden">
                <label class="max-w-[160px] text-alert-green w-full" for="">
                    Discount
                </label>
                <span class="text-alert-green font-semibold">
                    {{ $currency }}{{ $travellerDiscount }}
                </span>
                <input
                    type="hidden"
                    name="discount"
                    value="{{ $travellerDiscount }}"
                    form="checkout-form"
                />
            </div>
            @if ($bookingFee && $bookingFee->show_booking_fee)
                <div class="flex justify-between gap-4">
                    {{-- <div class="basis-[200px] inline-flex items-center gap-1.5"> --}}
                        <span
                            class="inline-flex gap-2 text-tc_xs"
                        >
                            {{ $bookingFee->booking_fee_label }}
                            @if ($bookingFee->booking_fee_tooltip)
                                <span
                                    class="cursor-pointer text-[rgb(var(--base-color-50))] group relative"
                                >
                                    <x-svgs.TooltipSvg />
                                    <span
                                        class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[250px] sm:max-w-[300px] shadow-9 p-5 text-[rgb(var(--white-color))] bg-[rgb(var(--base-color-90))] font-normal bottom-[calc(100%_+_20px)] rounded-lg block transition-[all_.2s_cubic-bezier(0.5,0,0,1.25),opacity_.15s_ease-out]"
                                    >
                                        <span
                                            class="border-[12px] -bottom-6 inline-block drop-shadow-1 absolute left-1/2 -translate-x-1/2 border-transparent border-t-base-90"
                                        ></span>
                                        <span>
                                            {{ $bookingFee->booking_fee_tooltip }}
                                        </span>
                                    </span>
                                </span>
                            @endif
                        </span>
                    {{-- </div> --}}
                    <span class="font-semibold whitespace-nowrap text-tc_sm">
                        {{ $currency }}{{ $this->travellerBookingFee }}
                    </span>
                    <input
                        type="hidden"
                        name="booking_fee"
                        value="{{ $this->travellerBookingFee }}"
                        form="checkout-form"
                    />
                </div>
            @else
                <input
                    type="hidden"
                    name="booking_fee"
                    value="0"
                    form="checkout-form"
                />
            @endif
        </div>
        <div class="border-b border-[rgb(var(--base-color-30))] my-6"></div>
        <div class="flex r justify-between gap-4">
            <label class="font-semibold" for="">Total Price</label>
            <span class="font-semibold text-tc_sm">
                {{ $currency }}{{ $this->travellerTotalGrandPrice }}
            </span>
            <input
                type="hidden"
                name="amount"
                value="{{ $this->travellerTotalGrandPrice }}"
                form="checkout-form"
            />
        </div>

        @if ($partialPayment)
            <div class="border-b border-[rgb(var(--base-color-30))] my-6"></div>
            <div class="flex r justify-between gap-4">
                <label class="font-semibold" for="">Deposit Today:</label>
                <span class="font-semibold">
                    {{ $currency }}{{ $depositAmount }}
                </span>
            </div>

            <div class="border-b border-[rgb(var(--base-color-30))] my-6"></div>
            <div class="flex r justify-between gap-4">
                <label class="font-semibold" for="">Amount Due:</label>
                <span class="font-semibold">
                    {{ $currency }}{{ $this->travellerTotalGrandPrice - $depositAmount }}
                </span>
            </div>
        @endif
    </div>
</div>
