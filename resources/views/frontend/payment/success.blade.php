@extends("layouts.checkout-master")

@push("styles")
    <style>
        :root {
            --section-spacing: 40px 0 0 0;
        }

        @media screen and (min-width: 767px) {
            :root {
                --section-spacing: 96px 0 0 0;
            }
        }

        .custom-account ol,
        .custom-account ul {
            list-style: none;
        }

        .custom-account :is(ul, ol) li {
            margin-bottom: 8px;
        }

        .custom-account ol,
        .custom-account ul {
            margin-left: 0;
        }

        .custom-account ol li,
        .custom-account ul li {
            position: relative;
            padding-left: 28px;
        }

        .custom-account .cdx-list {
            padding-left: 0;
        }

        .custom-account ol li::before,
        .custom-account ul li::before {
            background-color: #58c27d;
            -webkit-mask-image: url("data:image/svg+xml,%3Csvg width='20' height='21' viewBox='0 0 20 21' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cg clip-path='url(%23clip0_393_3346)'%3E%3Cpath d='M18.3332 10.154V10.9206C18.3321 12.7176 17.7503 14.4662 16.6743 15.9055C15.5983 17.3448 14.0859 18.3977 12.3626 18.9072C10.6394 19.4167 8.79755 19.3555 7.1119 18.7328C5.42624 18.11 3.98705 16.959 3.00897 15.4515C2.03089 13.944 1.56633 12.1607 1.68457 10.3676C1.80281 8.57443 2.49751 6.86756 3.66507 5.50152C4.83263 4.13547 6.41049 3.18344 8.16333 2.78741C9.91616 2.39138 11.7501 2.57257 13.3915 3.30396M18.3332 4.24919L9.99984 12.5909L7.49984 10.0909' stroke='%2358C27D' stroke-width='1.67' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/g%3E%3Cdefs%3E%3CclipPath id='clip0_393_3346'%3E%3Crect width='20' height='20' fill='white' transform='translate(0 0.915771)'/%3E%3C/clipPath%3E%3C/defs%3E%3C/svg%3E%0A");
            mask-image: url("data:image/svg+xml,%3Csvg width='20' height='21' viewBox='0 0 20 21' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cg clip-path='url(%23clip0_393_3346)'%3E%3Cpath d='M18.3332 10.154V10.9206C18.3321 12.7176 17.7503 14.4662 16.6743 15.9055C15.5983 17.3448 14.0859 18.3977 12.3626 18.9072C10.6394 19.4167 8.79755 19.3555 7.1119 18.7328C5.42624 18.11 3.98705 16.959 3.00897 15.4515C2.03089 13.944 1.56633 12.1607 1.68457 10.3676C1.80281 8.57443 2.49751 6.86756 3.66507 5.50152C4.83263 4.13547 6.41049 3.18344 8.16333 2.78741C9.91616 2.39138 11.7501 2.57257 13.3915 3.30396M18.3332 4.24919L9.99984 12.5909L7.49984 10.0909' stroke='%2358C27D' stroke-width='1.67' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/g%3E%3Cdefs%3E%3CclipPath id='clip0_393_3346'%3E%3Crect width='20' height='20' fill='white' transform='translate(0 0.915771)'/%3E%3C/clipPath%3E%3C/defs%3E%3C/svg%3E%0A");
        }

        .custom-account ol li::before,
        .custom-account ul li::before {
            -webkit-mask-size: contain;
            mask-size: contain;
            -webkit-mask-repeat: no-repeat;
            mask-repeat: no-repeat;
            width: 20px;
            height: 20px;
            content: '';
            position: absolute;
            top: 9px;
            left: 0;
        }
    </style>
@endpush

@section("title")
    Payment Success
@endsection

