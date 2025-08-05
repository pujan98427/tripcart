<div>
    <div x-data="bookingComponent()" x-init="init" x-effect="handlePackageChange($store.packageStore.selectedPackage)">
        <div>
            <h2 class="text-tc_4xl title">{{ translation('booking') }}</h2>

            <div class="mt-8">
                <template x-if="dates.selectors.length > 1">
                    {{-- mb-14 --}}
                    <div :class="groupSizeTitles.length > 1? '':'mb-14'">
                        <div class="lg:grid grid-cols-6 gap-4 hidden">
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
                                    class="items-center border rounded p-3 text-tc_sm font-medium single-date"
                                    :aria-current="item.current ? 'page' : ''"
                                >
                                    <span
                                        x-text="item.translated_label"
                                    ></span>
                                </button>
                            </template>
                        </div>
                    </div>
                </template>

                <select
                    class="sass-ui lg:hidden border border-[rgb(var(--base-color-30))] pl-4 py-2.5 pr-8 w-full rounded"
                    :class="groupSizeTitles.length > 1 ? 'mb-3':'mb-7'"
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

{{--                group size selector--}}
                <template x-if="groupSizeTitles.length > 1 && showGroupSizeHandler">
                    <div
                        class="lg:mt-9 mb-7 py-1 sticky px-1 top-[46px] space-y-2 z-10 bg-white space-x-2"
                    >
                        <strong class="text-tc_sm inline-block">
                            {{ translation('select-group-size') }}:
                        </strong>
                        <template
                            x-for="(item, index) in groupSizeTitles"
                            class="hidden"
                            x-cloak
                        >
                            <span
                                x-text="item.group_name"
                                x-on:click="toggleGroupSizeHandler(index)"
                                :class="{
                                        'bg-[rgb(var(--primary-color-100))] text-white': item.current,
                                        'bg-[rgba(var(--primary-color-100),0.1)] text-[rgb(var(--primary-color-100))]': !item.current
                                    }"
                                class="inline-block cursor-pointer hover:text-white transition-all duration-300 ease-in-out hover:bg-[rgb(var(--primary-color-100))] rounded-2xl px-4 py-1 text-tc_xs font-semibold"
                            ></span>
                        </template>
                    </div>
                </template>
{{--                end group size selector--}}

                <div class="flex flex-col gap-7 lg:gap-10 booking-container" :class="!showGroupSizeHandler ? 'mt-7 lg:mt-14' : ''">
                    <template
                        x-for="(date, index) in dates.dates[selectedIndex]"
                        :key="index"
                        class="hidden"
                    >

                        <template
                            x-if="
                                (date.available == null || date.available >= 0) &&
                                    matchesSelectedGroupSize(date) &&
                                    date.start.start_at >= new Date().toISOString().split('T')[0]
                            "
                        >
                            <div
                                class="booking-item"
                                x-data="{
                                    startDate: date.start.start_at,
                                    diffInDays: 0,
                                }"
                                x-init="calculateDiffInDays(startDate)"
                                x-show="diffInDays >= cutOfTime"
                            >
                                <div
                                    class="transition transform shadow-4 px-6 pt-10 pb-6 rounded-2xl"
                                >
                                    <template
                                        x-if="
                                            (getDatePriceDiscount(date).length > 0 ||
                                                (getTripPriceGroupDiscounts()?.length > 0 &&
                                                    getTripDefaultSellingPrice() == getDatePrice(date).selling)) &&
                                                date.available != 0 &&
                                                getDatePrice(date).group_discount_type == 'group_range_discount'
                                        "
                                    >
                                        <div
                                            class="absolute inline-block -top-2 z-50 group-discount"
                                        >
                                            <button
                                                class="font-semibold capitalize peer px-3 py-1.5 rounded-2xl whitespace-nowrap inline-block text-[rgb(var(--primary-color-100))] hover:bg-[rgba(var(--primary-color-100),0.3)] bg-[rgba(var(--primary-color-100),0.2)] text-tc_xxs sm:text-tc_xs relative z-[0]"
                                            >
                                                {{ translation('group-discount-available') }}
                                            </button>

                                            <div
                                                class="absolute invisible peer-hover:visible opacity-0 origin-[50%_0] peer-hover:opacity-100 peer-hover:auto peer-hover:scale-100 peer-hover:translate-y-0 scale-[0.75] translate-y-[19px] property left-0 top-full mt-2 min-w-[300px] sm:w-96 rounded-2xl bg-[rgb(var(--white-color))] drop-shadow-1 focus:outline-none [transition:all_0.2s_cubic-bezier(0.5,_0,_0,_1.25),opacity_0.15s_ease-out] text-tc_sm z-10"
                                            >
                                                <div class="py-5 px-6">
                                                    <div
                                                        class="flex items-center justify-between"
                                                    >
                                                        <strong
                                                            class="font-medium traveller-count"
                                                        >
                                                            {{ translation('no-of-travelers') }}
                                                        </strong>
                                                        <strong
                                                            class="font-medium price-per-person"
                                                        >
                                                            {{ translation('price-person') }}
                                                        </strong>
                                                    </div>
                                                    <div
                                                        class="border-b border-[rgb(var(--base-color-30))] separator my-4"
                                                    ></div>
                                                    <div class="space-y-4">
                                                        <template
                                                            x-if="getTripPriceGroupDiscounts()?.length > 0 && getDatePriceDiscount(date).length < 1"
                                                        >
                                                            <template
                                                                x-for="(discount, discountIndex) in getTripPriceGroupDiscounts()"
                                                                :key="discountIndex"
                                                            >
                                                                <template
                                                                    x-if="getTripPriceGroupDiscounts()[0].id == discount.id"
                                                                >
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
                                                                                x-text="discount.max_person ? discount.max_person : '∞'"
                                                                            ></span>
                                                                            {{ translation('pax') }}
                                                                        </span>
                                                                        <span
                                                                            class="text-base-90 border-b border-base-40 border-dashed max-w-[80px] w-full"
                                                                        ></span>
                                                                        <span
                                                                            x-text="getPriceWithCurrency(discount.price)"
                                                                        ></span>
                                                                    </div>
                                                                </template>
                                                            </template>
                                                        </template>
                                                        <template
                                                            x-if="getDatePriceDiscount(date).length > 0"
                                                        >
                                                            <template
                                                                x-for="(discount, indexDiscount) in getDatePriceDiscount(date)"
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
                                                                            x-text="discount.max_person ? discount.max_person : '∞'"
                                                                        ></span>
                                                                        {{ translation('pax') }}
                                                                    </span>
                                                                    <span
                                                                        class="text-base-90 border-b border-base-40 border-dashed max-w-[80px] w-full"
                                                                    ></span>
                                                                    <span
                                                                        x-text="getPriceWithCurrency(discount.price)"
                                                                    ></span>
                                                                </div>
                                                            </template>
                                                        </template>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </template>
                                    <template
                                        x-if="getDatePrice(date).discount && date.available != 0"
                                    >
                                        <span
                                            class="absolute text-tc_xxs sm:text-tc_xs -top-[10px] right-[24px] inline-block text-[14px] font-bold px-3 py-[5px] text-[rgb(var(--white-color))] rounded-2xl capitalize bg-[#FF754C] date-badge"
                                            x-text="
                                                getDatePrice(date).group_discount_type == 'group_range_discount'
                                                    ? getDatePrice(date).discount_percentage + '%' + ' {{ translation('off') }}'
                                                    : getDatePrice(date)?.group_size_details[
                                                          groupSizeTitles[selectedGroupSizeIndex]?.group_name
                                                      ]?.discount_percentage +
                                                      '%' +
                                                      ' {{ translation('off') }}'
                                            "
                                        ></span>
                                    </template>
                                    <div
                                        class="flex flex-col xl:flex-row xl:items-center xl:justify-between xl:gap-12"
                                    >
                                        <div
                                            class="flex justify-between xl:items-center gap-8"
                                        >
                                            <div class="relative">
                                                <div class="space-y-1">
                                                    <span
                                                        class="block text-tc_sm font-semibold start-day break-normal"
                                                        x-text="date.translated_start_day"
                                                    ></span>
                                                    <strong
                                                        class="text-tc_xl text-[rgb(var(--base-color-100))] block start-date"
                                                        x-text="date.translated_start_date"
                                                    ></strong>
                                                </div>
                                            </div>
                                            <span
                                                class="text-[rgb(var(--base-color-40))]"
                                            >
                                                <x-svgs.ArrowCircleRightSvg />
                                            </span>
                                            <div class="relative">
                                                <div class="space-y-1">
                                                    <span
                                                        class="block text-tc_sm font-semibold end-day break-normal"
                                                        x-text="date.translated_end_day"
                                                    ></span>
                                                    <strong
                                                        class="text-tc_xl text-[rgb(var(--base-color-100))] block end-date"
                                                        x-text="date.translated_end_date"
                                                    ></strong>
                                                </div>
                                            </div>
                                        </div>
                                        <div
                                            class="flex border-t border-[rgb(var(--base-color-30))] xl:border-none mt-4 xl:mt-0 pt-4 xl:pt-0 xl:items-center flex-row-reverse justify-between xl:flex-row gap-12"
                                        >
                                            <div class="space-y-1 text-center">
                                                <strong
                                                    class="text-tc_2xl text-[rgb(var(--base-color-100))] block selling-rpice"
                                                >
                                                    <span
                                                        class="break-normal"
                                                        x-text="
                                                            ((getDatePrice(date).group_discount_type == 'group_range_discount' || getDatePrice(date).group_size_details.length == 0)
                                                                ? getPriceWithCurrency(getDatePrice(date).selling)
                                                                : getPriceWithCurrency(getDatePrice(date)?.group_size_details[
                                                                      groupSizeTitles[selectedGroupSizeIndex]?.group_name
                                                                  ]?.price))
                                                    "
                                                    ></span>
                                                </strong>
                                                <span
                                                    x-show="getDatePrice(date).crossed != 0"
                                                    class="inline-block text-[rgb(var(--base-color-100))] lg:whitespace-nowrap font-semibold relative before:content-[''] before:w-[calc(100%_+_20px)] before:absolute before:h-0.5 before:bg-[#F54D4D] before:left-2/4 before:top-2/4 before:-translate-y-2/4 before:-translate-x-2/4 crossed-price"
                                                    x-text="getPriceWithCurrency(getDatePrice(date).crossed)"
                                                ></span>
                                            </div>
                                            <div
                                                class="space-y-1 text-tc_sm md:text-center availability"
                                            >
                                                <template
                                                    x-if="date.available != 0 || date.available == null"
                                                >
                                                    <span>
                                                        <span
                                                            class="block font-semibold date"
                                                            x-text="date.available"
                                                        ></span>
                                                        <span
                                                            class="block text-[rgb(var(--base-color-100))] break-normal"
                                                        >
                                                            {{ translation('available') }}
                                                        </span>
                                                        <template
                                                            x-if="date.seatsBooked != 0"
                                                        >
                                                            <span
                                                                class="inline-block font-medium px-3 py-0.5 rounded-2xl capitalize whitespace-nowrap bg-alert-green text-white"
                                                            >
                                                                <span
                                                                    x-text="date.seatsBooked"
                                                                ></span>
                                                                <span>
                                                                    {{ translation('booked') }}
                                                                </span>
                                                            </span>
                                                        </template>
                                                    </span>
                                                </template>
                                                <template
                                                    x-if="date.available == 0"
                                                >
                                                    <span
                                                        class="block text-[#F04438]"
                                                    >
                                                        {{ translation('sold-out') }}
                                                    </span>
                                                </template>
                                            </div>
                                        </div>

                                        <div>
                                            <template
                                                x-if="date.available == 0"
                                            >
                                                @if ($soldOutFormInfo && isset($soldOutFormInfo))
                                                    <x-button
                                                        type="button"
                                                        outline="true"
                                                        x-on:click="loadRecaptcha(); soldOutModal = !soldOutModal"
                                                        class="px-6 py-2.5 inline-block text-center whitespace-nowrap w-full xl:w-auto mt-5 xl:mt-0 book-btn group rounded border-2 font-medium transition-all text-tc_sm text-[rgb(var(--primary-color-100))] border-[rgb(var(--primary-color-100))]"
                                                    >
                                                        {{ isset($soldOutFormInfo["button_label"]) ? $soldOutFormInfo["button_label"] : "Ask a Question" }}
                                                    </x-button>
                                                @elseif ($inquiryFormInfo && isset($inquiryFormInfo))
                                                    <x-button
                                                        type="button"
                                                        outline="true"
                                                        x-on:click="loadRecaptcha(); modal = !modal"
                                                        class="px-6 py-2.5 inline-block text-center whitespace-nowrap w-full xl:w-auto mt-5 xl:mt-0 book-btn group border-2 font-medium transition-all text-tc_sm text-[rgb(var(--primary-color-100))] border-[rgb(var(--primary-color-100))]"
                                                    >
                                                        {{ isset($inquiryFormInfo["button_label"]) ? $inquiryFormInfo["button_label"] : "Ask a Question" }}
                                                    </x-button>
                                                @else
                                                    <a
                                                        class="px-6 py-2.5 inline-block text-center whitespace-nowrap w-full xl:w-auto mt-5 xl:mt-0 sold-out-btn group rounded border-2 font-medium transition-all text-tc_sm text-[rgb(var(--white-color))] bg-[rgba(var(--primary-color-100),0.4)] border-none cursor-not-allowed"
                                                        aria-disabled="true"
                                                        aria-label="link"
                                                    >
                                                        {{ translation('sold-out') }}
                                                    </a>
                                                @endif
                                            </template>
                                            <template
                                                x-if="date.available != 0 || date.available == null"
                                            >
                                                @if (! $show_custom_booking_link)
                                                    @if ($isPreview)
                                                        <a
                                                            class="px-6 py-2.5 inline-block text-center whitespace-nowrap w-full xl:w-auto mt-5 xl:mt-0 book-btn group rounded border-2 font-medium transition-all text-tc_sm text-[rgb(var(--white-color))] bg-[rgb(var(--primary-color-100))] border-[rgb(var(--primary-color-100))] hover:bg-[rgb(var(--white-color))] hover:text-[rgb(var(--primary-color-100))] hover:border-[rgb(var(--primary-color-100))]"
                                                            aria-label="link"
                                                        >
                                                            {{ translation('book-now') }}
                                                        </a>
                                                    @else
                                                        <a
                                                            :href="groupSizeTitles.length > 0 ? `${date.booking}&group_size_title=${groupSizeTitles[selectedGroupSizeIndex].group_name}${selectedTripPackageSlug ? `&pkg=${selectedTripPackageSlug}` : ''}` : `${date.booking}${selectedTripPackageSlug ? `&pkg=${selectedTripPackageSlug}` : ''}`"
                                                            class="px-6 py-2.5 inline-block text-center whitespace-nowrap w-full xl:w-auto mt-5 xl:mt-0 book-btn group rounded border-2 font-medium transition-all text-tc_sm text-[rgb(var(--white-color))] bg-[rgb(var(--primary-color-100))] border-[rgb(var(--primary-color-100))] hover:bg-[rgb(var(--white-color))] hover:text-[rgb(var(--primary-color-100))] hover:border-[rgb(var(--primary-color-100))]"
                                                            aria-label="link"
                                                        >
                                                            {{ translation('book-now') }}
                                                        </a>
                                                    @endif
                                                @else
                                                    <template
                                                        x-if="shouldShowCustomBooking"
                                                    >
                                                        <div class="custom-booking-link {{ $parentClass ?? "" }}">
                                                            @if ($show_custom_booking_link && $custom_booking_link)
                                                                @if ($custom_booking_link->type == "external_link")
                                                                    <a
                                                                        href="{{ $custom_booking_link->link }}"
                                                                        target="{{ (bool)$custom_booking_link->open_in_new_tab ? "_blank" : "_self" }}"
                                                                        class="px-6 py-2.5 inline-block text-center whitespace-nowrap max-[1024px]:w-full max-[1024px]:mt-5 book-btn group rounded border-2 font-medium transition-all text-tc_sm text-[rgb(var(--white-color))] bg-[rgb(var(--primary-color-100))] border-[rgb(var(--primary-color-100))] hover:bg-[rgb(var(--white-color))] hover:text-[rgb(var(--primary-color-100))] hover:border-[rgb(var(--primary-color-100))] {{ $anchorClass ?? "" }}"
                                                                        aria-label="booking-link"
                                                                    >
                                                                        {{ translation('book-now') }}
                                                                    </a>
                                                                @elseif ($custom_booking_link->type == "custom_html")
                                                                    {!! $custom_booking_link->html_code !!}
                                                                @endif
                                                            @endif
                                                        </div>
                                                    </template>
                                                @endif
                                            </template>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </template>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function bookingComponent() {
        return {
            tripDefaultPrice: @json($pricing),
            tripMultiPackageDefaultPrices: @json($multiPackagePricing),
            dates: @json($dates),
            groupSizeTitles: @json($groupSizeTitles),
            tripPriceGroupDiscounts: @json($groupDiscounts),
            tripPackages: @json($tripPackages),
            currency: @json($currency),
            formatCurrency: @json(formatCurrency(10000, true)),
            // bookingButtonSelfClass: 'block',
            selectedIndex: 0,
            selectedGroupSizeIndex: 0,
            selectedTripPackageSlug: null,
            cutOfTime: @json($cutOfTime) || 0,
            datePrice: null,
            prevIndex: null,
            showConfirmationBox: false,
            showGroupSizeHandler: true,
            shouldShowCustomBooking: @json($show_custom_booking_link),
            init() {
                this.dates.selectors[this.selectedIndex].current = true;
                // Check if all group_size_details are empty arrays
                const allGroupSizeEmpty = this.dates.dates[this.selectedIndex].every(
                    d => Array.isArray(d.price.group_size_details) && d.price.group_size_details.length === 0
                );
                this.showGroupSizeHandler = !allGroupSizeEmpty;
            },
            toggleHandler(index) {
                //for desktop
                // Check if all group_size_details are empty arrays
                const allGroupSizeEmpty = this.dates.dates[index].every(
                    d => Array.isArray(d.price.group_size_details) && d.price.group_size_details.length === 0
                );
                this.showGroupSizeHandler = !allGroupSizeEmpty;
                this.shouldShowCustomBooking = true;
                this.dates.selectors[this.selectedIndex].current = false;
                this.dates.selectors[index].current = true;
                this.prevIndex = this.selectedIndex;
                this.selectedIndex = index;
            },
            toggleGroupSizeHandler(index) {
                // Deselect the currently selected group size
                this.groupSizeTitles[this.selectedGroupSizeIndex].current = false;
                // Select the new group size
                this.groupSizeTitles[index].current = true;
                // Update the selected group size index
                this.selectedGroupSizeIndex = index;
            },
            matchesSelectedGroupSize(date) {
                // Check if there are multiple group sizes available and if the date has group size details
                if ((this.groupSizeTitles.length > 0) && date?.price?.group_size_details.length > 0) {
                    // Get the group size titles from the date's price details
                    let groupSizeTitles = Object.keys(date?.price?.group_size_details);
                    // Check if the selected group size is included in the date's group size titles
                    if (groupSizeTitles.includes(this.groupSizeTitles[this.selectedGroupSizeIndex].group_name)) {
                        return true;
                    }
                    return false;
                }
                // If there is no group size available, return true
                return true;
            },
            selectHandler() {
                //for mobile
                if (this.prevIndex !== null) {
                    this.dates.selectors[this.prevIndex].current = false;
                }
                this.dates.selectors[this.selectedIndex].current = true;
            },
            calculateDiffInDays(startDate) {
                let now = new Date().setHours(0, 0, 0, 0);
                let start = new Date(startDate).getTime();
                this.diffInDays =
                    Math.floor((start - now) / (1000 * 60 * 60 * 24)) + 1;
            },
            handlePackageChange(package) {
                if (package) {
                    this.selectedTripPackageSlug = package.slug;
                }
            },
            // Method to compute the current datePrice
            getDatePrice(date) {
                if (@json($isTripMultiPackage)) {
                    return date.price[this.selectedTripPackageSlug];
                }
                // console.log(date.price)
                return date.price;
            },
            getTripDefaultSellingPrice(){
                if (@json($isTripMultiPackage)) {
                    return this.tripMultiPackageDefaultPrices[this.selectedTripPackageSlug].discount_price;
                }

                return this.tripDefaultPrice.discount_price;
            },
            getTripPriceGroupDiscounts(){
                if (@json($isTripMultiPackage)) {
                    return this.tripPriceGroupDiscounts.length ? this.tripPriceGroupDiscounts[this.selectedTripPackageSlug][this.tripDefaultPrice.categoryLabel]: null;
                }
                return this.tripPriceGroupDiscounts[this.tripDefaultPrice.categoryLabel];
            },
            getDatePriceDiscount(date){
            if (@json($isTripMultiPackage)) {
                return date.datePriceDiscount[this.selectedTripPackageSlug][this.tripDefaultPrice.categoryLabel];
            }
                return date.datePriceDiscount[this.tripDefaultPrice.categoryLabel];
            },
            getPriceWithCurrency(price) {
                // Parse the formatting information
                const formatInfo = this.formatCurrency;

                // Convert price to number and apply exchange rate
                let numericPrice = parseFloat(price) * formatInfo.exchangeRate;

                let truncate = function(num, decimals) {
                    return (Math.floor(num * 10 ** decimals) / 10 ** decimals).toFixed(decimals);
                };

                // Format the number with the exact number of decimal places from settings
                // let formattedValue = numericPrice.toFixed(Math.min(formatInfo.decimal, 2));
                let formattedValue = truncate(numericPrice, formatInfo.decimal);

                // round the numericPrice if decimalRound is enabled
                if (formatInfo.decimalRound) {
                    formattedValue = Math.round(Number(formattedValue)).toString();
                }

                // Apply separators (first convert to string with decimal point)
                const parts = formattedValue.split('.');

                // Apply thousands separator to the integer part
                parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, formatInfo.thousandSeparator);

                // Rejoin with the correct decimal separator
                formattedValue = parts.join(formatInfo.decimalSeparator);

                // Replace the placeholder in the format string with the formatted value
                return formatInfo.format.replace(':amount', formattedValue);
            },
        }
    }
</script>
