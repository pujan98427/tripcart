<x-mail::message>
    <div class="bg-[rgb(var(--white-color))] py-8 px-6 rounded-2xl ">
        <strong class="text-center block">Dear {{ $traveller_name }}</strong>
        <p class="text-center mt-4">
            We're thrilled to share the excitement with you as your upcoming adventure is officially booked! 🎉 Get ready for an incredible journey filled with unforgettable moments and breathtaking experiences.
        </p>
        <p class="text-center mt-4">Cheers !</p>
        <hr class=" mt-5 mb-6">
        <strong class="text-6xl block text-center">Booking Summary!</strong>
        <p class="  mt-2 text-center">Order Number #{{ $booking->slug }}</p>
        <hr class="mt-6 mb-8">
        <strong class="text-tc_lg text-center block my-8">Payment Summary:</strong>
        <div class="space-y-4">
            <div class="flex ">
                <p class="w-2/4 ">
                    Base Price
                    @foreach($booking->bookkeepings as $keeping)
                        @if($keeping->accountable_type === 'App\\Models\\TripPriceCategory')
                            <span class="block [rgb(var(--base-color-80))] mt-1">{{ $keeping->quantity }} Travellers ({{ $keeping->accountable->label }}) x {{$currency}}{{ $keeping->base_price }}
                                @if($booking->discount > 0)
                                    <span class="text-alert-green block">
                                                ({{ roundOff(($keeping->discount_amount / ($keeping->base_price + $keeping->discount_amount)) * 100, $booking->agency)}}% off)
                                            </span>
                                @endif
                            </span>
                        @endif
                    @endforeach
                </p>
                <strong class="text-base-90 w-2/4 text-right">{{$currency}}{{ $booking->amount - $extraServiceSum }}</strong>
            </div>
            <div class="flex  justify-between">
                <p class="w-2/4">
                    Extra Services

                    @foreach($booking->bookkeepings as $keeping)
                        @if($keeping->accountable_type === 'App\\Models\\ExtraServiceItem')
                            <span class="block [rgb(var(--base-color-80))] mt-1">{{ $keeping->quantity }} {{ $keeping->accountable->title }} x {{$currency}}{{ $keeping->base_price }}</span>
                        @endif
                    @endforeach
                </p>
                <strong class=" text-base-90 w-2/4 text-right">{{$currency}}{{ $keeping->quantity * $keeping->base_price }}</strong>
            </div>
            <div class="flex   bg-primary-10 rounded-lg p-4">
                <strong class="w-2/4 ">Total Price</strong>
                <strong class="w-2/4 text-right">{{$currency}}{{ $booking->amount }}</strong>
            </div>
        </div>
        <hr class="mt-6 mb-8">
        <strong class="text-tc_lg text-center block mb-6">Booking Details:</strong>
        <div class="space-y-4">
            <div class="flex  ">
                <p class="[rgb(var(--base-color-80))] w-2/4 leading-[1.5] flex">
                    <span class=" mr-3 ">
                        <svg width="18" height="20" viewBox="0 0 18 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M16.5 8.33335H1.5M12.3333 1.66669V5.00002M5.66667 1.66669V5.00002M7.75 11.6667L9 10.8334V15M7.95833 15H10.0417M5.5 18.3334H12.5C13.9001 18.3334 14.6002 18.3334 15.135 18.0609C15.6054 17.8212 15.9878 17.4387 16.2275 16.9683C16.5 16.4335 16.5 15.7335 16.5 14.3334V7.33335C16.5 5.93322 16.5 5.23316 16.2275 4.69838C15.9878 4.22797 15.6054 3.84552 15.135 3.60584C14.6002 3.33335 13.9001 3.33335 12.5 3.33335H5.5C4.09987 3.33335 3.3998 3.33335 2.86502 3.60584C2.39462 3.84552 2.01217 4.22797 1.77248 4.69838C1.5 5.23316 1.5 5.93322 1.5 7.33335V14.3334C1.5 15.7335 1.5 16.4335 1.77248 16.9683C2.01217 17.4387 2.39462 17.8212 2.86502 18.0609C3.3998 18.3334 4.09987 18.3334 5.5 18.3334Z"
                                stroke="currentcolor" stroke-width="1.67" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>
                    </span>
                    Date of Booking:
                </p>
                <p class="  w-2/4 text-right">{{ $booking->created_at->format('d M, Y') }}</p>
            </div>
            <div class="flex  justify-between">
                <p class="[rgb(var(--base-color-80))] w-2/4 leading-[1.5] flex">
                    <span class="  mr-3">
                        <svg width="16" height="18" viewBox="0 0 16 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M5.50016 7.75L7.16683 9.41667L10.9168 5.66667M14.6668 16.5V5.5C14.6668 4.09987 14.6668 3.3998 14.3943 2.86502C14.1547 2.39462 13.7722 2.01217 13.3018 1.77248C12.767 1.5 12.067 1.5 10.6668 1.5H5.3335C3.93336 1.5 3.2333 1.5 2.69852 1.77248C2.22811 2.01217 1.84566 2.39462 1.60598 2.86502C1.3335 3.3998 1.3335 4.09987 1.3335 5.5V16.5L3.62516 14.8333L5.7085 16.5L8.00016 14.8333L10.2918 16.5L12.3752 14.8333L14.6668 16.5Z"
                                stroke="currentcolor" stroke-width="1.67" stroke-linecap="round"
                                stroke-linejoin="round" />
                    </svg>
                </span>
                Total:
            </p>
            <p class="  w-2/4 text-right">{{$currency}}{{ $booking->amount }}</p>
        </div>
            <div class="flex  justify-between">
                <p class="[rgb(var(--base-color-80))] w-2/4 leading-[1.5] ">
                    <span class="  mr-3">
                        <svg width="20" height="14" viewBox="0 0 20 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M18.3332 5.33332H1.6665M9.1665 8.66666H4.99984M1.6665 3.83332L1.6665 10.1667C1.6665 11.1001 1.6665 11.5668 1.84816 11.9233C2.00795 12.2369 2.26292 12.4919 2.57652 12.6517C2.93304 12.8333 3.39975 12.8333 4.33317 12.8333L15.6665 12.8333C16.5999 12.8333 17.0666 12.8333 17.4232 12.6517C17.7368 12.4919 17.9917 12.2369 18.1515 11.9233C18.3332 11.5668 18.3332 11.1001 18.3332 10.1667V3.83332C18.3332 2.8999 18.3332 2.43319 18.1515 2.07667C17.9917 1.76307 17.7368 1.5081 17.4232 1.34831C17.0666 1.16666 16.5999 1.16666 15.6665 1.16666L4.33317 1.16666C3.39975 1.16666 2.93304 1.16666 2.57652 1.34831C2.26292 1.5081 2.00795 1.76307 1.84816 2.07667C1.6665 2.43319 1.6665 2.8999 1.6665 3.83332Z"
                                stroke="#4A5578" stroke-width="1.67" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </span>
                    Payment Method:
                </p>
                <p class="  w-2/4 text-right">{{ $paymentProcessor }}</p>
            </div>

            @if($booking->group_size)
                <div class="flex justify-between">
                    <p class="[rgb(var(--base-color-80))] w-2/4 leading-[1.5] ">
                    <span class="  mr-3">
                        <svg width="20" height="14" viewBox="0 0 20 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M18.3332 5.33332H1.6665M9.1665 8.66666H4.99984M1.6665 3.83332L1.6665 10.1667C1.6665 11.1001 1.6665 11.5668 1.84816 11.9233C2.00795 12.2369 2.26292 12.4919 2.57652 12.6517C2.93304 12.8333 3.39975 12.8333 4.33317 12.8333L15.6665 12.8333C16.5999 12.8333 17.0666 12.8333 17.4232 12.6517C17.7368 12.4919 17.9917 12.2369 18.1515 11.9233C18.3332 11.5668 18.3332 11.1001 18.3332 10.1667V3.83332C18.3332 2.8999 18.3332 2.43319 18.1515 2.07667C17.9917 1.76307 17.7368 1.5081 17.4232 1.34831C17.0666 1.16666 16.5999 1.16666 15.6665 1.16666L4.33317 1.16666C3.39975 1.16666 2.93304 1.16666 2.57652 1.34831C2.26292 1.5081 2.00795 1.76307 1.84816 2.07667C1.6665 2.43319 1.6665 2.8999 1.6665 3.83332Z"
                                stroke="#4A5578" stroke-width="1.67" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </span>
                        Group Size:
                    </p>
                    <p class="w-2/4 text-right">{{ $booking->group_size }}</p>
                </div>
            @endif
        </div>
        <hr class="mt-6 mb-8">
        <strong class="text-tc_lg  leading-[1.5]">
            {{ $trip->name }}
        </strong>
        @if($trip->type=='single day')
            <div class="flex mt-6">
                <div class="w-2/4">
                    <span class="[rgb(var(--base-color-80))]">Start Date:</span>
                    <strong class="mt-2 block">
                        @if($booking->bookingDate)
                            {{ \Carbon\Carbon::parse($booking->bookingDate->date)->format('d M, Y (D)') }}
                        @else
                            {{ $booking->starts_at->format('j M, Y (D)') }}
                        @endif
                    </strong>
                </div>
                <div class="text-right">
                    <span class="inline-block text-[rgb(var(--primary-color-100))]">
                        <img src='{{ asset('images/arrow-right.png') }}' alt="" srcset="">
                    </span>
                </div>
                <div class="w-2/4 text-right">
                    <span>Duration:</span>
                    <strong class="mt-2 block">
                        {{ $trip->hours?"$trip->hours hrs":"" }} {{ $trip->minutes?"$trip->minutes min":"" }}
                    </strong>
                </div>
                @if($booking->bookingDate && $booking->bookingDate->time)
                <div class="text-right">
                    <span class="inline-block text-[rgb(var(--primary-color-100))]">
                        <img src='{{ asset('images/arrow-right.png') }}' alt="" srcset="">
                    </span>
                </div>
                <div class="w-2/4 text-right">
                    <span>Time:</span>
                    <strong class="mt-2 block">
                        {{ \Carbon\Carbon::parse($booking->bookingDate->time)->format('h:i A') }}
                    </strong>
                </div>
                @endif
            </div>
        @else
            <div class="flex mt-6">
                <div class="w-2/4">
                    <span class="[rgb(var(--base-color-80))]">Starts on:</span>
                    <strong class="mt-2 block">
                        {{ $booking->starts_at->format('j M, Y (D)') }}
                    </strong>
                </div>
                <div class="text-right">
                    <span class="inline-block text-[rgb(var(--primary-color-100))]">
                        <img src='{{ asset('images/arrow-right.png') }}' alt="" srcset="">
                    </span>
                </div>
                <div class="w-2/4 text-right">
                    <span>Ends on:</span>
                    <strong class="mt-2 block">
                        {{ \Carbon\Carbon::parse($endsOn)->format('j M, Y (D)') }}
                    </strong>
                </div>
            </div>
        @endif
        <div class=" ">
            <hr class=" my-8 "></hr>
            @foreach($booking->travellers as $traveller)
                <p><strong class="text-tc_xl">
                        Traveller {{ $loop->iteration }}
                    </strong>
                    @if($traveller->email || $loop->index === 0)
                        <span class="text-tc_xl">(Lead Traveller)</span>
                    @endif
                </p>
                <hr class="mt-4 mb-6"></hr>
                <div class="flex">
                    <div class="w-2/4 ">
                        <div>
                            <span class="[rgb(var(--base-color-80))] ">Full Name:</span>
                            <strong class=" block mt-2">{{ $traveller->honorific }} {{ $traveller->full_name }}</strong>
                        </div>
                        @if($traveller->phone)
                            <div class="mt-6">
                                <span class="[rgb(var(--base-color-80))] ">Phone:</span>
                                <strong class=" block mt-2">{{ $traveller->phone }}</strong>
                            </div>
                        @endif
                        <div class="mt-6">
                            <span class="[rgb(var(--base-color-80))] mt-6">Date of Birth:</span>
                            <strong class=" block mt-2">{{ $traveller->dob->format('j M, Y') }}</strong>
                        </div>
                    </div>
                    <div class="w-2/4 ">
                        @if ($traveller->email)
                            <div>
                                <span class="[rgb(var(--base-color-80))] ">Email Address:</span>
                                <strong class=" block mt-2">{{ $traveller->email }}</strong>
                            </div>
                        @endif
                        <div class="mt-6">
                            <span class="[rgb(var(--base-color-80))] ">Nationality:</span>
                            <strong class=" block mt-2">{{ $traveller->nationality }}</strong>
                        </div>
                    </div>
                </div>
                <hr class="my-6"></hr>
            @endforeach
            @if($booking->customer_note)
                <div class="mt-6">
                    <span class="[rgb(var(--base-color-80))] ">Special Request / Comments</span>
                    <strong class=" block mt-2">{{ $booking->customer_note }}</strong>
                </div>
            @endif
            <div class="text-center">
                <img class="" src="{{ asset('/images/newsletter-image.png') }}" alt="">
                <strong class="  text-center block mt-2"> Have questions or need assistance?</strong>
                <p class="text-center block mt-3">If you need any help whatsoever or just want to chat, our customer support team
                    is here to help.</p>
                <button
                    class="mt-4   text-center px-6 py-2.5 border-0  rounded-lg  text-[rgb(var(--white-color))]    font-medium transition-all  bg-gradient-custom">
                    Send Email</button>
                    <a href="" class="font-semibold mt-6 block text-[rgb(var(--primary-color-100))] no-underline">Following us?</a>
                    <div class="mt-6 space-x-6">
                        <a href="" class="inline-block" ><img src="{{ asset('/images/facebook.svg') }}" alt=""></a>
                        <a href="" class="inline-block"><img src="{{ asset('/images/twitter.svg') }}" alt=""></a>
                        <a href="" class="inline-block"><img src="{{ asset('/images/instagram.svg') }}" alt=""></a>
                        <a href="" class="inline-block"><img src="{{ asset('/images/pinterest.svg') }}" alt=""></a>
                    </div>
            </div>
        </div>
        <p class="text-center mt-6">Thanks,
        </p>
        <p class="text-center mt-2">
            {{ config('app.name') }}
        </p>
    </div>
</x-mail::message>
