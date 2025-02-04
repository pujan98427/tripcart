<div class="hr mt-5 mb-6"></div>
<strong class="text-6xl block text-center">Booking Summary!</strong>
<p class="mt-2 text-center">Order Number #{{ $order_no }}</p>
<div class="hr mt-6 mb-8"></div>
<div class="bg-primary-10 rounded-lg p-6">
    <strong class="text-tc_lg text-center block mb-6">Booking Details:</strong>
    <div class="space-y-4">
        <div class="flex">
            <p class="text-base-70 w-2/4 leading-[1.5] flex">
                <span class="mr-3">
                    <img
                        src="{{ asset("images/calendar-date.png") }}"
                        alt=""
                        srcset=""
                    />
                </span>
                Date of Booking:
            </p>
            <p class="text-base-100 w-2/4 text-right">{{$bookedAt}}</p>
        </div>
        <div class="flex justify-between">
            <p class="text-base-70 w-2/4 leading-[1.5] flex">
                <span class="mr-3">
                    <img
                        src="{{ asset("images/receipt-check.png") }}"
                        alt=""
                        srcset=""
                    />
                </span>
                Total:
            </p>
            <p class="text-base-100 w-2/4 text-right">{{$currency}}{{$amount}}</p>
        </div>
        <div class="flex justify-between">
            <p class="text-base-70 w-2/4 leading-[1.5] flex">
                <span class="mr-3">
                    <img
                        src="{{ asset("images/credit-card-02.png") }}"
                        alt=""
                        srcset=""
                    />
                </span>
                Payment Method:
            </p>
            <p class="text-base-100 w-2/4 text-right">
                {{ $paymentProcessor }}
            </p>
        </div>
    </div>
</div>
<div class="hr mt-6"></div>
<div class=" ">
    @if($lead_traveler)
    <div class="border-b border-base-30 my-8"></div>
    <p>
        <strong class="text-tc_xl text-base-100">Traveller 1</strong>
        <span class="text-tc_xl">(Lead Traveller)</span>
    </p>
    <div class="border-b border-base-30 mt-4 mb-6"></div>
    <div class="flex">
        <div class="w-2/4">
            <div>
                <span class="text-base-70">Full Name:</span>
                <strong class="font-semibold block mt-2">{{$lead_traveler->name}}</strong>
            </div>
            @if(isset($lead_traveler->phone_number) && $lead_traveler->phone_number)
            <div class="mt-6">
                <span class="text-base-70">Phone:</span>
                <strong class="block mt-2">{{$lead_traveler->phone_number}}</strong>
            </div>
            @endif
        </div>
        <div class="w-2/4">
            <div>
                <span class="text-base-70">Email Address:</span>
                <strong class="block mt-2">{{$lead_traveler->email}}</strong>
            </div>
        </div>
    </div>
    @endif
    @if($general_traveler)
    <div class="border-b border-base-30 my-8"></div>
    <p>
        <strong class="text-tc_xl text-base-100">Traveller 2</strong>
    </p>
    <div class="border-b border-base-30 mt-4 mb-6"></div>
    <div class="flex">
        <div class="w-2/4">
            <div>
                <span class="text-base-70">Full Name:</span>
                <strong class="font-semibold block mt-2">{{$general_traveler->name}}</strong>
            </div>
        </div>
        <div class="w-2/4">
            <div>
                <span class="text-base-70">Email Address:</span>
                <strong class="block mt-2">{{$general_traveler->email}}</strong>
            </div>
        </div>
    </div>
    @endif
    <div class="border-b border-base-30 my-6"></div>
</div>
@if(isset($general_traveler->notes) && $general_traveler->notes)
<div class="mt-6">
    <span class="text-base-70">Additional Notes</span>
    <strong class="block mt-2">{!! $general_traveler->notes !!}</strong>
</div>
@endif