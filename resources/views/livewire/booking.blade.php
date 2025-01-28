<div
    x-data="bookingTabs()"
>
    <template x-if="singleBooking==false">
        <div class="">
            <div class="border-b border-[rgb(var(--base-color-20))]">
                <nav aria-label="booking-tabs" class="-mb-px flex space-x-5">
                    <button
                        class="inline-flex items-center border-b px-1 py-3 text-xs font-semibold"
                        :class="{'tab': true, 'tab-active text-[rgb(var(--primary-color-100))]  border-[rgb(var(--primary-color-100))]': selectedBookingTab === 0,'border-transparent hover:border-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--primary-color-100))]  ': selectedBookingTab !== 0}"
                        @click="selectBookingTab(0)"
                    >
                        Active Booking
                    </button>
                    <button
                        class="inline-flex items-center border-b px-1 py-3 text-xs font-semibold"
                        :class="{'tab': true, 'tab-active text-[rgb(var(--primary-color-100))]  border-[rgb(var(--primary-color-100))]': selectedBookingTab === 1,'border-transparent hover:border-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--primary-color-100))]  ': selectedBookingTab !== 1}"
                        @click="selectBookingTab(1)"
                    >
                        Booking History
                    </button>
                </nav>
            </div>
            <div class="pt-6">
                <div
                    x-show="selectedBookingTab == 0"
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="scale-90 opacity-0"
                    x-transition:enter-end="scale-100 opacity-100"
                    class=""
                >
                    <livewire:active-booking :bookings="$activeBookings"/>
                </div>
                <div
                    class=""
                    x-show="selectedBookingTab == 1"
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="scale-90 opacity-0"
                    x-transition:enter-end="scale-100 opacity-100"
                >
                    <livewire:booking-history :bookings="$bookings"/>
                </div>
            </div>
        </div>
    </template>
    <template x-if="singleBooking==true">
        <livewire:booking-details />
    </template>
</div>
@push("scripts")
    <script>
        function bookingTabs() {
            return {
                init() {
                    this.singleBooking = false;
                    // this.$watch('selectedBooking', (value) => {
                    //     if (value) {
                    //         Livewire.dispatch('updateBookingDetails', {booking: value});
                    //     }
                    // });
                },
                // singleBooking: false,
                selectedBooking: "",
                selectedBookingTab: 0, // Default to the first tab

                // Select a tab based on the index
                selectBookingTab(index) {
                    this.selectedBookingTab = index;
                },
            };
        }
    </script>
@endpush
