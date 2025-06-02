<div class="hr mt-5 mb-6"></div>
<strong class="text-6xl block text-center">Booking Summary!</strong>
<p class="mt-2 text-center">Order Number #{{ $order_no }}</p>
<div class="hr mt-6 mb-8"></div>
<div class="bg-primary-10 rounded-lg p-6">
    <strong class="text-tc_lg text-left block mb-6">Booking Details:</strong>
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
    @if(isset($travellers) && count($travellers)) @foreach ($travellers as $index=>$traveller)<div class="border-b border-base-30 my-8"></div>
    <p><strong class="text-tc_xl text-base-100">Traveller {{++$index}}</strong></p>
    <div class="border-b border-base-30 mt-4 mb-6"></div>
    <div class="flex">
        @if (isset($traveller->honorific) || (isset($traveller->name) && !empty($traveller->name)))
        <div class="w-2/4">
            <div>
                <span class="text-base-70">Full Name:</span>
                <strong class="font-semibold block mt-2">{{$traveller->name}}</strong>
            </div>
        </div>
        @endif
        @if (isset($traveller->email) && $traveller->email)
        <div class="w-2/4">
            <div>
                <span class="text-base-70">Email Address:</span>
                <strong class="block mt-2">{{$traveller->email}}</strong>
            </div>
        </div>
        @endif
    </div>
    @endforeach @endif
    <div class="border-b border-base-30 my-6"></div>
</div>
@if(isset($travellers[0]->notes) && $travellers[0]->notes)
<div class="mt-6">
    <span class="text-base-70">Special Requests/Comments</span>
    <strong class="block mt-2">{!! $travellers[0]->notes !!}</strong>
</div>
@endif