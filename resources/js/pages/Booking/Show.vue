<script setup lang="ts">
import Header from "@/components/Header.vue";
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import ArrowLeftSvg from "@/svgs/ArrowLeftSvg.vue";
import axios, { AxiosError, AxiosResponse } from "axios";
import { ref, onMounted } from "vue";
import { useRoute, useRouter } from "vue-router";
import { createToaster } from "@/toast";
import { getBookingBySlug } from "@/services/booking";
import VueDatePicker from "@vuepic/vue-datepicker";
import "@vuepic/vue-datepicker/dist/main.css";
import Input from "@/components/Input.vue";
import UserSvg from "@/svgs/UserSvg.vue";
import AddSvg from "@/svgs/AddSvg.vue";

const location = useRoute();
const router = useRouter();
const toast = createToaster();

interface Booking {
    trip: {
        name: string;
        duration: string;
    };
    date: {
        start: string;
        end: string;
    };
    travelers?: {
        leader?: {
            name: string;
            email: string;
            phone: string;
            nationality: string;
            updated: string;
        };
        total: number;
    };
    payment?: {
        id: number | string;
        status: string;
        vendor: string;
        total: number;
        paid: number;
        due_amount: number;
        updated: string;
    };
}

const booking = ref<Booking>({
    trip: {
        name: "",
        duration: "",
    },
    date: {
        start: "",
        end: "",
    },
    travelers: {
        leader: {
            name: "",
            email: "",
            phone: "",
            nationality: "",
            updated: "",
        },
        total: 0,
    },
    payment: {
        id: "",
        status: "",
        vendor: "",
        total: 0,
        paid: 0,
        due_amount: 0,
        updated: "",
    },
});

async function fetchBooking(): void {
    try {
        const response = await getBookingBySlug(location.params.slug);
        booking.value = response.data.data;
    } catch (error) {
        toast.error(error.response.data.message);
    }
}

onMounted(fetchBooking);

function goBack(): void {
    router.go(-1);
}
</script>

