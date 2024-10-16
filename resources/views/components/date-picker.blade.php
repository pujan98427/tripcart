<div x-data="app()" x-init="[initDate(), getNoOfDays()]" x-cloak>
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
            class="w-full pr-4 pl-10 py-4 leading-none text-[rgb(var(--base-color-100))] rounded-md text-tc_xs border border-[rgb(var(--base-color-30))] focus:outline-none focus:ring focus:ring-[rgb(var(--primary-color-100))]"
            placeholder="Select date"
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

        <!-- <div x-text="no_of_days.length"></div>
                          <div x-text="32 - new Date(year, month, 32).getDate()"></div>
                          <div x-text="new Date(year, month).getDay()"></div> -->

        <div
            class="bg-white mt-12 rounded-lg shadow p-4 w-full absolute top-0 left-0"
            x-show.transition="showDatepicker"
            @click.away="showDatepicker = false"
        >
            <div
                class="flex justify-between items-center mb-[18px] max-w-[280px] mx-auto"
            >
                <button
                    type="button"
                    class="text-[#344054] focus:outline-none focus:shadow-outline transition ease-in-out duration-100 inline-flex cursor-pointer hover:text-[rgb(var(--primary-color-100))]"
                    @click="if (month == 0) {
                                                  year--;
                                                  month = 12;
                                              } month--; getNoOfDays()"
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
                    type="button"
                    class="text-[#344054] focus:outline-none focus:shadow-outline transition ease-in-out duration-100 inline-flex cursor-pointer hover:text-[rgb(var(--primary-color-100))]"
                    @click="if (month == 11) {
                                                  month = 0;
                                                  year++;
                                              } else {
                                                  month++;
                                              } getNoOfDays()"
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
                    <div class="w-10 h-10 flex items-center justify-center">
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
                        class="text-[rgb(var(--base-color-100))] w-10 h-10 font-semibold text-center text-tc_xs"
                    ></div>
                </template>
                <template
                    x-for="(date, dateIndex) in no_of_days"
                    :key="dateIndex"
                >
                    <div
                        @click="getDateValue(date)"
                        class="cursor-pointer w-10 h-10 flex items-center flex-col justify-center text-center text-sm font-semibold leading-none rounded transition ease-in-out duration-100"
                        :class="{
                        'bg-[rgb(var(--primary-color-100))] text-white': isToday(date) == true,
                        'text-[rgb(var(--base-color-100))] hover:bg-[rgb(var(--primary-color-100))] hover:text-white': isToday(date) == false && isSelectedDate(date) == false,
                        'bg-[rgb(var(--primary-color-100))] text-white ': isSelectedDate(date) == true
                      }"
                    >
                        <p x-text="date"></p>
                        <div class="text-[12px]">$100</div>
                    </div>
                </template>
            </div>
        </div>
    </div>
</div>

<script>
    const MONTH_NAMES = [
        'January',
        'February',
        'March',
        'April',
        'May',
        'June',
        'July',
        'August',
        'September',
        'October',
        'November',
        'December',
    ];
    const MONTH_SHORT_NAMES = [
        'Jan',
        'Feb',
        'Mar',
        'Apr',
        'May',
        'Jun',
        'Jul',
        'Aug',
        'Sep',
        'Oct',
        'Nov',
        'Dec',
    ];
    const DAYS = ['Su', 'Mo', 'Tu', 'We', 'Th', 'Fr', 'Sat'];

    function app() {
        return {
            showDatepicker: false,
            datepickerValue: '',
            selectedDate: '2024-10-15',
            dateFormat: 'DD-MM-YYYY',
            month: '',
            year: '',
            no_of_days: [],
            blankdays: [],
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
            },
            formatDateForDisplay(date) {
                let formattedDay = DAYS[date.getDay()];
                let formattedDate = ('0' + date.getDate()).slice(-2); // appends 0 (zero) in single digit date
                let formattedMonth = MONTH_NAMES[date.getMonth()];
                let formattedMonthShortName =
                    MONTH_SHORT_NAMES[date.getMonth()];
                let formattedMonthInNumber = (
                    '0' +
                    (parseInt(date.getMonth()) + 1)
                ).slice(-2);
                let formattedYear = date.getFullYear();
                if (this.dateFormat === 'DD-MM-YYYY') {
                    return `${formattedDate}-${formattedMonthInNumber}-${formattedYear}`; // 02-04-2021
                }
                if (this.dateFormat === 'YYYY-MM-DD') {
                    return `${formattedYear}-${formattedMonthInNumber}-${formattedDate}`; // 2021-04-02
                }
                if (this.dateFormat === 'D d M, Y') {
                    return `${formattedDay} ${formattedDate} ${formattedMonthShortName} ${formattedYear}`; // Tue 02 Mar 2021
                }
                return `${formattedDay} ${formattedDate} ${formattedMonth} ${formattedYear}`;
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
                // this.$refs.date.value = selectedDate.getFullYear() + "-" + ('0' + formattedMonthInNumber).slice(-2) + "-" + ('0' + selectedDate.getDate()).slice(-2);
                this.isSelectedDate(date);
                this.showDatepicker = false;
            },
            getNoOfDays() {
                let daysInMonth = new Date(
                    this.year,
                    this.month + 1,
                    0,
                ).getDate();
                // find where to start calendar day of week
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
        };
    }
</script>
