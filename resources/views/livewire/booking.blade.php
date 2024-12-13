<div x-data="bookingTabs()">
    <div class="border-b border-[rgb(var(--base-color-20))]">

        <nav aria-label="booking-tabs" class="-mb-px flex space-x-5">
            <button
             
                class="inline-flex items-center border-b  px-1 py-3 text-sm font-semibold"
                  :class="{'tab': true, 'tab-active text-[rgb(var(--primary-color-100))]  border-[rgb(var(--primary-color-100))]': selectedBookingTab === 0,'border-transparent hover:border-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--primary-color-100))]  ': selectedBookingTab !== 0}"
                  @click="selectBookingTab(0)"
            >
            Active Booking
            </button>
            <button
             
                class="inline-flex items-center border-b  px-1 py-3 text-sm font-semibold"
                  :class="{'tab': true, 'tab-active text-[rgb(var(--primary-color-100))]  border-[rgb(var(--primary-color-100))]': selectedBookingTab === 1,'border-transparent hover:border-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--primary-color-100))]  ': selectedBookingTab !== 1}"
                  @click="selectBookingTab(1)"
            >
            Booking History
            </button>
        </nav>
    </div>
    <div class="  pt-6 ">
        <div class="" :class="{'hidden opacity-0 transition-all duration-500 ease-in-out': selectedBookingTab !== 0,'block opacity-100 transition-all duration-500 ease-in-out': selectedTab == 0 }">
            <livewire:active-booking  />
        </div>
        <div class="" :class="{'hidden opacity-0 transition-all duration-500 ease-in-out': selectedBookingTab !== 1,'block opacity-100 transition-all duration-500 ease-in-out': selectedTab == 1 }">
            <livewire:booking-history  />
        </div>
        
    </div>
</div>
@push("scripts")
<script>
    function bookingTabs() {
        return {
            selectedBookingTab: 0,  // Default to the first tab

            // Select a tab based on the index
            selectBookingTab(index) {
                this.selectedBookingTab = index;
            }
        }
    }
</script>
@endpush
