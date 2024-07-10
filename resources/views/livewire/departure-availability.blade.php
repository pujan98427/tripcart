<div>
    <div x-data="bookingComponent()" x-init="init">
        <div x-bind:class="{ 'hidden': isDataLoading }">
            <h2 class="text-5xl">Booking</h2>
            {{-- <p class="mt-3">Select a Departure Month</p> --}}
            <div class="mt-8">
                <template x-if="dates.selectors.length > 1">
                    <div class="lg:grid grid-cols-6 gap-4 hidden">
                        <template x-for="(item, index) in dates.selectors" :key="index">
                            <button
                                x-on:click="toggleHandler(index)"
                                :class="{
                                    'bg-[rgb(var(--primary-color-100))] border-[rgb(var(--primary-color-100))] text-[rgb(var(--white-color))]': item.current,
                                    'border-[rgb(var(--base-color-30))] hover:bg-[rgb(var(--primary-color-100))] hover:border-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))] text-[rgb(var(--base-color-50))]': !item.current
                                }"
                                class="items-center border rounded-lg p-3 text-sm font-medium"
                                :aria-current="item.current ? 'page' : ''"
                            >
                                <span x-text="item.label"></span>
                            </button>
                        </template>
                    </div>
                </template>
                <select
                    x-bind:class="{ 'sass-ui': true, 'lg:hidden': true, 'border-[rgb(var(--base-color-30))] pl-4 py-2.5 pr-8 w-full rounded-lg': true }"
                    x-model="selectedIndex"
                    x-on:change="selectHandler"
                    aria-labelledby="dates-selector"
                >
                    <template x-for="(item, index) in dates.selectors" :key="index">
                        <option x-bind:value="index" x-text="item.label"></option>
                    </template>
                </select>
                <div class="mt-14 space-y-8 lg:space-y-10">
                    <template x-if="isDataLoading">
                        <div class="md:mt-16 mt-6 text-center">
                            <div class="loader w-20 text-[rgb(var(--primary-color-100))] mx-auto"></div>
                            <div class="loader-text mx-auto mt-5"></div>
                        </div>
                    </template>
                    <template x-if="!isDataLoading">
                        <template x-for="(date, index) in dates.dates[selectedIndex]" :key="index">
                            <div x-data="{ startDate: date.start.start_at, diffInDays: 0 }" x-init="let now = new Date().setHours(0,0,0,0); let start = new Date(startDate).getTime(); diffInDays = Math.floor((start - now) / (1000 * 60 * 60 * 24)) + 1;">
                                <template x-if="diffInDays > cutOfTime">
                                    <template x-if="index <= 4 || bookingCardClass === 'block'">
                                        <div x-bind:class="{ 'hidden': index > 4 && bookingCardClass !== 'block', 'shadow-4 relative px-6 transition-all duration-1000 pt-10 pb-6 rounded-2xl': true }">
                                            <template x-if="date.hasGroupDiscount">
                                                <div class="absolute group -top-2.5">
                                                    <button
                                                        class="font-semibold capitalize px-3 py-1.5 rounded-2xl whitespace-nowrap inline-block text-[rgb(var(--primary-color-100))] hover:bg-[rgba(var(--primary-color-100),0.3)] bg-[rgba(var(--primary-color-100),0.2)] text-xs"
                                                        x-on:mouseover="showConfirmationBox = true"
                                                        x-on:mouseleave="showConfirmationBox = false"
                                                    >
                                                        <span>Get Instant Confirmation</span>
                                                    </button>
                                                    <div
                                                        x-bind:class="{ 'invisible': !showConfirmationBox, 'opacity-100': showConfirmationBox }"
                                                        class="absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:auto group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] property left-0 md:left-2/4 top-[calc(100%_+_10px)] md:-translate-x-2/4 z-10 mt-2 w-[300px] sm:w-96 rounded-2xl bg-[rgb(var(--white-color))] drop-shadow-1 ring-1 ring-base-20 ring-opacity-5 focus:outline-none transition-[all_.2s_cubic-bezier(0.5,0,0,1.25),opacity_.15s_ease-out]"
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
                                                            <div class="flex items-center justify-between">
                                                                <strong class="font-medium">No. of Travellers</strong>
                                                                <strong class="font-medium">Price/Person</strong>
                                                            </div>
                                                            <div class="border-b border-[rgb(var(--base-color-30))] my-4"></div>
                                                            <div class="space-y-4">
                                                                <template x-for="(discount, discountIndex) in groupDiscounts" :key="discountIndex">
                                                                    <div class="flex items-center justify-between">
                                                                        <span class="inline-block">
                                                                            <span x-text="discount.min_person"></span> - <span x-text="discount.max_person ? discount.max_person : 'Unlimited'"></span> Pax
                                                                        </span>
                                                                        <span class="text-base-90 border-b border-base-40 border-dashed max-w-[80px] w-full"></span>
                                                                        <span x-text="currency + discount.price"></span>
                                                                    </div>
                                                                </template>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </template>
                                            <template x-if="date.price.discount">
                                                <span class="absolute -top-[10px] right-[24px] inline-block text-[14px] font-bold px-[12px] py-[2px] text-[rgb(var(--white-color))] rounded-2xl capitalize bg-[#FF754C]" x-text="date.price.discount_percentage + '%' + ' off'"></span>
                                            </template>
                                            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between lg:gap-12">
                                                <div class="flex justify-between lg:items-center gap-8">
                                                    <div class="relative">
                                                        <div class="space-y-1">
                                                            <span class="block font-semibold" x-text="date.start.day"></span>
                                                            <strong class="text-2xl block" x-text="date.start.date"></strong>
                                                        </div>
                                                    </div>
                                                    <span>
                                                        <!-- Replace with your SVG component -->
                                                        <x-svgs.ArrowCircleRightSvg />
                                                    </span>
                                                    <div class="relative">
                                                        <div class="space-y-1">
                                                            <span class="block font-semibold" x-text="date.end.day"></span>
                                                            <strong class="text-2xl block" x-text="date.end.date"></strong>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="flex max-[1024px]:border-t max-[1024px]:border-[rgb(var(--base-color-30))] max-[1024px]:mt-4 max-[1024px]:pt-4 lg:items-center flex-row-reverse justify-between lg:flex-row gap-12">
                                                    <div class="space-y-1 text-center">
                                                        <strong class="text-3xl block" x-text="currency + date.price.selling"></strong>
                                                        <span class="inline-block lg:whitespace-nowrap text-lg font-semibold relative before:content-[''] before:w-[calc(100%_+_20px)] before:absolute before:h-0.5 before:bg-[#F54D4D] before:left-2/4 before:top-2/4 before:-translate-y-2/4 before:-translate-x-2/4" x-text="currency + date.price.crossed"></span>
                                                    </div>
                                                    <div class="space-y-1 md:text-center">
                                                        <span class="block font-semibold" x-text="date.available"></span>
                                                        <span class="block">Available</span>
                                                    </div>
                                                </div>
                                                <div>
                                                    <a :href="date.booking">
                                                        <x-button type="button" class="px-6 py-2.5 inline-block text-center whitespace-nowrap max-[1024px]:w-full max-[1024px]:mt-5">Book Now</x-button>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </template>
                                </template>
                            </div>
                        </template>
                    </template>
                </div>
                <template x-if="dates.dates[selectedIndex].length > 5">
                    <div :class="[bookingButtonSelfClass, 'text-center']">
                        <x-button
                            type="button"
                            class="mt-6 lg:mt-8 py-3 px-10"
                            x-on:click="toggleBookingCards(false)"
                        >
                            Show More Upcoming Dates
                        </x-button>
                    </div>
                </template>
            </div>
        </div>
    </div>
