<div>
    <div x-data="bookingComponent()" x-init="init">
        <div>
            <h2 class="text-tc_4xl title">Booking</h2>
            <div class="mt-8">
                <template x-if="dates.selectors.length > 1">
                    <div class="lg:grid grid-cols-6 gap-4 hidden mb-14">
                        <template
                            x-for="(item, index) in dates.selectors"
                            :key="index"
                        >
                            <button
                                x-on:click="toggleHandler(index)"
                                :class="{
                                    'bg-[rgb(var(--primary-color-100))] border-[rgb(var(--primary-color-100))] text-[rgb(var(--white-color))]': item.current,
                                    'border-[rgb(var(--base-color-30))] hover:bg-[rgb(var(--primary-color-100))] hover:border-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))] text-[rgb(var(--base-color-50))]': !item.current
                                }"
                                class="items-center border rounded-lg p-3 text-tc_sm font-medium single-date"
                                :aria-current="item.current ? 'page' : ''"
                            >
                                <span x-text="item.label"></span>
                            </button>
                        </template>
                    </div>
                </template>
                <select
                    class="sass-ui lg:hidden border border-[rgb(var(--base-color-30))] mb-7 pl-4 py-2.5 pr-8 w-full rounded-lg"
                    x-model="selectedIndex"
                    x-on:change="selectHandler"
                    aria-labelledby="dates-selector"
                >
                    <template
                        x-for="(item, index) in dates.selectors"
                        :key="index"
                    >
                        <option
                            x-bind:value="index"
                            x-text="item.label"
                        ></option>
                    </template>
                </select>
                <div
                    class=" flex flex-col gap-7 lg:gap-10"
                >
                    <template
                        x-for="(date, index) in dates.dates[selectedIndex]"
                        :key="index"
                        class="hidden"
                    >
                        <div
                            class="relative hover:z-[1] ["
                            x-data="{ startDate: date.start.start_at, diffInDays: 0 }"
                            x-init="calculateDiffInDays(startDate)"
                            x-show="diffInDays > cutOfTime && (index <= 4 || bookingCardClass)"
                            x-transition:enter="ease-out duration-300"
                            x-transition:enter-start="opacity-0 transform translate-y-4"
                            x-transition:enter-end="opacity-100 transform translate-y-0"
                            x-transition:leave="ease-in duration-200"
                            x-transition:leave-start="opacity-100 transform translate-y-0"
                            x-transition:leave-end="opacity-0 transform translate-y-4"
                        >
                            <div
                                class="transition transform bg-[rgb(var(--white-color))] shadow-4 z-0 px-6 pt-10 pb-6 rounded-2xl"
                            >
                                <template x-if="date.datePriceDiscount.length > 0 || groupDiscounts.length > 0">
                                    <div
                                        class="absolute inline-block -top-2 group-discount"
                                    >
                                        <button
                                            class="font-semibold relative z-[0] capitalize peer px-3 py-1.5 rounded-2xl whitespace-nowrap inline-block text-[rgb(var(--primary-color-100))] hover:bg-[rgba(var(--primary-color-100),0.3)] bg-[rgba(var(--primary-color-100),0.2)] text-tc_xs"
                                        >
                                            Group Discount Available
                                        </button>

                                        <div
                                            class="absolute opacity-0 origin-[50%_0] peer-hover:visible peer-hover:opacity-100 peer-hover:auto peer-hover:scale-100 peer-hover:translate-y-0 scale-[0.75] translate-y-[19px] property left-0 md:left-2/4 top-[calc(100%_+_10px)] md:-translate-x-2/4 mt-2 w-[300px] sm:w-96 rounded-2xl bg-[rgb(var(--white-color))] drop-shadow-1 focus:outline-none [transition:all_0.2s_cubic-bezier(0.5,_0,_0,_1.25),opacity_0.15s_ease-out] text-tc_sm z-10"
                                        >
                                            <span
                                                class="border-[12px] -top-6 inline-block drop-shadow-1 absolute left-10 sm:left-2/4 -translate-x-2/4 border-transparent border-b-white"
                                            ></span>
                                            <div class="py-5 px-6">
                                                <div
                                                    class="flex items-center justify-between"
                                                >
                                                    <strong
                                                        class="font-medium traveller-count"
                                                    >
                                                        No. of Travellers
                                                    </strong>
                                                    <strong
                                                        class="font-medium price-per-person"
                                                    >
                                                        Price/Person
                                                    </strong>
                                                </div>
                                                <div
                                                    class="border-b border-[rgb(var(--base-color-30))] separator my-4"
                                                ></div>
                                                <div class="space-y-4">
                                                    <template x-if="groupDiscounts.length > 0 && date.datePriceDiscount.length < 1">
                                                        <template
                                                            x-for="(discount, discountIndex) in groupDiscounts"
                                                            :key="discountIndex"
                                                        >
                                                            <template x-if="groupDiscounts[0].id == discount.id">
                                                                <div
                                                                    class="flex items-center justify-between"
                                                                >
                                                                    <span
                                                                        class="inline-block"
                                                                    >
                                                                        <span
                                                                            x-text="discount.min_person"
                                                                        ></span>
                                                                        -
                                                                        <span
                                                                            x-text="discount.max_person ? discount.max_person : 'Unlimited'"
                                                                        ></span>
                                                                        Pax
                                                                    </span>
                                                                    <span
                                                                        class="text-base-90 border-b border-base-40 border-dashed max-w-[80px] w-full"
                                                                    ></span>
                                                                    <span
                                                                        x-text="currency + discount.price"
                                                                    ></span>
                                                                </div>
                                                            </template>
                                                        </template>
                                                    </template>
                                                    <template x-if="date.datePriceDiscount.length > 0">
                                                        <template
                                                            x-for="(discount, indexDiscount) in date.datePriceDiscount"
                                                        >
                                                            <div
                                                                class="flex items-center justify-between"
                                                            >
                                                                <span
                                                                    class="inline-block"
                                                                >
                                                                    <span
                                                                        x-text="JSON.stringify(discount.min_person)"
                                                                    ></span>
                                                                    -
                                                                    <span
                                                                        x-text="JSON.stringify(discount.max_person) ? JSON.stringify(discount.max_person) : 'Unlimited'"
                                                                    ></span>
                                                                    Pax
                                                                </span>
                                                                <span
                                                                    class="text-base-90 border-b border-base-40 border-dashed max-w-[80px] w-full"
                                                                ></span>
                                                                <span
                                                                    x-text="currency + discount.price"
                                                                ></span>
                                                            </div>
                                                        </template>
                                                    </template>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                                <span
                                    x-if="date.price.discount"
                                    class="absolute -top-[10px] right-[24px] inline-block text-[14px] font-bold px-[12px] py-[2px] text-[rgb(var(--white-color))] rounded-2xl capitalize bg-[#FF754C] date-badge"
                                    x-text="date.price.discount_percentage + '%' + ' off'"
                                ></span>
                                <div
                                    class="flex flex-col lg:flex-row lg:items-center lg:justify-between lg:gap-12"
                                >
                                    <div
                                        class="flex justify-between lg:items-center gap-8"
                                    >
                                        <div class="relative">
                                            <div class="space-y-1">
                                                <span
                                                    class="block text-tc_sm font-semibold start-day"
                                                    x-text="date.start.day"
                                                ></span>
                                                <strong
                                                    class="text-tc_xl block start-date"
                                                    x-text="date.start.date"
                                                ></strong>
                                            </div>
                                        </div>
                                        <span>
                                            <!-- Replace with your SVG component -->
                                            <x-svgs.ArrowCircleRightSvg />
                                        </span>
                                        <div class="relative">
                                            <div class="space-y-1">
                                                <span
                                                    class="block text-tc_sm font-semibold end-day"
                                                    x-text="date.end.day"
                                                ></span>
                                                <strong
                                                    class="text-tc_xl block end-date"
                                                    x-text="date.end.date"
                                                ></strong>
                                            </div>
                                        </div>
                                    </div>
                                    <div
                                        class="flex max-[1024px]:border-t max-[1024px]:border-[rgb(var(--base-color-30))] max-[1024px]:mt-4 max-[1024px]:pt-4 lg:items-center flex-row-reverse justify-between lg:flex-row gap-12"
                                    >
                                        <div class="space-y-1  text-center">
                                            <strong
                                                class="text-tc_2xl block selling-rpice"
                                                x-text="currency + date.price.selling"
                                            ></strong>
                                            <span
                                                class="inline-block lg:whitespace-nowrap   font-semibold relative before:content-[''] before:w-[calc(100%_+_20px)] before:absolute before:h-0.5 before:bg-[#F54D4D] before:left-2/4 before:top-2/4 before:-translate-y-2/4 before:-translate-x-2/4 crossed-price"
                                                x-text="currency + date.price.crossed"
                                            ></span>
                                        </div>
                                        <div
                                            class="space-y-1 text-tc_sm md:text-center availability"
                                        >
                                            <span
                                                class="block font-semibold date"
                                                x-text="date.available"
                                            ></span>
                                            <span class="block">Available</span>
                                        </div>
                                    </div>
                                    <div>
                                        <a :href="date.booking">
                                            <x-button
                                                type="button"
                                                class="px-6 py-2.5 inline-block text-center whitespace-nowrap max-[1024px]:w-full max-[1024px]:mt-5 book-btn"
                                            >
                                                Book Now
                                            </x-button>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
                <template x-if="dates.dates[selectedIndex].length > 5">
                    <div
                        class="text-center"
                        :class="[bookingButtonSelfClass, '']"
                    >
                        {{--
                            <x-button
                            type="button"
                            class="mt-6 lg:mt-8 py-3 px-10"
                            x-on:click="toggleBookingCards(false)"
                            >
                            Show More Upcoming Dates
                            </x-button>
                        --}}
                        <x-button
                            type="button"
                            class="mt-6 lg:mt-8 py-3 px-10 upcoming-date-btn"
                            x-on:click="toggleBookingCards"
                        >
                            <span x-show="!bookingCardClass">
                                Show More Upcoming Dates
                            </span>
                            <span x-show="bookingCardClass">
                                Show Less Upcoming Dates
                            </span>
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
            bookingCardClass: false,
            // bookingButtonSelfClass: 'block',
            selectedIndex: 0,
            cutOfTime: @json($cutOfTime) || 0,
            prevIndex: null,
            showConfirmationBox: false,
            init() {
                this.dates.selectors[this.selectedIndex].current = true;
            },
            toggleHandler(index) {
                this.dates.selectors[this.selectedIndex].current = false;
                this.dates.selectors[index].current = true;
                this.prevIndex = this.selectedIndex;
                this.selectedIndex = index;
                this.bookingCardClass = true;
                this.toggleBookingCards();
            },
            selectHandler() {
                if (this.prevIndex !== null) {
                    this.dates.selectors[this.prevIndex].current = false;
                }
                this.dates.selectors[this.selectedIndex].current = true;
                this.toggleBookingCards(false);
            },
            toggleBookingCards(reverse = false) {
                this.bookingCardClass = !this.bookingCardClass;
            },
            calculateDiffInDays(startDate) {
                let now = new Date().setHours(0, 0, 0, 0);
                let start = new Date(startDate).getTime();
                this.diffInDays =
                    Math.floor((start - now) / (1000 * 60 * 60 * 24)) + 1;
            },
        };
    }
</script>
