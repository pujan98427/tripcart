@props(['dates' => []])

<div
    x-data="datePicker(@js($dates))"
    x-init="initCalendar()"
    x-cloak
>
    <div class="relative z-[1]">
        <input
            type="hidden"
            name="date"
            x-ref="date"
            :value="selectedDate"
        />
        <input
            type="text"
            x-on:click="toggleDatepicker"
            x-model="displayDate"
            x-on:keydown.escape="closeDatepicker"
            class="w-full pr-4 pl-10 py-4 font-medium leading-none text-[rgb(var(--base-color-100))] rounded-md text-tc_xs border focus:outline-none focus:ring focus:ring-[rgb(var(--primary-color-100))]"
            :class="isOpen ? 'shadow-[0px_1px_2px_0px_rgba(42,_133,_255,_0.05),_0px_0px_0px_4px_#DCEAFC] border-primary-100' : 'border-[rgb(var(--base-color-30))]'"
            :placeholder="placeholder"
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
            class="bg-white mt-12 rounded-lg shadow-[0px_12px_16px_-4px_rgba(16,_24,_40,_0.08),_0px_4px_6px_-2px_rgba(16,_24,_40,_0.03)] p-4 w-full absolute top-[8px] left-0"
            x-show.transition="isOpen"
            @click.away="closeDatepicker"
        >
            <div class="flex justify-between items-center mb-[18px] max-w-[280px] mx-auto">
                <button
                    type="button"
                    class="text-[#344054] focus:outline-none focus:shadow-outline transition ease-in-out duration-100 inline-flex cursor-pointer hover:text-[rgb(var(--primary-color-100))]"
                    @click="prevMonth"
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
                <div class="text-tc_sm font-semibold text-[rgb(var(--base-color-100))]">
                    <span x-text="MONTH_NAMES[currentMonth]"></span>
                    <span x-text="currentYear" class="ml-1"></span>
                </div>
                <button
                    type="button"
                    class="text-[#344054] focus:outline-none focus:shadow-outline transition ease-in-out duration-100 inline-flex cursor-pointer hover:text-[rgb(var(--primary-color-100))]"
                    @click="nextMonth"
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

            <div class="flex items-center gap-2.5 justify-center flex-wrap mb-3">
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
                <template x-for="blankday in blankDays" :key="blankday">
                    <div class="text-[rgb(var(--base-color-100))] w-10 h-10 font-semibold text-center text-tc_xs"></div>
                </template>
                <template x-for="(date, dateIndex) in daysInMonth" :key="dateIndex">
                    <div
                        @click="selectDate(date)"
                        class="w-10 h-10 flex items-center justify-center text-center text-sm font-semibold leading-none rounded transition ease-in-out duration-100"
                        :class="{
                            'text-[rgb(var(--base-color-100))] cursor-pointer hover:bg-[rgb(var(--primary-color-100))] hover:text-white': !isSelectedDate(date),
                            'bg-[rgb(var(--primary-color-100))] text-white': isSelectedDate(date)
                        }"
                    >
                        <p x-text="date"></p>
                    </div>
                </template>
            </div>
        </div>
    </div>
</div>

<script>
    const MONTH_NAMES = [
        'January', 'February', 'March', 'April', 'May', 'June',
        'July', 'August', 'September', 'October', 'November', 'December'
    ];
    const DAYS = ['Su', 'Mo', 'Tu', 'We', 'Th', 'Fr', 'Sat'];

    function datePicker(dates = []) {
        return {
            isOpen: false,
            selectedDate: '',
            displayDate: '',
            currentMonth: new Date().getMonth(),
            currentYear: new Date().getFullYear(),
            daysInMonth: [],
            blankDays: [],
            placeholder: 'Select Date',
            dateFormat: 'DD-MM-YYYY',

            initCalendar() {
                this.updateCalendar();
            },

            toggleDatepicker() {
                this.isOpen = !this.isOpen;
            },

            closeDatepicker() {
                this.isOpen = false;
            },

            updateCalendar() {
                const daysInMonth = new Date(this.currentYear, this.currentMonth + 1, 0).getDate();
                const firstDayOfMonth = new Date(this.currentYear, this.currentMonth, 1).getDay();
                
                this.blankDays = Array.from({ length: firstDayOfMonth }, (_, i) => i + 1);
                this.daysInMonth = Array.from({ length: daysInMonth }, (_, i) => i + 1);
            },

            formatDate(date) {
                const day = String(date.getDate()).padStart(2, '0');
                const month = String(date.getMonth() + 1).padStart(2, '0');
                const year = date.getFullYear();
                
                return this.dateFormat === 'YYYY-MM-DD' 
                    ? `${year}-${month}-${day}`
                    : `${day}-${month}-${year}`;
            },

            isSelectedDate(date) {
                if (!this.selectedDate) return false;
                const selected = new Date(this.currentYear, this.currentMonth, date);
                return this.selectedDate === this.formatDate(selected);
            },

            selectDate(date) {
                const selected = new Date(this.currentYear, this.currentMonth, date);
                this.selectedDate = this.formatDate(selected);
                this.displayDate = this.selectedDate;
                this.closeDatepicker();
                this.dispatchDateSelected();
            },

            prevMonth() {
                if (this.currentMonth === 0) {
                    this.currentMonth = 11;
                    this.currentYear--;
                } else {
                    this.currentMonth--;
                }
                this.updateCalendar();
            },

            nextMonth() {
                if (this.currentMonth === 11) {
                    this.currentMonth = 0;
                    this.currentYear++;
                } else {
                    this.currentMonth++;
                }
                this.updateCalendar();
            },

            dispatchDateSelected() {
                this.$dispatch('date-selected', {
                    date: this.selectedDate
                });
            }
        };
    }
</script>
