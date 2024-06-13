<div class="">
    <h2 class="text-5xl">Booking</h2>
    {{-- <p class="mt-3">Select a Departure Month</p> --}}
    <div class="mt-8">
        @if (count($dates["selectors"]) > 1)
            <div class="lg:grid grid-cols-6 gap-4 hidden">
                @foreach ($dates["selectors"] as $index => $item)
                    <button
                        wire:click="toggleHandler({{ $index }})"
                        class="{{ $item["current"] ? "bg-[rgb(var(--primary-color-100))] border-[rgb(var(--primary-color-100))] text-[rgb(var(--white-color))]" : "border-[rgb(var(--base-color-30))] hover:bg-[rgb(var(--primary-color-100))] hover:border-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))] text-[rgb(var(--base-color-50))]" }} 'inline-flex items-center border rounded-lg p-3 text-sm font-medium'"
                        aria-current="{{ $item["current"] ? "page" : "" }}"
                    >
                        {{ $item["label"] }}
                    </button>
                @endforeach
            </div>
        @endif

        <select
            class="sass-ui lg:hidden border border-[rgb(var(--base-color-30))] pl-4 py-2.5 pr-8 w-full rounded-lg"
            wire:model="selectedIndex"
            wire:change="selectHandler"
        >
            @foreach ($dates["selectors"] as $index => $item)
                <option value="{{ $index }}">{{ $item["label"] }}</option>
            @endforeach
        </select>

        <div class="mt-14 space-y-8 lg:space-y-10">
            @foreach ($dates["dates"][$selectedIndex] as $date)
                <?php
                $startDate = Carbon\Carbon::createFromFormat(
                    "Y-m-d H:i:s",
                    $date["start"]["start_at"],
                );
                $now = Carbon\Carbon::now()->startOfDay();
                $diffInDays = $startDate->diffInDays($now) + 1;
                $cutoffTime = isset($cutOfTime) ? $cutOfTime : 0;
                ?>

                @if ($diffInDays > $cutoffTime)
                    <div
                        class="{{ $loop->index > 4 ? $bookingCardClass : "" }} shadow-4 relative px-6 transition-all duration-1000 pt-10 pb-6 rounded-2xl"
                    >
                        @if ($date["hasGroupDiscount"])
                           
                                <div class="absolute group -top-2.5">
                                    <button
                                        class="font-semibold  capitalize px-3 py-1.5 rounded-2xl whitespace-nowrap  inline-block  text-[rgb(var(--primary-color-100))] hover:bg-[rgba(var(--primary-color-100),0.3)] bg-[rgba(var(--primary-color-100),0.2)] text-xs "
                                    >
                                        <span>Get Instant Confirmation</span>
                                    </button>
                                    <div
                                        class="absolute invisible opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:auto group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] property left-0 md:left-2/4 top-[calc(100%_+_10px)] md:-translate-x-2/4 z-10 mt-2 w-[300px] sm:w-96 rounded-2xl bg-[rgb(var(--white-color))] drop-shadow-1 ring-1 ring-base-20 ring-opacity-5 focus:outline-none transition-[all_.2s_cubic-bezier(0.5,0,0,1.25),opacity_.15s_ease-out]"
                                        style="
                                            transition:
                                                all 0.2s
                                                    cubic-bezier(
                                                        0.5,
                                                        0,
                                                        0,
                                                        1.25
                                                    ),
                                                opacity 0.15s ease-out;
                                        "
                                    >
                                        <span
                                            class="border-[12px] -top-6 inline-block drop-shadow-1 absolute left-10 sm:left-2/4 -translate-x-2/4 border-transparent border-b-white"
                                        ></span>
                                        <div class="py-5 px-6">
                                            <div
                                                class="flex items-center justify-between"
                                            >
                                                <strong class="font-medium">
                                                    No. of Travellers
                                                </strong>
                                                <strong class="font-medium">
                                                    Price/Person
                                                </strong>
                                            </div>
                                            <div
                                                class="border-b border-[rgb(var(--base-color-30))] my-4"
                                            ></div>
                                            <div class="space-y-4">
                                                @foreach ($groupDiscounts as $discount)
                                                    <div
                                                        class="flex items-center justify-between"
                                                    >
                                                        <span
                                                            class="text-base-90 inline-block"
                                                        >
                                                            {{ $discount["min_person"] }}
                                                            -
                                                            {{ $discount["max_person"] ?: "Unlimited" }}
                                                            Pax
                                                        </span>
                                                        <span
                                                            class="text-base-90 border-b border-base-40 border-dashed max-w-[80px] w-full"
                                                        ></span>
                                                        <span
                                                            class="text-base-90"
                                                        >
                                                            {{ $currency }}
                                                            {{ $discount["price"] }}
                                                        </span>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>
                           
                        @endif

                        @if ($date["price"]["discount"])
                            <span
                                class="absolute -top-2.5 right-6 inline-block text-sm font-bold px-3 py-0.5 text-[rgb(var(--white-color))] rounded-2xl capitalize bg-[#FF754C]"
                            >
                                {{ $date["price"]["discount_percentage"] }}%
                                off
                            </span>
                        @endif

                        <div
                            class="flex flex-col lg:flex-row lg:items-center lg:justify-between lg:gap-12"
                        >
                            <div
                                class="flex justify-between lg:items-center gap-8"
                            >
                                <div class="relative">
                                    <div class="space-y-1">
                                        <span
                                            class="text-[rgb(var(--base-color-70))] block font-semibold"
                                        >
                                            {{ $date["start"]["day"] }}
                                        </span>
                                        <strong class="text-2xl block">
                                            {{ $date["start"]["date"] }}
                                        </strong>
                                    </div>
                                </div>
                                <span class="text-[rgb(var(--base-color-70))]">
                                    <x-svgs.ArrowCircleRightSvg />
                                </span>
                                <div class="relative">
                                    <div class="space-y-1">
                                        <span
                                            class="text-[rgb(var(--base-color-70))] block font-semibold"
                                        >
                                            {{ $date["end"]["day"] }}
                                        </span>
                                        <strong class="text-2xl block">
                                            {{ $date["end"]["date"] }}
                                        </strong>
                                    </div>
                                </div>
                            </div>
                            <div
                                class="flex max-[1024px]:border-t max-[1024px]:border-[rgb(var(--base-color-30))] max-[1024px]:mt-4 max-[1024px]:pt-4 lg:items-center flex-row-reverse justify-between lg:flex-row gap-12"
                            >
                                <div class="space-y-1 text-center">
                                    <strong class="text-3xl block">
                                        {{ $currency }}{{ $date["price"]["selling"] }}
                                    </strong>
                                    <span
                                        class="inline-block lg:whitespace-nowrap text-lg font-semibold relative before:content-[''] before:w-[calc(100%_+_20px)] before:absolute before:h-0.5 before:bg-[#F54D4D] before:left-2/4 before:top-2/4 before:-translate-y-2/4 before:-translate-x-2/4"
                                    >
                                        {{ $currency }}{{ $date["price"]["crossed"] }}
                                    </span>
                                </div>
                                <div class="space-y-1 md:text-center">
                                    <span
                                        class="text-[rgb(var(--base-color-70))] block font-semibold"
                                    >
                                        {{ $date["available"] }}
                                    </span>
                                    <span class="block">Available</span>
                                </div>
                            </div>
                            <div class="">
                                {{-- <x-button class="px-6 py-2.5 max-[1024px]:w-full max-[1024px]:mt-5">Book Now</x-button> --}}
                                <a
                                    class="px-6 py-2.5 inline-block text-center whitespace-nowrap max-[1024px]:w-full max-[1024px]:mt-5 group rounded-lg border-2 text-[rgb(var(--button-font-color))] bg-[rgb(var(--button-bg-color))] border-[rgb(var(--button-border-color))] hover:bg-[rgb(var(--button-hover-bg-color))] hover:text-[rgb(var(--button-hover-font-color))] hover:border-[rgb(var(--button-hover-border-color))] font-medium transition-all"
                                    href="{{ $date["booking"] }}"
                                >
                                    Book Now
                                </a>
                            </div>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>

        @if (count($dates["dates"][$selectedIndex]) > 5)
            <div class="{{ $bookingButtonSelfClass }} text-center">
                <x-button-primary-blue
                    type="button"
                    class="mt-6 lg:mt-8 py-3 px-10"
                    wire:click="toggleBookingCards"
                >
                    Show More Upcoming Dates
                </x-button-primary-blue>
            </div>
        @endif
    </div>
</div>