<template>
    <Layout>
        <Header />
        <main>
            <AsideMenu />
            <section class="pl-[298px]">
                <div class="max-w-[1200px] p-8 bg-white ml-auto 2xl:mx-auto">
                    <h2 class="text-3xl">
                        <!-- <button
                            class="group hover:text-primary-100"
                            @click="goBack"
                        >
                            <span
                                class="inline-block text-base-50 group-hover:text-primary-100 mr-2"
                                ><ArrowLeftSvg
                            /></span>
                            Booking #{{ location.params.slug }}
                        </button> -->
                        #{{ location.params.slug }} - Ava Sullivan
                    </h2>
                    <!-- <div class="border-t border-base-30 mt-4"></div>
                    <div class="flex flex-col lg:flex-row">
                        <div
                            class="space-y-6 lg:border-r border-base-20 py-4 lg:py-8 lg:pr-8 flex-1"
                        >
                            <h3>Trip Details:</h3>
                            <div class="flex gap-4">
                                <label class="text-base-70 basis-[128px]" for=""
                                    >Name:</label
                                >
                                <strong class="font-semibold flex-1">{{
                                    booking.trip.name
                                }}</strong>
                            </div>
                            <div class="flex gap-4">
                                <label class="text-base-70 basis-[128px]" for=""
                                    >Duration:</label
                                >
                                <strong class="font-semibold flex-1">{{
                                    booking.trip.duration
                                }}</strong>
                            </div>
                            <div class="flex gap-4">
                                <label class="text-base-70 basis-[128px]" for=""
                                    >Starts on:</label
                                >
                                <strong class="font-semibold flex-1">{{
                                    booking.date.start
                                }}</strong>
                            </div>
                            <div class="flex gap-4">
                                <label class="text-base-70 basis-[128px]" for=""
                                    >Ends on:</label
                                >
                                <strong class="font-semibold flex-1">{{
                                    booking.date.end
                                }}</strong>
                            </div>
                            <div class="flex gap-4" v-if="booking.travelers">
                                <label class="text-base-70 basis-[128px]" for=""
                                    >No. of Travellers:</label
                                >
                                <strong class="font-semibold flex-1">{{
                                    booking.travelers.total
                                }}</strong>
                            </div>
                        </div>
                        <div
                            class="space-y-6 lg:border-r border-base-20 shrink py-4 lg:py-8 lg:px-8 basis-[337px]"
                        >
                            <h3>Payment Details:</h3>
                            <div class="flex gap-4" v-if="booking?.payment">
                                <label class="text-base-70 basis-[128px]" for=""
                                    >Payment ID:</label
                                >
                                <strong
                                    class="font-semibold text-primary-100 flex-1"
                                    >{{ booking?.payment.id }}</strong
                                >
                            </div>
                            <div class="flex gap-4">
                                <label class="text-base-70 basis-[128px]" for=""
                                    >Status:</label
                                >
                                <strong class="font-semibold flex-1">{{
                                    booking?.payment?.status
                                }}</strong>
                            </div>
                            <div class="flex gap-4">
                                <label class="text-base-70 basis-[128px]" for=""
                                    >Gateway:</label
                                >
                                <strong class="font-semibold flex-1">{{
                                    booking.payment.vendor
                                }}</strong>
                            </div>
                            <div class="flex gap-4">
                                <label class="text-base-70 basis-[128px]" for=""
                                    >Total Cost:</label
                                >
                                <strong class="font-semibold flex-1"
                                    >US${{ booking.payment.total }}</strong
                                >
                            </div>
                            <div class="flex gap-4">
                                <label class="text-base-70 basis-[128px]" for=""
                                    >Paid:</label
                                >
                                <strong class="font-semibold flex-1"
                                    >US${{ booking.payment.paid }}</strong
                                >
                            </div>
                            <div class="flex gap-4">
                                <label class="text-base-70 basis-[128px]" for=""
                                    >Due Amount:</label
                                >
                                <strong class="font-semibold flex-1"
                                    >US${{ booking.payment.due_amount }}</strong
                                >
                            </div>
                            <div class="flex gap-4">
                                <label class="text-base-70 basis-[128px]" for=""
                                    >Last Updated:</label
                                >
                                <strong class="font-semibold flex-1">{{
                                    booking.payment.updated
                                }}</strong>
                            </div>
                        </div>
                        <div class="space-y-6 py-4 lg:py-8 lg:pl-8 flex-1">
                            <h3>Billing Details:</h3>
                            <div
                                class="flex gap-4"
                                v-if="booking.travelers.leader"
                            >
                                <label class="text-base-70 basis-[128px]" for=""
                                    >Full Name:</label
                                >
                                <strong class="font-semibold flex-1">{{
                                    booking.travelers.leader.name
                                }}</strong>
                            </div>
                            <div
                                class="flex gap-4"
                                v-if="booking.travelers.leader"
                            >
                                <label class="text-base-70 basis-[128px]" for=""
                                    >Email:</label
                                >
                                <strong class="font-semibold flex-1">{{
                                    booking.travelers.leader.email
                                }}</strong>
                            </div>
                            <div
                                class="flex gap-4"
                                v-if="booking.travelers.leader"
                            >
                                <label class="text-base-70 basis-[128px]" for=""
                                    >Phone:</label
                                >
                                <strong class="font-semibold flex-1">{{
                                    booking.travelers.leader.phone
                                }}</strong>
                            </div>
                            <div class="flex gap-4">
                                <label class="text-base-70 basis-[128px]" for=""
                                    >Nationality:</label
                                >
                                <strong class="font-semibold flex-1">{{
                                    booking.travelers.leader.nationality
                                }}</strong>
                            </div>
                            <div class="flex gap-4">
                                <label class="text-base-70 basis-[128px]" for=""
                                    >Last Updated:</label
                                >
                                <strong class="font-semibold flex-1">{{
                                    booking.travelers.leader.updated
                                }}</strong>
                            </div>
                        </div>
                    </div> -->
                    <div class="border-t border-base-30 mb-8 mt-6"></div>
                    <h3 class="text-xl  mb-6">Everest Base Camp Trek - 8 Days</h3>
                    <form action="  ">
                        <div class="grid gap-4 grid-cols-3">
                            <div class="">
                                <label
                                    for="name"
                                    class="text-base-90 text-sm font-medium"
                                    >Booked Date</label
                                >
                                <vue-date-picker
                                    placeholder="select booking dates"
                                    :enable-time-picker="false"
                                    class="w-full mt-1.5"
                                    format="yyyy-MM-dd"
                                />
                            </div>

                            <div class="">
                                <label
                                    for="name"
                                    class="text-base-90 text-sm font-medium"
                                    >Start Date</label
                                >
                                <vue-date-picker
                                    placeholder="select start dates"
                                    :enable-time-picker="false"
                                    class="w-full mt-1.5"
                                    format="yyyy-MM-dd"
                                />
                            </div>

                            <div class="">
                                <label
                                    for="name"
                                    class="text-base-90 text-sm font-medium"
                                    >End Date</label
                                >
                                <vue-date-picker
                                    placeholder="select end dates"
                                    :enable-time-picker="false"
                                    class="w-full mt-1.5"
                                    format="yyyy-MM-dd"
                                />
                            </div>
                            <div class="">
                                <label
                                    for="name"
                                    class="text-base-90 text-sm font-medium"
                                    >End Date</label
                                >
                                <div class="relative mt-1.5">
                                    <Input
                                        type="number"
                                        class="pl-10"
                                        placeholder="No. of Travellers"
                                    />
                                    <span
                                        class="text-base-30 absolute left-3.5 top-3"
                                        ><UserSvg
                                    /></span>
                                </div>
                            </div>
                        </div>
                    </form>
                    <!-- Traveller(s) Details -->

                    <div class="mt-12">
                        <h3 class="text-xl">Traveller(s) Details</h3>
                        <div class="border-b border-base-30 mt-4 mb-6"></div>
                        <div class="space-y-6">
                            <div class="">
                                <label class="font-semibold"
                                    >Full Name
                                    <span class="text-alert-red">*</span></label
                                >
                                <div class="flex gap-4 items-center mt-3">
                                    <select
                                        class="max-w-[120px] sass-ui text-sm border h-14 border-base-30 pl-4 py-2 pr-8 w-full rounded-lg"
                                    >
                                        <option value="">Title</option>
                                        <option>Mr.</option>
                                        <option>Mrs.</option>
                                        <option>Ms.</option>
                                    </select>
                                    <Input
                                        placeholder="First Name"
                                        type="text"
                                        class="min-h-[56px]"
                                    />
                                </div>
                            </div>
                            <div
                                class="flex gap-4 md:gap-6 flex-col md:flex-row "
                            >
                                <div class="space-y-3 flex-1">
                                    <label class="font-semibold"
                                        >Email Address
                                        <span class="text-alert-red">*</span></label
                                    >
                                    <Input
                                        placeholder="Email Address"
                                        type="email"
                                        class="min-h-[56px]"
                                    />
                                </div>
                                <div class="space-y-3 flex-1">
                                    <label class="font-semibold"
                                        >Phone Number
                                        <span class="text-alert-red">*</span></label
                                    >
                                    <Input
                                        placeholder="Email Address"
                                        type="email"
                                        class="min-h-[56px]"
                                    />
                                </div>
                            </div>
                            <div class="flex gap-6 flex-col md:flex-row">
                                <div class="space-y-3 flex-1">
                                    <label class="font-semibold"
                                        >Date of Birth
                                        <span class="text-alert-red">*</span></label
                                    >
                                    <div class="flex gap-4 items-center mt-3">
                                        <Input
                                            placeholder="DD"
                                            type="number"
                                            class="min-h-[56px]"
                                        />
                                        <Input
                                            placeholder="MM"
                                            type="number"
                                            class="min-h-[56px]"
                                        />
                                        <Input
                                            placeholder="YYYY"
                                            type="number"
                                            class="min-h-[56px]"
                                        />
                                    </div>
                                </div>
    
                                <div class="space-y-3 flex-1">
                                    <label class="font-semibold"
                                        >Nationality
                                        <span class="text-alert-red">*</span></label
                                    >
    
                                    <select
                                        class="sass-ui  border h-14 border-[rgb(var(--base-color-30))] pl-4 py-2 pr-8 w-full rounded-xl"
                                        form="checkout-form"
                                    >
                                        <option value="">Select Nationality</option>
    
                                        <option>Nepal</option>
                                    </select>
                                </div>
                            </div>
                            <div class="">
                                <button class="inline-flex items-center  gap-1 border-b border-primary-100 text-sm font-normal text-primary-100 hover:text-primary-100/90 hover:pb-0.5 ">
                                    <span class="">
                                        <AddSvg />
                                    </span>
                                    Add New Traveller
                                </button>
                            </div>

                        </div>

                    </div>
                    <!-- Add-ons Details -->
                    <div class="mt-12">
                        <h3 class="text-xl">Add-ons Details</h3>

                        <div
                                class="mt-8 border border-base-20 rounded-lg small-v-scroll overflow-x-auto overflow-y-hidden"
                            >
                                <table class="w-full rounded-lg">
                                    <thead class="w-full">
                                        <tr
                                            class="rounded-t-2xl bg-base-10 border-b border-base-20"
                                        >
                                            
                                           
                                            <th
                                                class="px-6 py-3 text-base-70 font-medium text-xs text-center"
                                            >
                                            S.N
                                            </th>
                                            <th
                                                class="px-6 py-3 text-base-70 font-medium text-xs text-left"
                                            >
                                            Add-on
                                            </th>
                                            <th
                                                class="px-6 py-3 text-base-70 font-medium text-sm w-[130px]"
                                            >
                                            Cost
                                            </th>

                                        
                                          
                                           
                                        </tr>
                                    </thead>
                                    <tbody class="w-full">
                                        <template v-for="booking in 3">
                                            <tr
                                                class="rounded-2xl border-b border-light last:border-b-0"
                                            >
                                                <td
                                                    class="px-6 py-4 font-medium whitespace-nowrap text-sm text-base-90 w-[72px]"
                                                >
                                                01.
                                                </td>

                                                <td
                                                    class="px-6 py-4 text-sm min-w-[200px] text-base-100"
                                                >
                                                Airport Pickup
                                                </td>
                                               
                                                <td
                                                    class="px-6 py-4 text-sm text-center text-base-70 "
                                                >
                                                $12.00
                                                </td>
                                           
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>
                            
                            </div>
                    </div>
                    <!-- Payment Details -->

                    <div class="mt-12">
                        <h3 class="text-xl">Payment Details</h3>
                        <div class="border-b border-base-30 mt-4 mb-6"></div>
                        <div class="">
                           
                            <div
                                class="flex gap-4 md:gap-6 flex-col md:flex-row "
                            >
                                <div class="space-y-1.5 flex-1">
                                    <label class="font-semibold"
                                        >Payment Gateway
                                       </label
                                    >
                                    <Input
                                        placeholder="Stripe"
                                        type="text"
                                        class="min-h-[56px]"
                                    />
                                </div>
                                <div class="space-y-1.5 flex-1">
                                    <label class="font-semibold"
                                        >Total Amount
                                       </label
                                    >
                                    <Input
                                        placeholder="$6000"
                                        type="number"
                                        class="min-h-[56px]"
                                    />
                                </div>
                            </div>
                            <div class="space-y-4 mt-12">
                                    <label class="font-semibold text-xl"
                                        >Notes
                                       </label
                                    >
                                    <textarea  v-autoResize rows="2"
                              class="mt-1.5 w-full border border-base-30 min-h-[180px] text-sm rounded-lg shadow-1 py-2.5 px-4"
                              placeholder="Enter your bio here..."></textarea>
                                </div>

                        </div>

                        
                    </div>
                </div>
            </section>
        </main>
    </Layout>
</template>