</div>

<script>
    function bookingComponent() {
        return {
            dates: @json($dates),
            groupDiscounts: @json($groupDiscounts),
            currency: @json($currency),
            isDataLoading: false,
            bookingCardClass: 'hidden',
            bookingButtonSelfClass: 'block',
            selectedIndex: 0,
            cutOfTime: @json($cutOfTime) || 0,
            init() {
                this.dates.selectors[this.selectedIndex].current = true;
            },
            toggleHandler(index) {
                this.isDataLoading = true;
                this.dates.selectors[this.selectedIndex].current = false;
                this.prevIndex = this.selectedIndex;
                this.dates.selectors[index].current = true;
                this.selectedIndex = index;
                this.toggleBookingCards(true);
                this.isDataLoading = false;
            },
            selectHandler() {
                this.isDataLoading = true;
                if (this.prevIndex !== null) {
                    this.dates.selectors[this.prevIndex].current = false;
                }
                this.dates.selectors[this.selectedIndex].current = true;
                this.toggleBookingCards(true);
                this.isDataLoading = false;
            },
            toggleBookingCards(reverse = false) {
                if (!reverse) {
                    this.bookingCardClass = 'block';
                    this.bookingButtonSelfClass = 'hidden';
                    this.isDataLoading = false;
                    return;
                }
                this.bookingCardClass = 'hidden';
                this.bookingButtonSelfClass = 'block';
                this.isDataLoading = false;
            },
        }
    }
</script>
