@extends('layouts.master')
@section('title')
    Trip Details
@endsection
@section('content')
    <div class=" min-h-full relative">
        <div class=" ">
            <div class="py-4  border-b border-base-20 bg-white header">
                <div class="flex items-center justify-between gap-4 container-1320 mx-auto ">
                    <livewire:site-branding main location="/" />
                    <div class=" text-lg text-alert-green inline-flex gap-2">
                        <span>
                            <svg width="24" height="25" viewBox="0 0 24 25" fill="none"
                                 xmlns="http://www.w3.org/2000/svg">
                                <path
                                        d="M17 10.9579V8.95789C17 6.19646 14.7614 3.95789 12 3.95789C9.23858 3.95789 7 6.19646 7 8.95789V10.9579M12 15.4579V17.4579M8.8 21.9579H15.2C16.8802 21.9579 17.7202 21.9579 18.362 21.6309C18.9265 21.3433 19.3854 20.8843 19.673 20.3199C20 19.6781 20 18.838 20 17.1579V15.7579C20 14.0777 20 13.2376 19.673 12.5959C19.3854 12.0314 18.9265 11.5725 18.362 11.2849C17.7202 10.9579 16.8802 10.9579 15.2 10.9579H8.8C7.11984 10.9579 6.27976 10.9579 5.63803 11.2849C5.07354 11.5725 4.6146 12.0314 4.32698 12.5959C4 13.2376 4 14.0777 4 15.7579V17.1579C4 18.838 4 19.6781 4.32698 20.3199C4.6146 20.8843 5.07354 21.3433 5.63803 21.6309C6.27976 21.9579 7.11984 21.9579 8.8 21.9579Z"
                                        stroke="currentcolor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                            </svg>
                        </span>
                        Secure Payment
                    </div>
                </div>

            </div>
            <!-- flex items-center justify-center -->
            <div class="  min-h-[calc(_100vh_-_(var(--checkoutHeaderHeight)_+_(var(--checkoutFooterHeight))))] pt-14 px-4 pb-[calc(56px_+__(var(--checkoutFooterHeight)))]">
                <div class="text-center max-w-[332px] m-auto">
                    <span class="inline-block">
                        <svg width="50" height="50" viewBox="0 0 50 50" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                    d="M14.4998 24.9158L21.4998 31.9158L35.4998 17.9158M48.3332 24.9158C48.3332 37.8024 37.8865 48.2491 24.9998 48.2491C12.1132 48.2491 1.6665 37.8024 1.6665 24.9158C1.6665 12.0291 12.1132 1.58244 24.9998 1.58244C37.8865 1.58244 48.3332 12.0291 48.3332 24.9158Z"
                                    stroke="#12B76A" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </span>
                    <h2 class="text-6xl mt-6">Thank You!</h2>
                    <p class="text-base-90 text-lg mt-2">You trip has been booked! 🎉</p>

                </div>
                <div class="max-w-[603px] mt-10 w-full mx-auto   bg-[#F5F6F7]  p-8 rounded-xl ">

                    <h3 class="text-lg mb-6">Payment Summary:</h3>
                    <div class="space-y-4">
                        <div class="flex  justify-between">
                            <p class=" ">
                                Base Price
                                <span class="block text-base-70 mt-1">2 Travelers x $1,120</span>
                            </p>
                            <strong class=" font-semibold">$2,240</strong>
                        </div>
                        <div class="flex  justify-between">
                            <p class=" ">
                                Single Supplement
                                <span class="block text-base-70 mt-1">2 Travelers x $2,500</span>
                            </p>
                            <strong class=" font-semibold">$5,000</strong>
                        </div>
                        <div class="flex items-center  text-alert-yellow justify-between">
                            <p class="  ">Discount</p>
                            <p class="font-semibold ">- US${{ $booking->discount }}</p>
                        </div>
                    </div>
                    <div class="block border-t  border-base-30 mt-6 mb-8"></div>
                    <div class="flex items-center text-lg font-semibold justify-between">
                        <p>Total Price</p>
                        <p>US${{ $booking->amount }}</p>
                    </div>
                    {{--                    <div class="block border-t  border-base-30 mt-6 mb-8"></div>--}}
                    {{--                    <div class="flex items-center text-lg font-semibold justify-between">--}}
                    {{--                        <p class="  ">Deposit Today:</p>--}}
                    {{--                        <p class=" ">US$ 1,200</p>--}}
                    {{--                    </div>--}}

                </div>
                <div class="max-w-[603px] mt-10 w-full mx-auto   bg-[#F5F6F7]  p-8 rounded-xl ">

                    <h3 class="text-lg mb-6">Booking Details:</h3>
                    <div class="space-y-6">

                        <div class="flex  justify-between">
                            <p class="text-base-70 inline-flex items-center gap-3">
                                <span class="  ">
                                    <svg width="18" height="20" viewBox="0 0 18 20" fill="none"
                                         xmlns="http://www.w3.org/2000/svg">
                                        <path
                                                d="M16.5 8.33335H1.5M12.3333 1.66669V5.00002M5.66667 1.66669V5.00002M7.75 11.6667L9 10.8334V15M7.95833 15H10.0417M5.5 18.3334H12.5C13.9001 18.3334 14.6002 18.3334 15.135 18.0609C15.6054 17.8212 15.9878 17.4387 16.2275 16.9683C16.5 16.4335 16.5 15.7335 16.5 14.3334V7.33335C16.5 5.93322 16.5 5.23316 16.2275 4.69838C15.9878 4.22797 15.6054 3.84552 15.135 3.60584C14.6002 3.33335 13.9001 3.33335 12.5 3.33335H5.5C4.09987 3.33335 3.3998 3.33335 2.86502 3.60584C2.39462 3.84552 2.01217 4.22797 1.77248 4.69838C1.5 5.23316 1.5 5.93322 1.5 7.33335V14.3334C1.5 15.7335 1.5 16.4335 1.77248 16.9683C2.01217 17.4387 2.39462 17.8212 2.86502 18.0609C3.3998 18.3334 4.09987 18.3334 5.5 18.3334Z"
                                                stroke="currentcolor" stroke-width="1.67" stroke-linecap="round"
                                                stroke-linejoin="round" />
                                    </svg>
                                </span>
                                Date of Booking:
                            </p>
                            <p class="text-lg">{{ $booking->created_at->format('d M, Y') }}</p>
                        </div>
                        <div class="flex  justify-between">
                            <p class="text-base-70 inline-flex items-center gap-3">
                                <span class="  ">
                                    <svg width="16" height="18" viewBox="0 0 16 18" fill="none"
                                         xmlns="http://www.w3.org/2000/svg">
                                        <path
                                                d="M5.50016 7.75L7.16683 9.41667L10.9168 5.66667M14.6668 16.5V5.5C14.6668 4.09987 14.6668 3.3998 14.3943 2.86502C14.1547 2.39462 13.7722 2.01217 13.3018 1.77248C12.767 1.5 12.067 1.5 10.6668 1.5H5.3335C3.93336 1.5 3.2333 1.5 2.69852 1.77248C2.22811 2.01217 1.84566 2.39462 1.60598 2.86502C1.3335 3.3998 1.3335 4.09987 1.3335 5.5V16.5L3.62516 14.8333L5.7085 16.5L8.00016 14.8333L10.2918 16.5L12.3752 14.8333L14.6668 16.5Z"
                                                stroke="currentcolor" stroke-width="1.67" stroke-linecap="round"
                                                stroke-linejoin="round" />
                                    </svg>

                                </span>
                                Total:
                            </p>
                            <p class="text-lg">US${{ $booking->amount }}</p>
                        </div>
                        <div class="flex  justify-between">
                            <p class="text-base-70 inline-flex items-center gap-3">
                                <span class="  ">
                                    <svg width="16" height="18" viewBox="0 0 16 18" fill="none"
                                         xmlns="http://www.w3.org/2000/svg">
                                        <path
                                                d="M5.50016 7.75L7.16683 9.41667L10.9168 5.66667M14.6668 16.5V5.5C14.6668 4.09987 14.6668 3.3998 14.3943 2.86502C14.1547 2.39462 13.7722 2.01217 13.3018 1.77248C12.767 1.5 12.067 1.5 10.6668 1.5H5.3335C3.93336 1.5 3.2333 1.5 2.69852 1.77248C2.22811 2.01217 1.84566 2.39462 1.60598 2.86502C1.3335 3.3998 1.3335 4.09987 1.3335 5.5V16.5L3.62516 14.8333L5.7085 16.5L8.00016 14.8333L10.2918 16.5L12.3752 14.8333L14.6668 16.5Z"
                                                stroke="currentcolor" stroke-width="1.67" stroke-linecap="round"
                                                stroke-linejoin="round" />
                                    </svg>

                                </span>
                                Payment Method:
                            </p>
                            <p class="text-lg">{{ $paymentProcessor }}</p>
                        </div>
                    </div>

                </div>
                <div class="max-w-[603px] mx-auto mt-14">
                    <h2 class="text-3xl ">
                        {{ $trip->name }}
                    </h2>
                    <div class="flex items-center justify-between mt-6">
                        <div class="max-w-[143px]">
                            <span class="text-base-70 ">Starts on:</span>
                            <h3 class="">{{ $booking->starts_at->format('j M, Y') }}</h3>
                        </div>
                        <div class="">
                            <span class="inline-block text-primary-100">
                                <ArrowLeftSvg class="rotate-180" />
                            </span>
                        </div>
                        <div class="max-w-[143px]">
                            <span>Ends on:</span>
                            <h3 class="">{{ $endsOn->format('j M, Y') }}</h3>
                        </div>
                    </div>
                </div>
                @foreach($booking->travellers as $traveller)
                    <div class="max-w-[603px] mx-auto mt-14">
                        <h2 class="text-3xl mb-4">
                            Passenger {{ $loop->iteration }}:
                        </h2>
                        <div class="border-b border-base-30"></div>
                        <div class="flex items-center justify-between mt-6">
                            <div class="space-y-6">
                                <div>
                                    <span class="text-base-70 ">Full Name:</span>
                                    <h3 class="">{{ $traveller->honorific }} {{ $traveller->full_name }}</h3>
                                </div>
                                @if($traveller->phone)
                                    <div>
                                        <span class="text-base-70 ">Phone:</span>
                                        <h3 class="">{{ $traveller->phone }}</h3>
                                    </div>
                                @endif
                            </div>

                            <div class="space-y-6">
                                @if ($traveller->email)
                                    <div>
                                        <span class="text-base-70 ">Email Address:</span>
                                        <h3 class="">{{ $traveller->email }}</h3>
                                    </div>
                                @endif
                                <div>
                                    <span class="text-base-70 ">Nationality</span>
                                    <h3 class="">{{ $traveller->nationality }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
                <div class="max-w-[603px] mx-auto mt-14">
                    <h2 class="text-3xl mb-4">
                        Passenger 2:
                    </h2>
                    <div class="border-b border-base-30"></div>
                    <div class="flex  justify-between mt-6">
                        <div class="space-y-6">
                            <div class="">
                                <span class="text-base-70 ">Full Name:</span>
                                <h3 class="">Mr. Dominic Reynolds </h3>
                            </div>
                            <div class="">
                                <span class="text-base-70 ">Nationality</span>
                                <h3 class="">American</h3>
                            </div>
                        </div>

                        <div class="space-y-6">
                            <div class="">
                                <span class="text-base-70 ">Email Address:</span>
                                <h3 class="">Mr. Dominic Reynolds </h3>
                            </div>

                        </div>
                    </div>
                </div>


            </div>
        </div>

        <footer class="bg-base-70 footer absolute bottom-0 left-0 right-0 text-white text-center py-6 px-4 ">
            <p>Copyright © WP Travel Engine. All Rights Reserved.</p>
        </footer>
    </div>
@endsection
