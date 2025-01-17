<div class="">
    <div class="flex items-center gap-4">
        <button
            class="bg-[#F1F1F1] hover:bg-[rgb(var(--primary-color-100))] hover:text-white h-9 w-9 flex items-center justify-center rounded-xl rotate-180"
               x-on:click="singleBooking = false"
        >
            <x-svgs.ArrowRightSvg />
        </button>
        <strong
            class="text-[rgb(var(--base-color-100))] text-tc_sm font-semibold"
        >
            Back to Booking
        </strong>
    </div>

    <template x-if="selectedBooking.due_amount > 0">
        <div
            class="text-alert-yellow mt-6 bg-alert-yellow/5 text-tc_sm flex flex-col sm:flex-row py-3.5 sm:items-center sm:justify-between w-full px-4 gap-3 border border-alert-yellow rounded-lg"
        >
            <div class="flex gap-3">
            <span class="">
                <svg
                    width="24"
                    height="24"
                    viewBox="0 0 24 24"
                    fill="none"
                    xmlns="http://www.w3.org/2000/svg"
                >
                    <g clip-path="url(#clip0_7867_1123)">
                        <path
                            d="M13.299 3.14795L21.933 18.1019C22.0646 18.33 22.134 18.5886 22.134 18.8519C22.134 19.1152 22.0646 19.3739 21.933 19.6019C21.8014 19.83 21.612 20.0193 21.384 20.151C21.156 20.2826 20.8973 20.3519 20.634 20.3519H3.36599C3.10269 20.3519 2.84403 20.2826 2.616 20.151C2.38798 20.0193 2.19863 19.83 2.06698 19.6019C1.93533 19.3739 1.86603 19.1152 1.86603 18.8519C1.86603 18.5886 1.93534 18.33 2.06699 18.1019L10.701 3.14795C11.278 2.14795 12.721 2.14795 13.299 3.14795ZM12 14.9999C11.7348 14.9999 11.4804 15.1053 11.2929 15.2928C11.1053 15.4804 11 15.7347 11 15.9999C11 16.2652 11.1053 16.5195 11.2929 16.7071C11.4804 16.8946 11.7348 16.9999 12 16.9999C12.2652 16.9999 12.5196 16.8946 12.7071 16.7071C12.8946 16.5195 13 16.2652 13 15.9999C13 15.7347 12.8946 15.4804 12.7071 15.2928C12.5196 15.1053 12.2652 14.9999 12 14.9999ZM12 7.99995C11.7551 7.99998 11.5187 8.08991 11.3356 8.25266C11.1526 8.41542 11.0356 8.6397 11.007 8.88295L11 8.99995V12.9999C11.0003 13.2548 11.0979 13.5 11.2728 13.6853C11.4478 13.8707 11.6869 13.9822 11.9414 13.9971C12.1958 14.0121 12.4464 13.9293 12.6418 13.7657C12.8373 13.6021 12.9629 13.37 12.993 13.1169L13 12.9999V8.99995C13 8.73473 12.8946 8.48038 12.7071 8.29284C12.5196 8.10531 12.2652 7.99995 12 7.99995Z"
                            fill="#F79009"
                        />
                    </g>
                    <defs>
                        <clipPath id="clip0_7867_1123">
                            <rect width="24" height="24" fill="white" />
                        </clipPath>
                    </defs>
                </svg>
            </span>
                <span class="text-[rgb(var(--base-color-100))]">
                Due
                <strong class="font-semibold" x-text="selectedBooking.due">$10,000</strong>
                needs to be paid by
                <strong class="font-semibold">15th December, 2024</strong>
                .
            </span>
            </div>
            <a
                href=""
                class="bg-alert-yellow hover:bg-alert-yellow/90 text-tc_sm leading-4 py-2.5 px-5 text-white rounded text-alert-yellow transition-all text-center duration-300 ease-in-out font-semibold"
            >
                Pay now
            </a>
        </div>
    </template>
    <div class="mt-8 flex flex-col-reverse lg:flex-row gap-10 lg:gap-16">
        <div class="flex-1">
            <div class="  ">
                {{--
                    <div class="flex items-center justify-between mt-6">
                    <div class="max-w-[156px]">
                    <span class="text-tc_sm text-[rgb(var(--base-color-70))]">Start Date:</span>

                    <strong class="mt-2 text-tc_sm text-[rgb(var(--base-color-100))] font-semibold block">Kathmandu, Nepal 13 Apr, 2024</strong>

                    </div>
                    <div class="">
                    <span class="inline-block text-[rgb(var(--primary-color-100))]">
                    <x-svgs.ArrowCircleRightSvg />
                    </span>
                    </div>
                    <div class="max-w-[156px]">
                    <span class="text-tc_sm text-[rgb(var(--base-color-70))]">Duration:</span>
                    <strong class="font-semibold text-tc_sm text-[rgb(var(--base-color-100))] mt-2 block">
                    17 Dec, 2024 (Tue)
                    </strong>
                    </div>

                    <div class="">
                    <span class="inline-block text-[rgb(var(--primary-color-100))]">
                    <x-svgs.ArrowCircleRightSvg />
                    </span>
                    </div>
                    <div class="max-w-[156px]">
                    <span class="text-tc_sm text-[rgb(var(--base-color-70))]">Time:</span>
                    <strong class="mt-2 text-tc_sm text-[rgb(var(--base-color-100))] font-semibold block"> 17 Dec, 2024 (Tue)</strong>
                    </div>
                    </div>
                --}}

                <div class="flex items-center justify-between  max-w-[450px]">
                    <div class="max-w-[156px]">
                        <span class="text-tc_sm text-[rgb(var(--base-color-70))]">
                            Starts on:
                        </span>
                        <strong
                            class="mt-2 text-tc_sm text-[rgb(var(--base-color-100))] font-semibold block"
                            x-text="selectedBooking.departure_date"
                        >
                            17 Dec, 2024 (Tue)
                        </strong>
                    </div>
                    <div class="">
                        <span class="inline-block text-[rgb(var(--primary-color-100))]">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M5 12H19M19 12L12 5M19 12L12 19" stroke="#2A85FF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                    </div>
                    <div class="max-w-[156px]">
                        <span class="text-tc_sm text-[rgb(var(--base-color-70))]">
                            Ends on:
                        </span>
                        <strong
                            class="font-semibold text-tc_sm text-[rgb(var(--base-color-100))] mt-2 block"
                            x-text="selectedBooking.end_date"
                        >
                            17 Dec, 2024 (Tue)
                        </strong>
                    </div>
                </div>
            </div>

            <template x-for="(traveller, index) in selectedBooking.travellers">
                <div class="">
                    <div class="border-b border-[rgb(var(--base-color-30))] my-4"></div>
                    <h3 class="text-tc_lg mb-4">Traveller <span x-text="index + 1"></span> (Lead Traveller)</h3>
                    <div class="border-b border-[rgb(var(--base-color-30))]"></div>
                    <div class="flex justify-between mt-6">
                        <div class="space-y-6">
                            <div>
                            <span class="text-tc_sm text-[rgb(var(--base-color-70))]">
                                Full Name:
                            </span>
                                <strong
                                    class="font-semibold block text-tc_sm text-[rgb(var(--base-color-100))]"
                                    x-text="traveller.honorific + ' ' + traveller.full_name"
                                >
                                    Mr. Dominic Reynolds
                                </strong>
                            </div>

                            <template x-if="traveller.email">
                                <div>
                                <span class="text-tc_sm text-[rgb(var(--base-color-70))]">
                                    Phone:
                                </span>
                                    <strong
                                        class="font-semibold text-tc_sm text-[rgb(var(--base-color-100))] block"
                                        x-text="traveller.phone"
                                    >
                                        1234-567-890
                                    </strong>
                                </div>
                            </template>


                            <div>
                            <span
                                class="mt-6 text-tc_sm text-[rgb(var(--base-color-70))]"
                            >
                                Date of Birth:
                            </span>
                                <strong
                                    class="font-semibold block text-tc_sm text-[rgb(var(--base-color-100))]"
                                    x-text="traveller.date_of_birth"
                                >
                                    17 Dec, 2024 (Tue)
                                </strong>
                            </div>
                        </div>

                        <div class="space-y-6">
                            <template x-if="traveller.email">
                                <div>
                                <span class="text-tc_sm text-[rgb(var(--base-color-70))]">
                                    Email Address:
                                </span>
                                    <strong
                                        class="font-semibold block text-tc_sm text-[rgb(var(--base-color-100))]"
                                        x-text="traveller.email"
                                    >
                                        reydominic@gmail.com
                                    </strong>
                                </div>
                            </template>

                            <div>
                            <span class="text-tc_sm text-[rgb(var(--base-color-70))]">
                                Nationality:
                            </span>
                                <strong
                                    class="font-semibold text-tc_sm text-[rgb(var(--base-color-100))] block"
                                    x-text="traveller.nationality"
                                >
                                    United States
                                </strong>
                            </div>
                        </div>
                    </div>
                </div>
            </template>

        </div>
        <div class="lg:max-w-[628px] w-full">
            <div
            class="  bg-[rgb(var(--base-color-10))]  rounded-lg p-6"
        >
            <h4 class="text-tc_2xl text-[rgb(var(--base-color-100))]" x-text="selectedBooking.trip.name">
                Everest Base Camp Trek: See the Majestic Mt. Everest
            </h4>
            <x-button class="mt-4 inline-block px-6 py-3.5" target="_blank" :link='true' x-bind:href="selectedBooking.tripUrl">View Trip</x-button>

            <div class=" border-[rgb(var(--base-color-30))] border-b my-8"></div>
            <h4 class="text-2xl text-[rgb(var(--base-color-100))]">
                Payment Summary:
            </h4>

            <div class="space-y-2 mt-4">
                <!-- Traveller(s) Section -->
                <div>
                    <p class="text-[rgb(var(--base-color-100))]">
                        <label class="text-sm block font-semibold">
                            Traveller(s):
                        </label>
                    </p>
                    @foreach($travellers as $traveller)
                        <div
                            class="flex justify-between items-center gap-4">
                            <span class="block mt-1 text-tc_xs text-[rgb(var(--base-color-70))]">
                                {{ $traveller['label'] }}: {{ $traveller['quantity'] }} x {{ $traveller['price'] }}
                                @if($booking['discount'] > 0)
                                    <span
                                        class="bg-alert-green py-[1px] px-2 text-[12px] align-text-bottom rounded-[32px] font-semibold text-white"
                                    >
                                    {{ $traveller['discount_label'] }}% off
                                    </span>
                                @endif
                            </span>
                            <strong class="font-semibold text-[rgb(var(--base-color-100))] text-tc_sm">
                                {{ $traveller['total'] }}
                            </strong>
                        </div>

                    @endforeach
                </div>

                <!-- Accommodation(s) Section -->
                @if(count($tripRooms))
                    <div>
                        <label class="text-sm block text-[rgb(var(--base-color-100))] font-semibold">
                            Accommodation(s):
                        </label>
                        @foreach($tripRooms as $room)
                            <p
                                class="flex justify-between  text-[rgb(var(--base-color-100))]">
                            <span class="block mt-1 text-tc_xs text-[rgb(var(--base-color-70))]">
                                {{ $room["room_type"] }}: {{ $room["quantity"] }} x {{ $room["price"] }}
                            </span>
                                <strong class="font-semibold text-tc_sm text-[rgb(var(--base-color-100))]">
                                    {{ $room["total"] }}
                                </strong>
                            </p>
                        @endforeach
                    </div>
                @endif


                <!-- Add-ons Section -->
                    @if(count($addOns))
                    <div class=" space-y-1">
                            <label class="text-sm block font-semibold text-[rgb(var(--base-color-100))]">
                                Add-ons
                            </label>
                        @foreach($addOns as $addOn)
                            <div
                                class="flex justify-between items-center gap-4">
                                <span class="block mt-1 text-tc_xs text-[rgb(var(--base-color-70))]">
                                  {{$addOn["title"]}} : {{ $addOn["quantity"] }} x {{ $addOn["price"] }}
                                </span>
                                    <strong class="font-semibold text-[rgb(var(--base-color-100))] text-tc_sm">
                                        {{ $addOn["total"] }}
                                    </strong>
                                </div>
                        @endforeach
                    </div>
                    @endif

                    <!-- Booking Fee Section -->
                    @if($showBookingFee)
                    <div class="flex items-center justify-between">
                        <span class="inline-flex gap-2 text-tc_xs text-[rgb(var(--base-color-70))]">
                            {{ $bookingFeeLabel }}
                            @if($bookingFeeTooltip)
                                <div>
                                    <span
                                        class="cursor-pointer  text-[rgb(var(--base-color-50))] group relative"
                                    >
                                        <x-svgs.TooltipSvg />
                                        <span
                                            class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[250px] sm:max-w-[300px] shadow-9 p-5 text-[rgb(var(--white-color))] bg-[rgb(var(--base-color-90))] font-normal bottom-[calc(100%_+_20px)] rounded-lg block transition-[all_.2s_cubic-bezier(0.5,0,0,1.25),opacity_.15s_ease-out]"
                                        >
                                          <span class="border-[12px] -bottom-6 inline-block drop-shadow-1 absolute left-1/2 -translate-x-1/2 border-transparent border-t-[rgb(var(--base-color-100))]"></span>
                                        <span>
                                            {{ $bookingFeeTooltip }}
                                          </span>
                                        </span>
                                    </span>
                                </div>
                            @endif

                        </span>
                        <strong class="font-semibold text-[rgb(var(--base-color-100))] text-tc_sm">
                            {{ $currency }}{{ $bookingFeeAmount }}
                        </strong>
                    </div>
                    @endif

                </div>
            </div>
            <div class="my-3 border-[rgb(var(--base-color-30))] border-b"></div>
            <div
                class="flex items-center text-[rgb(var(--base-color-100))] font-semibold justify-between mt-2"
            >
                <p class="text-tc_sm">Total:</p>
                <p class="text-tc-lg" x-text="selectedBooking.total">
                    $ 11,986
                </p>
            </div>

            <div >
                <div class="my-3 border-[rgb(var(--base-color-30))] border-b"></div>
                <div
                    class="flex items-center text-[rgb(var(--base-color-100))] justify-between mt-2"
                >
                    <p class="text-tc_xs text-[rgb(var(--base-color-70))]">Deposit Today</p>
                    <p class=" font-semibold text-tc_sm" x-text="selectedBooking.deposit">
                        - $2,500
                    </p>
                </div>
                <div
                    class="flex items-center text-[rgb(var(--base-color-100))] justify-between mt-1"
                >
                    <p class="text-tc_xs text-[rgb(var(--base-color-70))]">Amount Due</p>
                    <p class=" text-tc_sm font-semibold" x-text="selectedBooking.due">
                        $9,486
                    </p>
                </div>
                <div class="flex mt-3 items-center gap-2 mx-[-16px] justify-between bg-white py-0.5 px-4 rounded-[30px]">
                    <label class="text-tc_sm font-semibold text-[rgb(var(--base-color-100))]">
                        Payment Status:
                    </label>
                        <span class="text-tc_sm font-semibold"
                              :class="{'text-alert-yellow': selectedBooking.status === 'Partial Paid', 'text-success': selectedBooking.status === 'Completed', 'text-alert-red': !['Partial Paid', 'Completed'].includes(selectedBooking.status)}"
                              x-text="selectedBooking.status"
                        >
                            Completed
                        </span>
              </div>

                <div class="my-8 border-[rgb(var(--base-color-30))] border-b"></div>
                <div class="">
                    <h3 class="text-tc_2xl text-[rgb(var(--base-color-100))] mb-4">Booking Details:</h3>
                    <div class="space-y-4">
                        <div class="flex justify-between">
                            <p class="inline-flex text-tc_sm items-center gap-3 text-[rgb(var(--base-color-70))]">
                                <span class="  ">
                                    <x-svgs.CalendarDateSvg/>
                                </span>
                                Date of Booking:
                            </p>
                            <p class="font-semibold text-tc_sm text-[rgb(var(--base-color-100))]" x-text="selectedBooking.date_of_booking">
                                16 Dec, 2024
                            </p>
                        </div>
                        <div class="flex justify-between">
                            <p class="inline-flex text-tc_sm items-center gap-3 text-[rgb(var(--base-color-70))]">
                                <span class="  ">
                                    <x-svgs.ReceiptCheckSvg />
                                </span>
                                Total:
                            </p>
                            <p class="text-tc_sm font-semibold text-[rgb(var(--base-color-100))]" x-text="selectedBooking.total">
                                $1800.00
                            </p>
                        </div>
                        <div class="flex justify-between">
                            <p class="inline-flex text-tc_sm items-center gap-3 text-[rgb(var(--base-color-70))]">
                                <span class="  ">
                                    <x-svgs.CreditCardSvg />
                                </span>
                                Payment Method:
                            </p>
                            <p class="text-tc_sm font-semibold text-[rgb(var(--base-color-100))]">
                                {{ $paymentMethod }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </div>
</div>
