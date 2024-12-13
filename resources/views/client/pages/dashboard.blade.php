@extends("layouts.master", ["class" => "pages"])
@section("content")
    <div class="shadow-11">
        @livewire("header", ["navigations" => $navigations])
    </div>
    <div class="" x-data="tabs()">
        <div class="header-bg bg-base-10">
            <div class="container-1320 mx-auto pt-8  md:pt-14 ">
                <div class="pb-16 md:pb-24 flex sm:items-center gap-4 flex-col sm:flex-row">
                    <div class="flex-1">
                        <h1 class="text-tc_6xl">My Account</h1>
                        <strong
                            class="text-tc_2xl inline-block mt-3 sm:mt-6 text-[rgb(var(--base-color-100))]"
                        >
                            Hello {{ authClientUser('first_name') }}!
                        </strong>
                        <p class="mt-2 sm:mt-3 text-[rgb(var(--base-color-100))]">
                            You can manage your booking and profile from here.
                        </p>
                    </div>
                    <div class="">
                        <a href="{{route('client.logout')}}"
                            class="font-medium text-tc_sm hover:opacity-90 inline-flex gap-2 items-center bg-white shadow-1 rounded py-2.5 px-6"
                        >
                            <span class="text-alert-red">
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="21"
                                    height="20"
                                    viewBox="0 0 21 20"
                                    fill="none"
                                >
                                    <path
                                        d="M5.49992 6.66667L2.16659 10M2.16659 10L5.49992 13.3333M2.16659 10H12.9999M7.99992 3.50337C9.06221 2.86523 10.2956 2.5 11.611 2.5C15.5998 2.5 18.8333 5.85786 18.8333 10C18.8333 14.1421 15.5998 17.5 11.611 17.5C10.2956 17.5 9.06221 17.1348 7.99992 16.4966"
                                        stroke="#F04438"
                                        stroke-width="1.67"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    />
                                </svg>
                            </span>
                            Log Out
                        </a>
                    </div>
                </div>
                <nav aria-label="Tabs" class="-mb-px flex gap-1">
                    <button
                        class=" hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))] inline-flex items-center b  px-3 sm:px-8 py-3 text-tc_xs sm:text-tc_sm font-medium  transition-all duration-300 ease-in-out"
                        :class="{'tab': true, 'tab-active bg-[rgb(var(--primary-color-100))]  text-[rgb(var(--white-color))]': selectedTab === 0,'text-[rgb(var(--base-color-100))]  bg-[rgba(var(--base-color-100),0.06)]': selectedTab !== 0}"
                        @click="selectTab(0)"
                        >
                    Booking
                    </button>
                    <button
                        class="hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))]  inline-flex items-center b  px-3 sm:px-8 py-3 text-tc_xs sm:text-tc_sm  font-medium transition-all duration-300 ease-in-out"
                     :class="{'tab': true, 'tab-active bg-[rgb(var(--primary-color-100))]  text-[rgb(var(--white-color))]': selectedTab === 1,'text-[rgb(var(--base-color-100))]  bg-[rgba(var(--base-color-100),0.06)]': selectedTab !== 1}"
                     @click="selectTab(1)"
                        >
                    Address
                    </button>
                    <button
                        class="hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))]  inline-flex items-center b  px-3 sm:px-8 py-3 text-tc_xs sm:text-tc_sm  font-medium transition-all duration-300 ease-in-out"
                     :class="{'tab': true, 'tab-active bg-[rgb(var(--primary-color-100))]  text-[rgb(var(--white-color))]': selectedTab === 2,'text-[rgb(var(--base-color-100))]  bg-[rgba(var(--base-color-100),0.06)]': selectedTab !== 2}"
                     @click="selectTab(2)"
                        >
                    Account Details
                    </button>
                </nav>
            </div>
        </div>
        <div class="container-1320 mx-auto  pt-8 pb-24">
            <div class="" :class="{'hidden opacity-0 transition-all duration-500 ease-in-out': selectedTab !== 0,'block opacity-100 transition-all duration-500 ease-in-out': selectedTab == 0 }">
                <livewire:booking  />
            </div>
            <div class="" :class="{'hidden opacity-0 transition-all duration-500 ease-in-out': selectedTab !== 1,'block opacity-100 transition-all duration-500 ease-in-out': selectedTab == 1 }">
               <livewire:booking-address  />
            </div>
            <div class="" :class="{'hidden opacity-0 transition-all duration-500 ease-in-out': selectedTab !== 2,'block opacity-100 transition-all duration-500 ease-in-out': selectedTab == 2 }">
                <livewire:client-account-detail  />
            </div>
        </div>
    </div>
@endsection
@push("scripts")
<script>
    function tabs() {
        return {
            selectedTab: 0,  // Default to the first tab

            // Select a tab based on the index
            selectTab(index) {
                this.selectedTab = index;
            }
        }
    }
</script>
@endpush

