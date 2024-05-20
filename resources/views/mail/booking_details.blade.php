<div class="hr mt-5 mb-6"></div>
<strong class="text-6xl block text-center">Booking Confirmed!</strong>
<p class="text-lg mt-2 text-center">Order Number #{{ $booking->slug }}</p>
<div class="hr mt-6 mb-8"></div>
<strong class="text-xl text-center block my-8">Payment Summary:</strong>
<div class="space-y-4">
    <div class="flex">
        <p class="w-2/4">
            Base Price
            @foreach ($booking->bookkeepings as $keeping)
                @if ($keeping->accountable_type === "App\\Models\\TripPriceCategory")
                    <span class="block text-base-70 mt-1">
                        {{ $keeping->quantity }} Travellers
                        ({{ $keeping->accountable->label }}) x
                        {{ $currency }}{{ $keeping->base_price - $keeping->discount_amount }}
                        @if ($booking->discount > 0)
                            <span class="text-alert-green block">
                                ({{ abs(ceil(($keeping->discount_amount / $keeping->base_price) * 100)) }}%
                                off)
                            </span>
                        @endif
                    </span>
                @endif
            @endforeach
        </p>
        <strong class="text-base-90 w-2/4 text-right">
            {{ $currency }}{{ $booking->amount - $extraServiceSum }}
        </strong>
    </div>
    <div class="flex justify-between">
        <p class="w-2/4">
            Add-ons
            @foreach ($booking->bookkeepings as $keeping)
                @if ($keeping->accountable_type === "App\\Models\\ExtraServiceItem")
                    <span class="block text-base-70 mt-1">
                        {{ $keeping->quantity }}
                        {{ $keeping->accountable->title }} x
                        {{ $currency }}{{ $keeping->base_price }}
                    </span>
                @endif
            @endforeach
        </p>
        <strong class="text-base-90 w-2/4 text-right">
            {{ $currency }}{{ $extraServiceSum }}
        </strong>
    </div>
    <div class="flex text-lg bg-primary-10 rounded-lg p-4">
        <strong class="w-2/4">Total Price</strong>
        <strong class="w-2/4 text-right">
            {{ $currency }}{{ $booking->amount }}
        </strong>
    </div>
</div>
<div class="hr mt-6 mb-8"></div>
<strong class="text-xl text-center block mb-6">Booking Details:</strong>
<div class="space-y-4">
    <div class="flex">
        <p class="text-base-70 w-2/4 leading-[1.5] flex">
            <span class="mr-3">
                <img
                    src="https://travel-saas.codewingsaas.com/images/calendar-date.png"
                    alt=""
                    srcset=""
                />
            </span>
            Date of Booking:
        </p>
        <p class="text-lg w-2/4 text-right">
            {{ $booking->created_at->format("d M, Y") }}
        </p>
    </div>
    <div class="flex justify-between">
        <p class="text-base-70 w-2/4 leading-[1.5] flex">
            <span class="mr-3">
                <img
                    src="https://travel-saas.codewingsaas.com/images/receipt-check.png"
                    alt=""
                    srcset=""
                />
            </span>
            Total:
        </p>
        <p class="text-lg w-2/4 text-right">
            {{ $currency }}{{ $booking->amount }}
        </p>
    </div>
    <div class="flex justify-between">
        <p class="text-base-70 w-2/4 leading-[1.5]">
            <span class="mr-3">
                <img
                    src="https://travel-saas.codewingsaas.com/images/credit-card-02.png"
                    alt=""
                    srcset=""
                />
            </span>
            Payment Method:
        </p>
        <p class="text-lg w-2/4 text-right">{{ $paymentProcessor }}</p>
    </div>
</div>
<div class="hr mt-6 mb-8"></div>
<strong class="text-xl leading-[1.5]">
    {{ $trip->name }}
</strong>
<div class="flex mt-6">
    <div class="w-2/4">
        <span class="text-base-70">Starts on:</span>
        <strong class="mt-2 block">
            {{ $booking->starts_at->format("j M, Y (D)") }}
        </strong>
    </div>
    <div class="text-right">
        <span class="inline-block text-[rgb(var(--primary-color-100))]">
            <img
                src="https://travel-saas.codewingsaas.com/images/arrow-right.png"
                alt=""
                srcset=""
            />
        </span>
    </div>
    <div class="w-2/4 text-right">
        <span>Ends on:</span>
        <strong class="mt-2 block">
            {{ \Carbon\Carbon::parse($endsOn)->format("j M, Y (D)") }}
        </strong>
    </div>
</div>
<div class=" ">
    <div class="hr my-8"></div>
    @foreach ($booking->travellers as $traveller)
        <p>
            <strong class="text-2xl">Traveller {{ $loop->iteration }}:</strong>
            @if ($traveller->email || $loop->index === 0)
                <span class="text-2xl">The leader</span>
            @endif
        </p>
        <div class="hr mt-4 mb-6"></div>
        <div class="flex">
            <div class="w-2/4">
                <div>
                    <span class="text-base-70">Full Name:</span>
                    <strong class="block mt-2">
                        {{ $traveller->honorific }}
                        {{ $traveller->full_name }}
                    </strong>
                </div>
                @if ($traveller->phone)
                    <div class="mt-6">
                        <span class="text-base-70">Phone:</span>
                        <strong class="block mt-2">
                            {{ $traveller->phone }}
                        </strong>
                    </div>
                @endif

                <div class="mt-6">
                    <span class="text-base-70 mt-6">Date of Birth:</span>
                    <strong class="block mt-2">
                        {{ $traveller->dob->format("j M, Y") }}
                    </strong>
                </div>
            </div>
            <div class="w-2/4">
                @if ($traveller->email)
                    <div>
                        <span class="text-base-70">Email Address:</span>
                        <strong class="block mt-2">
                            {{ $traveller->email }}
                        </strong>
                    </div>
                @endif

                <div class="mt-6">
                    <span class="text-base-70">Nationality:</span>
                    <strong class="block mt-2">
                        {{ $traveller->nationality }}
                    </strong>
                </div>
            </div>
        </div>
        <div class="hr my-6"></div>
    @endforeach
</div>