@section("content")
    <div class="min-h-full relative pb-16">
        <div class=" ">
            @livewire("checkout-header")
            <!-- flex items-center justify-center -->
            <div
                class="min-h-[calc(_100vh_-_(var(--checkoutHeaderHeight)_+_(var(--checkoutFooterHeight))))] pt-14 px-4 pb-[calc(56px_+__(var(--checkoutFooterHeight)))]"
            >
                <div class="text-center max-w-[332px] m-auto">
                    <span class="inline-block">
                        <svg
                            width="50"
                            height="50"
                            viewBox="0 0 50 50"
                            fill="none"
                            xmlns="http://www.w3.org/2000/svg"
                        >
                            <path
                                d="M14.4998 24.9158L21.4998 31.9158L35.4998 17.9158M48.3332 24.9158C48.3332 37.8024 37.8865 48.2491 24.9998 48.2491C12.1132 48.2491 1.6665 37.8024 1.6665 24.9158C1.6665 12.0291 12.1132 1.58244 24.9998 1.58244C37.8865 1.58244 48.3332 12.0291 48.3332 24.9158Z"
                                stroke="#12B76A"
                                stroke-width="3"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            />
                        </svg>
                    </span>
                    <h2 class="text-tc_5xl mt-6">{{$translations['Thank You!']}}</h2>
                    <p class="mt-2">{{ $translations['Your trip has been booked!'] }} 🎉</p>
                </div>
                <div
                    class="max-w-[603px] mt-6 md:mt-10 w-full mx-auto bg-[#F5F6F7] p-8 rounded-xl"
                >
                    <h3 class="text-tc_2xl mb-4">{{$translations['Payment Summary']}}:</h3>
                    <div class="space-y-2">
                        <div class="">
                            <p class="text-[rgb(var(--base-color-100))]">
                                <label class="text-tc_sm block font-semibold">
                                    {{ $translations['Traveller(s)'] }}:
                                </label>
                                @foreach ($booking->bookkeepings as $keeping)
                                    @if ($keeping->accountable_type === "App\\Models\\TripPriceCategory")
                                        <div
                                            class="flex justify-between items-center gap-4"
                                        >
                                            <span
                                                class="block mt-1 text-tc_xs text-[rgb(var(--base-color-70))]"
                                            >
                                                {{ $keeping->accountable->label }}:
                                                {{ $keeping->quantity }} x
                                                {{ $currency }}{{ $keeping->base_price }}
                                                @if ($booking->discount > 0)
                                                    {{--
                                                        <span class="text-alert-green block">
                                                        ({{ abs(ceil(($keeping->discount_amount / $keeping->base_price) * 100)) }}%
                                                        off)
                                                        </span>
                                                    --}}
                                                    <span
                                                        class="bg-alert-green py-[1px] px-2 text-[12px] align-text-bottom rounded-[32px] font-semibold text-white"
                                                    >
                                                        {{  roundOff((($keeping->discount_amount / ($keeping->base_price + $keeping->discount_amount)) * 100)) }}% {{ $translations['Off'] }}
                                                    </span>
                                                @endif
                                            </span>
                                            <strong
                                                class="font-semibold text-[rgb(var(--base-color-100))] text-tc_sm"
                                            >
                                                {{ $currency }}{{ ($keeping->base_price) * $keeping->quantity }}
                                            </strong>
                                        </div>
                                    @endif
                                @endforeach
                            </p>
                        </div>
                        @if ($tripRoomPrice > 0)
                            <div class="">
                                <label class="text-tc_sm block font-semibold">
                                    {{ $translations['Accommodation(s)'] }}:
                                </label>
                                @foreach ($booking->bookkeepings as $keeping)
                                    @if ($keeping->accountable_type === "App\\Models\\TripRoomSetting")
                                    <p
                                        class="flex justify-between text-tc_sm text-[rgb(var(--base-color-100))]"
                                    >
                                        <span
                                            class="block mt-1 text-tc_sm text-[rgb(var(--base-color-70))]"
                                        >
                                            {{ $keeping->quantity }}
                                            {{ $keeping->accountable?->globalRoomSetting?->room_type }}
                                            x
                                            {{ $currency }}{{ $keeping->base_price }}
                                        </span>

                                        <strong
                                            class="font-semibold text-[rgb(var(--base-color-100))]"
                                        >
                                            {{ $currency }}{{ $keeping->base_price * $keeping->quantity }}
                                        </strong>
                                    </p>
                                    @endif
                                @endforeach
                            </div>
                        @endif

                        <div class="space-y-1">
                            @if ($extraServiceSum > 0)
                                <div class="">
                                    <p
                                        class="text-[rgb(var(--base-color-100))]"
                                    >
                                        <label
                                            class="text-tc_sm block font-semibold"
                                        >
                                            {{ $translations['Add-ons'] }}
                                        </label>
                                        @foreach ($booking->bookkeepings as $keeping)
                                            @if ($keeping->accountable_type === "App\\Models\\ExtraServiceItem")
                                                <div
                                                    class="flex justify-between items-center gap-4"
                                                >
                                                    <span
                                                        class="block mt-1 text-tc_xs text-[rgb(var(--base-color-70))]"
                                                    >
                                                        {{ $keeping->accountable->title }}:
                                                        {{ $keeping->quantity }}
                                                        x
                                                        {{ $currency }}{{ $keeping->base_price }}
                                                    </span>
                                                    <strong
                                                        class="font-semibold text-[rgb(var(--base-color-100))] text-tc_sm"
                                                    >
                                                        {{ $currency }}{{ $extraServiceSum }}
                                                    </strong>
                                                </div>
                                            @endif
                                        @endforeach
                                    </p>
                                </div>
                            @endif

                            @if ($showBookingFee)
                                <div class="flex items-center justify-between">
                                    <span
                                        class="inline-flex gap-2 text-tc_xs text-[rgb(var(--base-color-70))]"
                                    >
                                        {{ $bookingFeeLabel }}
                                        @if ($bookingFeeTooltip)
                                            <span
                                                class="cursor-pointer text-[rgb(var(--base-color-50))] group relative"
                                            >
                                                <x-svgs.TooltipSvg />
                                                <span
                                                    class="invisible z-10 absolute opacity-0 origin-[50%_0] text-[16px] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[250px] sm:max-w-[300px] shadow-9 p-5 text-[rgb(var(--white-color))] bg-[rgb(var(--base-color-90))] font-normal bottom-[calc(100%_+_20px)] rounded-lg block custom-transition"
                                                >
                                                    <span
                                                        class="border-[12px] -bottom-6 inline-block drop-shadow-1 absolute left-1/2 -translate-x-1/2 border-transparent border-t-base-90"
                                                    ></span>
                                                    <span>
                                                        {{ $bookingFeeTooltip }}
                                                    </span>
                                                </span>
                                            </span>
                                        @endif
                                    </span>
                                    <strong
                                        class="font-semibold text-[rgb(var(--base-color-100))] text-tc_sm"
                                    >
                                        {{ $currency }}{{ $bookingFeeAmount }}
                                    </strong>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div
                        class="block border-t border-[rgb(var(--base-color-30))] my-3"
                    ></div>
                    <div
                        class="flex items-center text-[rgb(var(--base-color-100))] font-semibold justify-between"
                    >
                        <p class="text-tc_sm">{{ $translations['Total Price'] }}</p>
                        <p class="text-tc_lg">
                            {{ $currency }}{{ $booking->amount }}
                        </p>
                    </div>

                    @if ($booking->deposit_amount and $booking->deposit_amount > 0)
                        <div
                            class="border-b border-[rgb(var(--base-color-30))] my-3"
                        ></div>
                        <div class="flex r justify-between gap-4">
                            <label class="text-tc_xs" for="">
                                {{ $translations['Deposit Today'] }}:
                            </label>
                            <span
                                class="font-semibold text-tc_xl text-[rgb(var(--base-color-100))]"
                            >
                                {{ $currency }}{{ $booking->deposit_amount }}
                            </span>
                        </div>
                        {{--
                            <div class="flex r justify-between gap-4 mt-1">
                            <label class="text-tc_xs" for="">Amount Due:</label>
                            <span class="font-semibold text-[rgb(var(--base-color-100))]">
                            {{ $currency }}{{ $this->travellerTotalGrandPrice - $depositAmount }}
                            </span>
                            </div>
                        --}}
                    @endif

                    {{-- <div class="block border-t  border-[rgb(var(--base-color-30))] mt-6 mb-8"></div> --}}
                    {{-- <div class="flex items-center   font-semibold justify-between"> --}}
                    {{-- <p class="  ">Deposit Today:</p> --}}
                    {{-- <p class=" ">US$ 1,200</p> --}}
                    {{-- </div> --}}
                    <div
                        class="flex mt-3 items-center gap-2 mx-[-24px] justify-between bg-white py-0.5 px-4 rounded-[30px]"
                    >
                        <label
                            class="text-tc_sm font-semibold text-[rgb(var(--base-color-100))]"
                        >
                            {{ $translations['Payment Status'] }}:
                        </label>
                        @if($booking->status == "Completed")
                            <span
                                class="text-alert-green text-tc_sm font-semibold"
                            >
                                {{ $translations['Completed'] }}
                            </span>
                        @elseif($booking->status == "Pending")
                            <span
                                class="text-alert-red text-tc_sm font-semibold"
                            >
                                {{ $translations['Pending'] }}
                            </span>
                        @else
                            <span
                                class="text-alert-yellow text-tc_sm font-semibold"
                            >
                            {{ $translations['Partial Paid'] }}
                            </span>
                        @endif
                    </div>
                </div>
                <div
                    class="max-w-[603px] mt-6  w-full mx-auto bg-[#F5F6F7] p-8 rounded-xl"
                >
                    <h3 class="text-tc_2xl mb-4">{{ $translations['Booking Details'] }}:</h3>
                    <div class="space-y-4">
                        <div class="flex justify-between">
                            <p
                                class="inline-flex text-tc_sm items-center gap-3 text-[rgb(var(--base-color-70))]"
                            >
                                <span class="  ">
                                    <x-svgs.CalendarDateSvg />
                                </span>
                                {{ $translations['Date of Booking'] }}:
                            </p>
                            <p
                                class="font-semibold text-tc_sm text-[rgb(var(--base-color-100))]"
                            >
                                {{ $booking->created_at->format("d M, Y") }}
                            </p>
                        </div>
                        <div class="flex justify-between">
                            <p
                                class="inline-flex text-tc_sm items-center gap-3 text-[rgb(var(--base-color-70))]"
                            >
                                <span class="  ">
                                    <x-svgs.ReceiptCheckSvg />
                                </span>
                                {{ $translations['Total'] }}:
                            </p>
                            <p
                                class="text-tc_sm font-semibold text-[rgb(var(--base-color-100))]"
                            >
                                {{ $currency }}{{ $booking->amount }}
                            </p>
                        </div>
                        <div class="flex justify-between">
                            <p
                                class="inline-flex text-tc_sm items-center gap-3 text-[rgb(var(--base-color-70))]"
                            >
                                <span class="  ">
                                    <x-svgs.CreditCardSvg />
                                </span>
                                {{ $translations['Payment Method'] }}:
                            </p>
                            <p
                                class="text-tc_sm font-semibold text-[rgb(var(--base-color-100))]"
                            >
                                {{ $paymentProcessor }}
                            </p>
                        </div>
                    </div>
                </div>
                <div class="max-w-[603px] mx-auto px-6 mt-6 ">
                    <h3 class="text-tc_2xl leading-[1.5]">
                        {{ $trip->name }}
                    </h3>
                    @if($trip['type']=="single day")
                        <div class="flex items-center justify-between mt-6">
                            <div class="max-w-[156px]">
                                <span class="text-tc_sm text-[rgb(var(--base-color-70))]">{{ $translations['Starts on'] }}:</span>
                                @if($booking->bookingDate)
                                    <strong class="mt-2 text-tc_sm text-[rgb(var(--base-color-90))] font-semibold block">
                                        {{ \Carbon\Carbon::parse($booking->bookingDate->date)->format('d') }} {{ $translations[\Carbon\Carbon::parse($booking->bookingDate->date)->format('M')] }},
                                        {{ \Carbon\Carbon::parse($booking->bookingDate->date)->format('Y') }} ({{ $translations[\Carbon\Carbon::parse($booking->bookingDate->date)->format('D')] }})
                                    </strong>
                                @else
                                    <strong class="mt-2 text-tc_sm text-[rgb(var(--base-color-90))] font-semibold block">
                                        {{ $booking->starts_at->format('j') }} {{ $translations[$booking->starts_at->format('M')] }},
                                        {{ $booking->starts_at->format('Y') }} ({{ $translations[$booking->starts_at->format('D')] }})
                                    </strong>
                                @endif
                            </div>
                            @if($trip->hours || $trip->minutes)
                            <div class="">
                                <span class="inline-block text-[rgb(var(--primary-color-100))]">
                                    <x-svgs.ArrowCircleRightSvg />
                                </span>
                            </div>
                            <div class="max-w-[156px]">
                                <span class="text-tc_sm text-[rgb(var(--base-color-70))]">{{ $translations['Duration'] }}:</span>
                                <strong class="font-semibold text-tc_sm text-[rgb(var(--base-color-90))] mt-2 block">
                                    {{ $trip->hours?"$trip->hours hrs":"" }} {{ $trip->minutes?"$trip->minutes min":"" }}
                                </strong>
                            </div>
                            @endif
                            @if($booking->bookingDate && $booking->bookingDate->time)
                                <div class="">
                                <span class="inline-block text-[rgb(var(--primary-color-100))]">
                                    <x-svgs.ArrowCircleRightSvg />
                                </span>
                                </div>
                               
                                <div class="max-w-[156px]">
                                    <span class="text-tc_sm text-[rgb(var(--base-color-70))]">{{ $translations['Time'] }}:</span>
                                    <strong class="mt-2 text-tc_sm text-[rgb(var(--base-color-90))] font-semibold block">{{ \Carbon\Carbon::parse($booking->bookingDate->time)->format('h:i A') }}</strong>
                                </div>
                            @endif
                        </div>
                    @else
                    <div class="flex items-center justify-between mt-6">
                        <div class="max-w-[156px]">
                            <span
                                class="text-tc_sm text-[rgb(var(--base-color-70))]"
                            >
                                {{ $translations['Starts on'] }}:
                            </span>
                            <strong
                                class="mt-2 text-tc_sm text-[rgb(var(--base-color-90))] font-semibold block"
                            >
                                {{ $booking->starts_at->format('j') }} {{ $translations[$booking->starts_at->format('M')] }},
                                {{ $booking->starts_at->format('Y') }} ({{ $translations[$booking->starts_at->format('D')] }})
                            </strong>
                        </div>
                        <div class="">
                            <span
                                class="inline-block text-[rgb(var(--primary-color-100))]"
                            >
                                <x-svgs.ArrowCircleRightSvg />
                            </span>
                        </div>
                        <div class="max-w-[156px]">
                            <span
                                class="text-tc_sm text-[rgb(var(--base-color-70))]"
                            >
                                {{ $translations['Ends on'] }}:
                            </span>
                            <strong
                                class="font-semibold text-tc_sm text-[rgb(var(--base-color-90))] mt-2 block"
                            >
                                {{ $endsOn->format('j') }} {{ $translations[$endsOn->format('M')] }},
                                {{ $endsOn->format('Y') }} ({{ $translations[$endsOn->format('D')] }})
                            </strong>
                        </div>
                    </div>
                  @endif
                </div>
                @foreach ($booking->travellers as $traveller)
                    <div class="max-w-[603px] px-6 mx-auto">
                        <div
                            class="border-b border-[rgb(var(--base-color-30))] my-4"
                        ></div>
                        <h2 class="text-tc_2xl mb-4">
                            {{ $translations['Traveller'] }} {{ $loop->iteration }}:
                            @if ($traveller->email || $loop->index === 0)
                                {{ $translations['The leader'] }}
                            @endif
                        </h2>
                        <div
                            class="border-b border-[rgb(var(--base-color-30))]"
                        ></div>
                        <div class="flex justify-between mt-6">
                            <div class="space-y-6">
                                <div>
                                    <span
                                        class="text-tc_sm text-[rgb(var(--base-color-70))]"
                                    >
                                        {{ $translations['Full Name'] }}:
                                    </span>
                                    <strong
                                        class="font-semibold block text-tc_sm text-[rgb(var(--base-color-90))]"
                                    >
                                        {{ $traveller->honorific }}
                                        {{ $traveller->full_name }}
                                    </strong>
                                </div>
                                @if ($traveller->phone)
                                    <div>
                                        <span
                                            class="text-tc_sm text-[rgb(var(--base-color-70))]"
                                        >
                                            {{ $translations['Phone'] }}:
                                        </span>
                                        <strong
                                            class="font-semibold text-tc_sm text-[rgb(var(--base-color-90))] block"
                                        >
                                            {{ $traveller->phone }}
                                        </strong>
                                    </div>
                                @endif

                                <div>
                                    <span
                                        class="mt-6 text-tc_sm text-[rgb(var(--base-color-70))]"
                                    >
                                        {{ $translations['Date of Birth'] }}:
                                    </span>
                                    <strong
                                        class="font-semibold block text-tc_sm text-[rgb(var(--base-color-90))]"
                                    >
                                        {{ $traveller->dob->format('j') }} {{ $translations[$traveller->dob->format('M')] }},
                                        {{ $traveller->dob->format('Y') }}
                                    </strong>
                                </div>
                            </div>

                            <div class="space-y-6">
                                @if ($traveller->email)
                                    <div>
                                        <span
                                            class="text-tc_sm text-[rgb(var(--base-color-70))]"
                                        >
                                            {{ $translations['Email Address'] }}:
                                        </span>
                                        <strong
                                            class="font-semibold block text-tc_sm text-[rgb(var(--base-color-90))]"
                                        >
                                            {{ $traveller->email }}
                                        </strong>
                                    </div>
                                @endif

                                <div>
                                    <span
                                        class="text-tc_sm text-[rgb(var(--base-color-70))]"
                                    >
                                        {{ $translations['Nationality'] }}:
                                    </span>
                                    <strong
                                        class="font-semibold text-tc_sm text-[rgb(var(--base-color-90))] block"
                                    >
                                        {{ $traveller->nationality }}
                                    </strong>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach

                @if ($bankDetails)
                    <div
                        class="max-w-[603px] mt-6 px-6 md:mt-10 w-full mx-auto bg-[#F5F6F7] p-8 rounded-xl"
                    >
                        <h3 class="text-tc_2xl mb-2">{{ $translations['Bank Details'] }}:</h3>
                        <div class="custom-account">
                            {{-- @dd($bankDetails) --}}
                            <div id="editorJsBankDetail"></div>
                            <textarea
                                type="hidden"
                                id="blocksBankDetail"
                                class="hidden"
                                name="blocks"
                                hidden
                            >
{!! $bankDetails !!}</textarea
                            >
                        </div>
                    </div>
                @endif
                    <div class="max-w-[603px] px-6 mx-auto mt-6">
                        <x-button  link="true"
                        href="{{url('/')}}" class="font-semibold px-6 py-2.5 text-center block uppercase" >
                            {{ $translations['GO TO HOMEPAGE'] }}
                        </x-button>

                    </div>
            </div>
        </div>
    </div>
@endsection

@push("scripts")
    <script>
        // push to window.editors if window.editors is defined and is array
        window.editors = window.editors || [];
        //     push includes and excludes editor to window.editors
        window.editors.push({
            editorId: 'editorJsBankDetail',
            blocksId: 'blocksBankDetail',
        });
    </script>
@endpush

@vite("resources/js/multi_editor.js")
