<div
    x-data="app(@js($dates), @js($currency), counterEvent)"
    x-init="[initDate(), getNoOfDays()]"
    x-effect="handlePackageChange($store.packageStore.selectedPackage)"
    @counter-event-updated.window="validateAvailability($event.detail)"
    x-cloak
>
    <div class="relative z-[1]">
        <input
            type="hidden"
            name="date"
            x-ref="date"
            :value="datepickerValue"
        />
        <input
            type="text"
            x-on:click="showDatepicker = !showDatepicker"
            x-model="datepickerValue"
            x-on:keydown.escape="showDatepicker = false"
            class="w-full pr-4 pl-10 py-4 font-medium leading-none text-[rgb(var(--base-color-100))] rounded-md text-tc_xs border focus:!outline-none "
            :class="showDatepicker ? 'shadow-[0px_1px_2px_0px_rgba(42,_133,_255,_0.05),_0px_0px_0px_4px_#DCEAFC] border-primary-100' : 'border-[rgb(var(--base-color-30))]'"
            placeholder="Date"
            readonly
        />
        <div class="absolute top-1 left-0 px-3 py-2 z-50">
            <svg
                class="h-6 w-6 text-[rgb(var(--base-color-100))]"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
            >
                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"
                />
            </svg>
        </div>
        <div
            class="bg-white rounded-lg mt-1  p-4 w-full border border-base-30 " x-show.transition="showDatepicker"
            x-on:click.outside="showDatepicker = false"
        >
            <div
                class="flex justify-between items-center mb-[18px] max-w-[280px] mx-auto"
            >
                <button
                    type="button" aria-label="button"
                    class="text-[#344054] focus:outline-none focus:shadow-outline transition ease-in-out duration-100 inline-flex cursor-pointer hover:text-[rgb(var(--primary-color-100))]"
                    @click="prevMonth()"
                >
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        width="7"
                        height="12"
                        viewBox="0 0 7 12"
                        fill="none"
                    >
                        <path
                            d="M6 11L1 6L6 1"
                            stroke="#344054"
                            stroke-width="1.66667"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        />
                    </svg>
                </button>
                <div
                    class="text-tc_sm font-semibold text-[rgb(var(--base-color-100))]"
                >
                    <span x-text="MONTH_NAMES[month]" class=" "></span>
                    <span x-text="year" class="ml-1"></span>
                </div>
                <button
                    type="button" aria-label="button"
                    class="text-[#344054] focus:outline-none focus:shadow-outline transition ease-in-out duration-100 inline-flex cursor-pointer hover:text-[rgb(var(--primary-color-100))]"
                    @click="nextMonth()"
                >
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        width="7"
                        height="12"
                        viewBox="0 0 7 12"
                        fill="none"
                    >
                        <path
                            d="M1 11L6 6L1 1"
                            stroke="#344054"
                            stroke-width="1.66667"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        />
                    </svg>
                </button>
            </div>

            <div
                class="flex items-center gap-2.5 justify-center flex-wrap mb-3"
            >
                <template x-for="(day, index) in DAYS" :key="index">
                    <div class=" w-10 sm:w-[45px] h-10 flex items-center justify-center">
                        <div
                            x-text="day"
                            class="text-[rgb(var(--base-color-100))] font-semibold text-center text-tc_xs"
                        ></div>
                    </div>
                </template>
            </div>

            <div class="flex flex-wrap gap-2.5 items-center">
                <template x-for="blankday in blankdays">
                    <div
                        class="text-[rgb(var(--base-color-100))] w-10 sm:w-[45px] font-semibold text-center text-tc_xs"
                    ></div>
                </template>
                <template
                    x-for="(date, dateIndex) in no_of_days"
                    :key="dateIndex"
                >
                    {{-- text-base-40 --}}
                    <div
                        @click="getFormattedPrice(year, month + 1, date) ? getDateValue(date) : null"
                        class="w-10 sm:w-[45px] h-10 flex items-center flex-col justify-center text-center text-sm font-semibold leading-none rounded transition ease-in-out duration-100"
                        :class="{
                            'text-[rgb(var(--base-color-100))] cursor-pointer hover:bg-[rgb(var(--primary-color-100))] hover:text-white': isSelectedDate(date) == false && getFormattedPrice(year, month + 1, date),
                            'text-[rgb(var(--base-color-40))] pointer-event-none': !getFormattedPrice(year, month + 1, date),
                            'bg-[rgb(var(--primary-color-100))] text-white pointer-event-none': isSelectedDate(date) == true
                        }"
                    >
                        <p x-text="date"></p>
                        <div
                            class="text-[12px] font-normal"
                            x-text="getFormattedPrice(year, month + 1, date) || ''"
                        ></div>
                    </div>
                </template>
            </div>
        </div>
    </div>
