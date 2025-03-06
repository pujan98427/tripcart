
<div class="" x-data="initActiveBooking()">
    <template x-if="bookings.length < 1">
        <x-empty-case title="No Upcoming Tours" description="You have no upcoming tours at the moment."></x-empty-case>
    </template>

    <template x-else x-for="(booking, index) in bookings">
        <div class="">
            <div class="bg-[rgb(var(--white-color))] booking-list-item">
                <div class="">
                    <div class="flex items-center tablet-md:flex-row flex-col gap-6">
                        <div class="relative tablet-md:max-w-[321px] w-full">
                            <div
                                class="relative image-wrapper group z-[1] overflow-hidden"
                            >

                                    <div
                                    class="relative rounded-2xl w-full overflow-hidden"
                                >
                                    <figure
                                        class="overflow-hidden rounded-2xl pt-[78%] w-full h-full"
                                    >
                                    <template x-if="booking.image">
                                        <img
                                            loading="lazy"
                                            :src="booking.image"
                                            class="rounded-2xl top-0 left-0 absolute align-top h-full  block w-full"
                                            alt="Default Image"
                                            width="2524"
                                            height="1685"
                                        />
                                    </template>
                                        <template x-if="!booking.image">
                                            <div

                                                class="rounded-2xl top-0 left-0 absolute align-top h-full  block w-full bg-[rgba(var(--primary-color-100),0.2)] image-fallback aspect-video   ">
                                            </div>

                                        </template>
                                    </figure>
                                </div>


                            </div>
                        </div>

                        <div
                            class="tablet-md:max-w-[651px] w-full flex-1 max-md:border-r-0 tablet-md:border-r border-[rgb(var(--base-color-20))] tablet-md:max-xl:pr-6 tablet-md:max-xl:mr-6 xl:pr-11 xl:mr-11 "
                        >
                            <h3 class="text-tc_2xl tour-title leading-9">
                                <a
                                    :href="booking.tripUrl"
                                    aria-label="link"
                                    class="hover:text-[rgb(var(--primary-color-100))]"
                                    x-text="booking.trip.name"
                                >
                                </a>
                            </h3>

                            <div class="space-y-2 mt-4 tablet-md:max-w-[388px]">
                                <div
                                    class="flex tablet-md:gap-8 max-tablet-md:justify-between tablet-md:items-baseline dest-list text-tc_sm"
                                >
                                    <span class="text-[rgb(var(--base-color-70))] leading-6 tablet-md:max-xl:flex-[0_0_119px] xl:flex-[0_0_200px]">{{ $translations["Departure"] }}:</span>

                                    <span class="font-semibold text-[rgb(var(--base-color-100))] leading-6" x-text="booking.departure_date"></span>
                                </div>
                                <div
                                    class="flex tablet-md:gap-8 max-tablet-md:justify-between tablet-md:items-baseline dest-list text-tc_sm"
                                >
                                    <span class="text-[rgb(var(--base-color-70))] leading-6 tablet-md:max-xl:flex-[0_0_119px] xl:flex-[0_0_200px]">
                                        {{ $translations["Booking Status"] }}:
                                    </span>

                                    <span class="font-semibold leading-6"
                                          :class="{'text-alert-yellow': booking.status === 'Partial Paid', 'text-success': booking.status === 'Completed', 'text-alert-red': !['Partial Paid', 'Completed'].includes(booking.status)}"
                                          x-text="getTranslatedStatus(booking.status)">
                                        Deposit Paid
                                    </span>
                                </div>
                                <div
                                    class="flex tablet-md:gap-8 max-tablet-md:justify-between tablet-md:items-baseline dest-list"
                                >
                                    <span class="text-[rgb(var(--base-color-70))] leading-6 tablet-md:max-xl:flex-[0_0_119px] xl:flex-[0_0_200px] text-tc_sm">
                                        {{ $translations["Total"] }}:
                                    </span>

                                    <span
                                        class="font-bold text-[rgb(var(--base-color-100))] leading-6"
                                        x-text="booking.total"
                                    >
                                    </span>
                                </div>
                                <div
                                    class="flex tablet-md:gap-8 max-tablet-md:justify-between tablet-md:items-baseline dest-list text-tc_sm"
                                >
                                    <span class="text-[rgb(var(--base-color-70))] leading-6 tablet-md:max-xl:flex-[0_0_119px] xl:flex-[0_0_200px]">{{ $translations["Deposit"] }}:</span>

                                    <span
                                        class="font-semibold text-[rgb(var(--base-color-100))] leading-6"
                                        x-text="'-'+booking.deposit"
                                    >
                                        - $1,500
                                    </span>
                                </div>
                                <template x-if="booking.due_amount > 0">
                                    <div
                                        class="flex tablet-md:gap-8 max-tablet-md:justify-between tablet-md:items-baseline dest-list text-tc_sm"
                                    >
                                        <span class="text-[rgb(var(--base-color-70))] leading-6 tablet-md:max-xl:flex-[0_0_119px] xl:flex-[0_0_200px]">{{ $translations["Amount Due"] }}:</span>

                                        <span
                                            class="font-semibold text-[rgb(var(--base-color-100))] leading-6"
                                            x-text="booking.due"
                                        >
                                        $1,700
                                    </span>
                                    </div>
                                </template>
                            </div>
                        </div>
                        <div class="tablet-md:max-xl:max-w-[210px] xl:max-w-[270px]  w-full tablet-md:self-center">
                            <x-button
                                :outline="true"
                                class="w-full px-4 block py-2.5 tour-btn text-center"
                                x-on:click="singleBooking = true; selectedBooking = booking"
                            >
                                {{ $translations["View Details"] }}
                            </x-button>
                        </div>
                    </div>
                </div>
                <template x-if="booking.due_amount > 0">

                <div
                    class="text-alert-yellow mt-6 bg-alert-yellow/5 text-tc_sm flex py-4 w-full px-6 gap-3 border border-alert-yellow rounded-lg"
                >
                    <span class="">
                        <svg
                            width="24"
                            height="24"
                            viewBox="0 0 24 24"
                            fill="none"
                            xmlns="http://www.w3.org/2000/svg"
                        >
                            <g clip-path="url(#clip0_7867_1123)">
                                <path
                                    d="M13.299 3.14795L21.933 18.1019C22.0646 18.33 22.134 18.5886 22.134 18.8519C22.134 19.1152 22.0646 19.3739 21.933 19.6019C21.8014 19.83 21.612 20.0193 21.384 20.151C21.156 20.2826 20.8973 20.3519 20.634 20.3519H3.36599C3.10269 20.3519 2.84403 20.2826 2.616 20.151C2.38798 20.0193 2.19863 19.83 2.06698 19.6019C1.93533 19.3739 1.86603 19.1152 1.86603 18.8519C1.86603 18.5886 1.93534 18.33 2.06699 18.1019L10.701 3.14795C11.278 2.14795 12.721 2.14795 13.299 3.14795ZM12 14.9999C11.7348 14.9999 11.4804 15.1053 11.2929 15.2928C11.1053 15.4804 11 15.7347 11 15.9999C11 16.2652 11.1053 16.5195 11.2929 16.7071C11.4804 16.8946 11.7348 16.9999 12 16.9999C12.2652 16.9999 12.5196 16.8946 12.7071 16.7071C12.8946 16.5195 13 16.2652 13 15.9999C13 15.7347 12.8946 15.4804 12.7071 15.2928C12.5196 15.1053 12.2652 14.9999 12 14.9999ZM12 7.99995C11.7551 7.99998 11.5187 8.08991 11.3356 8.25266C11.1526 8.41542 11.0356 8.6397 11.007 8.88295L11 8.99995V12.9999C11.0003 13.2548 11.0979 13.5 11.2728 13.6853C11.4478 13.8707 11.6869 13.9822 11.9414 13.9971C12.1958 14.0121 12.4464 13.9293 12.6418 13.7657C12.8373 13.6021 12.9629 13.37 12.993 13.1169L13 12.9999V8.99995C13 8.73473 12.8946 8.48038 12.7071 8.29284C12.5196 8.10531 12.2652 7.99995 12 7.99995Z"
                                    fill="#F79009"
                                />
                            </g>
                            <defs>
                                <clipPath id="clip0_7867_1123">
                                    <rect width="24" height="24" fill="white" />
                                </clipPath>
                            </defs>
                        </svg>
                    </span>
                        <span class="text-[rgb(var(--base-color-100))] leading-6">
                        {{ $translations["Due"] }}
                        <strong class="font-semibold" x-text="booking.due"></strong>
                        {{ $translations["needs to be paid by"] }}
                        <strong class="font-semibold" x-text="booking.departure_date">15th December, 2024</strong>.
                            <a href="#checkout" x-on:click="singleBooking = true; selectedBooking = booking" class="text-alert-yellow underline underline-offset-4 transition-all duration-300 ease-in-out hover:underline-offset-[6px] font-semibold">{{ $translations["Pay now"] }}</a>
                    </span>
                </div>
                </template>
            </div>
            <div x-show="index !== 9" class="border-dashed border-b border-[rgb(var(--base-color-30))] my-6"></div>
            {{-- remove above one and add this  @if(!$loop->last)
            <div class="border-dashed border-b border-[rgb(var(--base-color-30))] my-6"></div>
        @endif --}}

        </div>

    </template>
</div>
<script>
    function initActiveBooking() {
        return {
            bookings: @json($bookings),
        };
    }
</script>
