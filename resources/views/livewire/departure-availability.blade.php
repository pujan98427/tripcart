<div class="">
    <h2 class="text-5xl ">Departures & Availability</h2>
    <div class="mt-8">
        @if(count($dates['selectors']) > 1)
            <div class="lg:flex items-center flex-wrap gap-4 hidden">
                @foreach ($dates['selectors'] as $index => $item)
                    <button wire:click="toggleHandler({{ $index }})"
                            class="{{ $item['current'] ? 'bg-primary-100 text-white' : 'border-base-30 hover:bg-primary-100 hover:text-white text-base-50' }} 'inline-flex items-center border rounded-lg px-5 py-3 text-sm font-medium'"
                            aria-current="{{ $item['current'] ? 'page' : '' }}">{{ $item['label'] }}
                    </button>
                @endforeach
            </div>
        @endif
        <select class="sass-ui lg:hidden border border-base-30 pl-4 py-2.5 pr-8 w-full rounded-lg" wire:model="selectedIndex" wire:change="selectHandler" >
            <option value="">Select Departure Dates</option>
            @foreach ($dates['selectors'] as $index => $item)
            <option value="{{ $index }}" >{{ $item['label'] }}
            </option>
            @endforeach
        </select>

        <div class="mt-14 space-y-8 lg:space-y-10">
            @foreach ($dates['dates'][$selectedIndex] as $date)
                {{--@if($item['current'])--}}
                <div class="{{ $loop->index > 4 ? $bookingCardClass : '' }} shadow-4 relative px-6 transition-all duration-1000  pt-10 pb-6 rounded-2xl">
                                        <span
                                                class="absolute  -top-2.5 inline-block text-xs font-medium px-3 py-0.5 text-primary-100 rounded-2xl capitalize bg-primary-10">Get
                                            Instant Confirmation</span>
                    @if($date['price']['discount'])
                        <span
                                class="absolute  -top-2.5 right-6 inline-block text-sm font-bold  px-3 py-0.5 text-white rounded-2xl capitalize bg-[#FF754C]">${{ $date['price']['discount'] }}
                                                off</span>
                    @endif
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between lg:gap-12 ">
                        <div class="flex justify-between gap-8">
                            <div class=" pr-14 relative">
                                <div class="space-y-1 ">
                                    <span class="text-base-70 block font-semibold ">{{ $date['start']['day'] }}</span>
                                    <strong class="text-2xl block  ">{{ $date['start']['date'] }}</strong>
                                </div>
                                <span class="text-base-40 absolute top-2/4 -translate-y-2/4 right-0">
                                    <x-svgs.ArrowCircleRightSvg />
                                </span>
                            </div>
                            <div class="  relative">
                                <div class="space-y-1 ">
                                    <span class="text-base-70 block font-semibold ">{{ $date['end']['day'] }}</span>
                                    <strong class="text-2xl block  ">{{ $date['end']['date'] }}</strong>
                                </div>
                            </div>
                        </div>
                        <div
                                class="flex max-[1024px]:border-t max-[1024px]:border-base-30 max-[1024px]:mt-4 max-[1024px]:pt-4 lg:items-center flex-row-reverse justify-between lg:flex-row gap-12 ">
                            <div class="space-y-1 text-center">
                                <strong class="text-3xl block  ">US${{ $date['price']['selling'] }}</strong>
                                <span
                                        class=" inline-block lg:whitespace-nowrap text-lg  font-semibold relative before:content-[''] before:w-[calc(100%_+_20px)] before:absolute before:h-0.5 before:bg-[#F54D4D] before:left-2/4 before:top-2/4 before:-translate-y-2/4 before:-translate-x-2/4">
                                                            US${{ $date['price']['crossed'] }}</span>
                            </div>
                            <div class="space-y-1 md:text-center">
                                <span class="text-base-70 block  font-semibold ">{{ $date['available'] }}</span>
                                <span class="block  ">Available</span>
                            </div>

                        </div>
                        <div class="">
                            {{--                            <x-button class="px-6 py-2.5 max-[1024px]:w-full max-[1024px]:mt-5">Book Now</x-button>--}}
                            <a
                                    class="px-6 py-2.5 inline-block text-center whitespace-nowrap max-[1024px]:w-full max-[1024px]:mt-5 group rounded-lg border-2 text-white border-primary-100 bg-primary-100 font-medium transition-all hover:border-primary-100/90 hover:bg-primary-100/90"
                                    href="{{ $date['booking'] }}"
                                    target="_blank"
                            >
                                Book Now
                            </a>
                        </div>
                    </div>
                </div>
                {{--                @endif--}}
            @endforeach
        </div>

        @if(count($dates['dates'][$selectedIndex]) > 5)
            <div class="{{ $bookingButtonSelfClass }} text-center">
                <x-button-primary-blue type="button" class="mt-6 lg:mt-8 py-3 px-10 "
                                       wire:click="toggleBookingCards">Show More Upcoming
                    Dates
                </x-button-primary-blue>
            </div>
        @endif

    </div>
</div>