</div>

<script>
    const MONTH_NAMES = [
        "{{ $translations['January'] }}",
        "{{ $translations['February'] }}",
        "{{ $translations['March'] }}",
        "{{ $translations['April'] }}",
        "{{ $translations['May'] }}",
        "{{ $translations['June'] }}",
        "{{ $translations['July'] }}",
        "{{ $translations['August'] }}",
        "{{ $translations['September'] }}",
        "{{ $translations['October'] }}",
        "{{ $translations['November'] }}",
        "{{ $translations['December'] }}",
    ];
    const DAYS = [
        "{{ $translations['Sun'] }}",
        "{{ $translations['Mon'] }}",
        "{{ $translations['Tue'] }}",
        "{{ $translations['Wed'] }}",
        "{{ $translations['Thu'] }}",
        "{{ $translations['Fri'] }}",
        "{{ $translations['Sat'] }}",
    ];

    function app(dates, currency, counterEvent) {
        return {
            price: '',
            counterEvent: counterEvent,
            showDatepicker: false,
            datepickerValue: '',
            selectedDate: '',
            dateFormat: 'DD-MM-YYYY',
            month: '',
            year: '',
            no_of_days: [],
            blankdays: [],
            prices: {},
            datePricesFlatMap: [],
            tripPriceGroupDiscounts: @json($groupDiscounts),
            getFormattedPrice(year, month, day) {
                const formattedMonth = ('0' + month).slice(-2);
                const formattedDay = ('0' + day).slice(-2);
                const dateKey = `${year}-${formattedMonth}-${formattedDay}`;
                return this.prices[dateKey];
            },
            initDate() {
                let today;
                if (this.selectedDate) {
                    today = new Date(Date.parse(this.selectedDate));
                } else {
                    today = new Date();
                }
                this.month = today.getMonth();
                this.year = today.getFullYear();
                this.datepickerValue = this.formatDateForDisplay(today);

                this.datePricesFlatMap = dates.flatMap((date) => date);
                let datePrices = this.datePricesFlatMap.map((date) => {
                    return {
                        [date.start.start_at.split(' ')[0]]:
                            `${date.price.selling}`,
                    };
                });

                this.prices = Object.assign({}, ...datePrices);
                this.handlePackageChange(this.$store.packageStore.selectedPackage);

                const [day, month, year] = this.datepickerValue.split('-');
                this.price = this.getFormattedPrice(year, month, day) ?? '';
                this.dispatchData();
            },
            formatDateForDisplay(date) {
                let formattedDate = ('0' + date.getDate()).slice(-2); // appends 0 (zero) in single digit date
                let formattedMonthInNumber = (
                    '0' +
                    (parseInt(date.getMonth()) + 1)
                ).slice(-2);
                let formattedYear = date.getFullYear();
                if (this.dateFormat === 'DD-MM-YYYY') {
                    return `${formattedDate}-${formattedMonthInNumber}-${formattedYear}`;
                }
                if (this.dateFormat === 'YYYY-MM-DD') {
                    return `${formattedYear}-${formattedMonthInNumber}-${formattedDate}`;
                }
                return `${formattedDate}-${formattedMonthInNumber}-${formattedYear}`;
            },
            isSelectedDate(date) {
                const d = new Date(this.year, this.month, date);
                return this.datepickerValue === this.formatDateForDisplay(d)
                    ? true
                    : false;
            },
            isToday(date) {
                const today = new Date();
                const d = new Date(this.year, this.month, date);
                return today.toDateString() === d.toDateString() ? true : false;
            },
            getDateValue(date) {
                let selectedDate = new Date(this.year, this.month, date);
                this.datepickerValue = this.formatDateForDisplay(selectedDate);
                this.showDatepicker = false;
                const [day, month, year] = this.datepickerValue.split('-');
                this.price = this.getFormattedPrice(year, month, day) ?? '';
                this.dispatchData();
            },
            dispatchData() {
                const [day, month, year] = this.datepickerValue.split('-');
                let generatedDate = `${year}-${month.toString().padStart(2, '0')}-${day.toString().padStart(2, '0')}`;
                const totalTravelers = Math.max(Object.values(this.counterEvent).reduce((sum, count) => sum + count, 0), 1);
                
                // Update selling prices for all dates in datePricesFlatMap
                this.datePricesFlatMap.forEach(date => {
                    Object.entries(this.counterEvent).forEach(([category, count]) => {
                        if (date.priceCategories?.[category]) {
                            let selectedGroupDiscount;
                            const selectedPackage = Alpine.store('packageStore').selectedPackage;
                            
                            if (selectedPackage) {
                                selectedGroupDiscount = date.datePriceDiscount?.[selectedPackage.slug]?.[category]?.length ?
                                    date.datePriceDiscount?.[selectedPackage.slug]?.[category] :
                                    this.tripPriceGroupDiscounts?.[selectedPackage.slug]?.[category];
                            } else {
                                selectedGroupDiscount = date.datePriceDiscount?.[category]?.length ?
                                    date.datePriceDiscount?.[category] :
                                    this.tripPriceGroupDiscounts?.[category];
                            }
                            
                            if (selectedGroupDiscount?.length) {
                                const discount = selectedGroupDiscount.find(discount => {
                                    return count >= discount.min_person && (count <= discount.max_person || discount.max_person === null);
                                });
                                
                                if (discount) {
                                    date.priceCategories[category].selling_price = discount.price;
                                }
                            }
                        }
                    });
                });
                
                let matchedDate = this.datePricesFlatMap.filter(item => item.available === null || item.available >= totalTravelers).find((item) => {
                    let startDate = item.start.start_at.split(' ')[0];
                    return startDate === generatedDate;
                });

                let timeSlots = [];
                let booking = '';
                let priceCategories = {};
                this.price = '';
                let priceDispatch=''
                if (matchedDate) {
                    this.price = Object.entries(counterEvent).reduce((acc, [category, count]) => {
                        let sellingPrice = parseFloat(matchedDate.priceCategories?.[category]?.selling_price || 1);

                        // Check if group discount is available
                        let selectedGroupDiscount;
                        const selectedPackage = Alpine.store('packageStore').selectedPackage;
                        if (selectedPackage) {
                            selectedGroupDiscount = matchedDate.datePriceDiscount?.[selectedPackage.slug]?.[category]?.length ?
                                matchedDate.datePriceDiscount?.[selectedPackage.slug]?.[category] :
                                this.tripPriceGroupDiscounts?.[selectedPackage.slug]?.[category];
                        }else{
                            selectedGroupDiscount = matchedDate.datePriceDiscount?.[category]?.length ?
                                matchedDate.datePriceDiscount?.[category] :
                                this.tripPriceGroupDiscounts?.[category];
                        }
                        if (selectedGroupDiscount.length) {
                            const discount = selectedGroupDiscount.find(discount => {
                                return count >= discount.min_person && (count <= discount.max_person || discount.max_person === null);
                            });
                            if (discount) {
                                sellingPrice = discount.price;
                                matchedDate.priceCategories[category].selling_price = discount.price;
                            }
                        }


                        acc += sellingPrice * count;
                        return acc;
                    }, 0);
                    priceDispatch = `${this.price}`;
                    timeSlots = matchedDate.timeSlots;
                    booking = matchedDate.booking;
                    priceCategories = matchedDate.priceCategories;
                }
                this.$dispatch('date-selected', {
                    date: this.datepickerValue,
                    price: priceDispatch,
                    timeSlots: timeSlots,
                    booking: booking,
                    priceCategories: priceCategories,
                });
            },
            getNoOfDays() {
                let daysInMonth = new Date(
                    this.year,
                    this.month + 1,
                    0,
                ).getDate();
                let dayOfWeek = new Date(this.year, this.month).getDay();
                let blankdaysArray = [];
                for (var i = 1; i <= dayOfWeek; i++) {
                    blankdaysArray.push(i);
                }
                let daysArray = [];
                for (var i = 1; i <= daysInMonth; i++) {
                    daysArray.push(i);
                }
                this.blankdays = blankdaysArray;
                this.no_of_days = daysArray;
            },
            prevMonth() {
                if (this.month == 0) {
                    this.year--;
                    this.month = 11;
                } else {
                    this.month--;
                }
                this.getNoOfDays();
            },
            nextMonth() {
                if (this.month == 11) {
                    this.year++;
                    this.month = 0;
                } else {
                    this.month++;
                }
                this.getNoOfDays();
            },
            validateAvailability(counterEvent) {
                // Step 1: Calculate total travelers
                const totalTravelers = Math.max(Object.values(counterEvent).reduce((sum, count) => sum + count, 0), 1);

                // Step 2: Filter datePricesFlatMap based on availability
                const filteredDates = this.datePricesFlatMap.filter(item => item.available === null || item.available >= totalTravelers);

                // Step 3: Calculate prices for each date based on priceCategories
                const datePricesByTravelers = filteredDates.map(date => {
                    const totalPrice = Object.entries(counterEvent).reduce((acc, [category, count]) => {
                        let sellingPrice = parseFloat(date.priceCategories?.[category]?.selling_price || 1);
                        
                        // Apply group discount logic
                        let selectedGroupDiscount;
                        const selectedPackage = Alpine.store('packageStore').selectedPackage;
                        if (selectedPackage) {
                            selectedGroupDiscount = date.datePriceDiscount?.[selectedPackage.slug]?.[category]?.length ?
                                date.datePriceDiscount?.[selectedPackage.slug]?.[category] :
                                this.tripPriceGroupDiscounts?.[selectedPackage.slug]?.[category];
                        } else {
                            selectedGroupDiscount = date.datePriceDiscount?.[category]?.length ?
                                date.datePriceDiscount?.[category] :
                                this.tripPriceGroupDiscounts?.[category];
                        }
                        
                        if (selectedGroupDiscount?.length) {
                            const discount = selectedGroupDiscount.find(discount => {
                                return count >= discount.min_person && (count <= discount.max_person || discount.max_person === null);
                            });
                            if (discount) {
                                sellingPrice = discount.price;
                                date.priceCategories[category].selling_price = discount.price;
                            }
                        }
                        
                        acc += sellingPrice * count;
                        return acc;
                    }, 0);

                    return {
                        [date.start.start_at.split(' ')[0]]: `${totalPrice}`, // Format the calculated price
                    };
                });

                // Step 4: Merge the results into a single object
                this.prices = Object.assign({}, ...datePricesByTravelers);
                this.dispatchData();
            },
            // package related data
            selectedTripPackageSlug: null,
            // Method to handle package change
            handlePackageChange(package) {
                if (package) {
                    this.selectedTripPackageSlug = package.slug;
                    // Update datePricesFlatMap with the new package pricing
                    this.datePricesFlatMap = dates.flatMap((date) => date).map(item => ({
                        ...item,
                        price: item.price[package.slug] ? item.price[package.slug] : {},
                        priceCategories: item.priceCategories[package.slug] ? item.priceCategories[package.slug] : {},
                    }));

                    // Calculate prices based on current counter values
                    const totalTravelers = Math.max(Object.values(this.counterEvent).reduce((sum, count) => sum + count, 0), 1);
                    const filteredDates = this.datePricesFlatMap.filter(item => item.available === null || item.available >= totalTravelers);
                    const datePricesByTravelers = filteredDates.map(date => {
                        const totalPrice = Object.entries(this.counterEvent).reduce((acc, [category, count]) => {
                            let sellingPrice = parseFloat(date.priceCategories?.[category]?.selling_price || 1);
                            
                            // Apply group discount logic
                            let selectedGroupDiscount;
                            if (package) {
                                selectedGroupDiscount = date.datePriceDiscount?.[package.slug]?.[category]?.length ?
                                    date.datePriceDiscount?.[package.slug]?.[category] :
                                    this.tripPriceGroupDiscounts?.[package.slug]?.[category];
                            } else {
                                selectedGroupDiscount = date.datePriceDiscount?.[category]?.length ?
                                    date.datePriceDiscount?.[category] :
                                    this.tripPriceGroupDiscounts?.[category];
                            }
                            
                            if (selectedGroupDiscount?.length) {
                                const discount = selectedGroupDiscount.find(discount => {
                                    return count >= discount.min_person && (count <= discount.max_person || discount.max_person === null);
                                });
                                if (discount) {
                                    sellingPrice = discount.price;
                                    date.priceCategories[category].selling_price = discount.price;
                                }
                            }
                            
                            acc += sellingPrice * count;
                            return acc;
                        }, 0);

                        return {
                            [date.start.start_at.split(' ')[0]]: `${totalPrice}`, // Format the calculated price
                        };
                    });

                    this.prices = Object.assign({}, ...datePricesByTravelers);

                    // Re-dispatch date data to ensure UI updates
                    this.dispatchData();
                }
            },
        };
    }
</script>
