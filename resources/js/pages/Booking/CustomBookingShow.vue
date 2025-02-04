<script setup lang="ts">
import Header from "@/components/Header.vue";
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import { AxiosError, AxiosResponse } from "axios";
import { computed, onMounted, ref, watch } from "vue";
import { useRoute, useRouter } from "vue-router";
import { createToaster } from "@/toast";
import {
    getBookingBySlug,
    updateCustomBookingDetails,
} from "@/services/custom-booking";
import VueDatePicker from "@vuepic/vue-datepicker";
import "@vuepic/vue-datepicker/dist/main.css";
import Input from "@/components/Input.vue";
import UserSvg from "@/svgs/UserSvg.vue";
import Button from "@/components/Button.vue";
import Api from "@/services/Api.ts";
import VSelect from "vue-select";
import "vue-select/dist/vue-select.css";
import ValidationError from "@/components/ValidationError.vue";
import SpinnerSvg1 from "@/svgs/SpinnerSvg1.vue";
import ArrowLeftSvg from "@/svgs/ArrowLeftSvg.vue";
import PreviewSvg from "@/svgs/PreviewSvg.vue";
import { useAuthStore } from "@/store/useAuthStore.ts";
import { useSeoStore } from "@/store/seo.store.ts";
import AlertBox from "@/components/AlertBox.vue";
import { CustomBooking } from "@/services/custom-booking/types";

const authStore = useAuthStore();
const seoStore = useSeoStore();
const nationalities = ref([]);
const location = useRoute();
const router = useRouter();
const toast = createToaster();
const honorifics = ref([{ title: "Mr." }, { title: "Mrs." }, { title: "Ms." }]);
const editable = ref(false);

const booking = ref<CustomBooking>({
    source: {
        booking_code: "",
        booking_id: "",
        title: "",
        isCompleted: false,
        start_at: "",
        end_at: "",
        duration: null,
        max_travelers: "",
        payment_type: "",
        price: null,
        description: "",
        lead_traveler: {
            honorific: "",
            first_name: "",
            last_name: "",
            phone_number: "",
            email: "",
            notes: "",
            dob: {
                day: "",
                month: "",
                year: "",
            },
            nationality: "",
        },
        trip: {
            duration_type: "",
            duration_value_day: null,
            hours: "",
            minutes: "",
            name: "",
            slug: "",
            type: "",
        },
        general_traveler: [],
    },
    payment: {
        amount: null,
        booked_at: "",
        currency: "",
        status: "",
        payment_gateway: {
            id: null,
            name: "",
        },
    },
    type: "",
});
const bookedDate = computed(() => {
    return booking.value.payment?.booked_at.split(" ")[0];
});

const loading = ref(false);
async function fetchBooking() {
    try {
        const response = await getBookingBySlug(location.params.code);
        booking.value = response.data.data.data;
        nationalities.value = response.data.data.nationalities;
    } catch (error) {
        toast.error(error.response);
    }
}
onMounted(() => {
    fetchBooking();
});

function goBack(): void {
    router.go(-1);
}

const formattedDescription = computed(() => {
    const description = booking.value.source.description;
    if (description?.blocks?.length) {
        return description.blocks.map((block) => block.data.text).join("\n");
    }
    return "";
});

const updateBooking = async () => {
    let code = "";
    if (booking.value.type == "custom-booking") {
        code = booking.value.source.booking_code;
    } else if (booking.value.type == "invoice") {
        code = booking.value.source.invoice_code;
    }

    const response = await updateCustomBookingDetails(code, booking.value);
    if (response.status === 200) {
        toast.success(response.data.message);
        editable.value = false;
    }
};

const time24to12 = (time24) => {
    // Convert to a Date object
    let timeParts = time24.split(":");
    let date = new Date();
    date.setHours(timeParts[0], timeParts[1], timeParts[2]);

    // Format to 12-hour format with AM/PM
    let hours = date.getHours();
    let minutes = date.getMinutes();
    let ampm = hours >= 12 ? "PM" : "AM";

    hours = hours % 12 || 12; // Convert to 12-hour format
    hours = hours.toString().padStart(2, "0"); // Add leading zero if needed
    minutes = minutes.toString().padStart(2, "0");

    return `${hours}:${minutes} ${ampm}`;
};
</script>

<template>
    <Layout>
        <Header />
        <main>
            <AsideMenu />
            <section class="pl-[282px] overflow-x-hidden">
                <div class="max-w-[1139px] py-6 px-8 bg-white mx-auto">
                    <div class="flex items-center justify-between gap-4">
                        <div class="flex items-center">
                            <router-link
                                :to="{ name: 'custom-booking' }"
                                class="hover:text-primary-100 border-r border-base-30 mr-4 pr-4"
                            >
                                <ArrowLeftSvg />
                            </router-link>
                            <h2 class="text-3xl">
                                #{{
                                    booking.type == "custom-booking"
                                        ? booking.source?.booking_id
                                        : booking.source?.invoice_code
                                }}
                                -
                                {{ booking.source?.lead_traveler?.honorific }}
                                {{ booking.source?.lead_traveler?.first_name }}
                                {{ booking.source?.lead_traveler?.last_name }}
                            </h2>
                            <span
                                v-if="booking.payment?.status == 'Pending'"
                                class="inline-block text-sm font-medium ml-4 px-3 py-0.5 rounded-2xl capitalize text-[#F79009] bg-[#FFF6EB]"
                            >
                                {{ booking.payment?.status }}
                            </span>
                        </div>
                        <div class="inline-flex gap-4">
                            <Button
                                :outline="true"
                                @click="editable = !editable"
                                >{{ editable ? "Cancel" : "Edit" }}
                            </Button>
                            <Button
                                @click="updateBooking"
                                v-show="editable"
                                class="inline-flex"
                            >
                                <spinner-svg1
                                    v-if="loading"
                                    class="mr-1 mt-0.5"
                                />
                                Save
                            </Button>
                        </div>
                    </div>

                    <div
                        class="border-t border-base-30 mb-8 mt-6 mx-[calc(50%_-_50vw)] w-screen"
                    ></div>

                    <div class="flex flex-wrap gap-8">
                        <div class="flex-1">
                            <h3
                                class="text-xl mb-6"
                                v-if="booking?.source?.trip?.name"
                            >
                                {{ booking?.source?.trip?.name }}
                                <!-- <a
                                    :href="`${authStore.user.agency_domain}/${seoStore.seoData.trip}/${booking.source?.trip?.slug}/`"
                                    target="_blank"
                                    class="inline-block relative group text-base-50 hover:text-primary-100 cursor-pointer"
                                >
                                    <PreviewSvg />
                                    <span
                                        class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-[14px] font-normal top-[calc(100%_+_20px)] rounded-lg block custom-transition"
                                    >
                                        <span
                                            class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"
                                        ></span>
                                        Preview
                                    </span>
                                </a> -->
                            </h3>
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
                                            :readonly="!editable"
                                            v-model="bookedDate"
                                        />
                                        <!-- <ValidationError
                                            :errors="
                                                validationErrors[
                                                    'booking.date.booked'
                                                ]
                                            "
                                        /> -->
                                    </div>
                                    <div
                                        v-if="booking.type == 'custom-booking'"
                                    >
                                        <label
                                            for="name"
                                            class="text-base-90 text-sm font-medium"
                                            >Start Date</label
                                        >

                                        <vue-date-picker
                                            placeholder="select start dates"
                                            :enable-time-picker="false"
                                            class="w-full mt-1.5"
                                            v-model="booking.source.start_at"
                                            format="yyyy-MM-dd"
                                            :readonly="!editable"
                                        />
                                        <!-- <ValidationError
                                            :errors="
                                                validationErrors[
                                                    'booking.date.start'
                                                ]
                                            "
                                        /> -->
                                    </div>

                                    <div
                                        v-if="booking.type == 'custom-booking'"
                                    >
                                        <label
                                            for="name"
                                            class="text-base-90 text-sm font-medium"
                                            >End Date</label
                                        >

                                        <vue-date-picker
                                            placeholder="select end dates"
                                            :enable-time-picker="false"
                                            class="w-full mt-1.5"
                                            v-model="booking.source.end_at"
                                            format="yyyy-MM-dd"
                                            :readonly="!editable"
                                        />
                                        <!-- <ValidationError
                                            :errors="
                                                validationErrors[
                                                    'booking.date.end'
                                                ]
                                            "
                                        /> -->
                                    </div>
                                    <div
                                        class=""
                                        v-if="booking.type == 'custom-booking'"
                                    >
                                        <label
                                            for="name"
                                            class="text-base-90 text-sm font-medium"
                                            >No. of Travellers</label
                                        >
                                        <!-- 
                                                -->
                                        <div class="relative mt-1.5">
                                            <Input
                                                type="number"
                                                class="pl-10"
                                                v-model="
                                                    booking.source.max_travelers
                                                "
                                                placeholder="No. of Travellers"
                                                readonly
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
                                <div
                                    class="border-b border-base-30 mt-4 mb-6"
                                ></div>
                                <div class="space-y-6">
                                    <h4 class="mt-6 text-lg">Traveller 1 (Lead Traveller)</h4>
                                    <div class="">
                                        <label class="font-semibold">
                                            Full Name
                                            <span class="text-alert-red"
                                                >*</span
                                            >
                                        </label>
                                        <div
                                            class="flex gap-4 items-center mt-3"
                                        >
                                            <div>
                                                <v-select
                                                    v-model="
                                                        booking.source.lead_traveler.honorific
                                                    "
                                                    :options="honorifics"
                                                    class="min-w-[147px] nationality"
                                                    label="title"
                                                    :reduce="
                                                        (honorific) =>
                                                            honorific.title
                                                    "
                                                    :disabled="!editable"
                                                >
                                                    <template #no-options>
                                                        <span>
                                                            Select Title
                                                        </span>
                                                    </template>
                                                </v-select>
                                            </div>

                                            <div class="flex-1">
                                                <Input
                                                    placeholder="First Name"
                                                    type="text"
                                                    class="min-h-[56px]"
                                                    v-model="
                                                        booking.source.lead_traveler.first_name
                                                    "
                                                    :readonly="!editable"
                                                />
                                            </div>
                                            <div class="flex-1">
                                                <Input
                                                    placeholder="Last Name"
                                                    type="text"
                                                    class="min-h-[56px]"
                                                    v-model="
                                                        booking.source.lead_traveler.last_name
                                                    "
                                                    :readonly="!editable"
                                                />
                                            </div>
                                        </div>
                                    </div>
                                    <div
                                        class="flex gap-4 md:gap-6 flex-col md:flex-row"
                                    >
                                        <div class="space-y-3 flex-1">
                                            <label class="font-semibold">
                                                Email Address
                                                <span class="text-alert-red"
                                                    >*</span
                                                >
                                            </label>
                                            <Input
                                                placeholder="Email Address"
                                                type="email"
                                                class="min-h-[56px]"
                                                v-model="booking.source.lead_traveler.email"
                                                :readonly="!editable"
                                            />
                                        </div>
                                        <div class="space-y-3 flex-1">
                                            <label class="font-semibold">
                                                Phone Number
                                            </label>
                                            <Input
                                                placeholder="Phone Number"
                                                type="email"
                                                class="min-h-[56px]"
                                                v-model="
                                                    booking.source.lead_traveler.phone_number
                                                "
                                                :readonly="!editable"
                                            />
                                        </div>
                                    </div>
                                    <div
                                        class="flex gap-6 flex-col md:flex-row"
                                    >
                                        <div class="space-y-3 flex-1">
                                            <label class="font-semibold">
                                                Date of Birth
                                            </label>
                                            <div
                                                class="flex gap-4 items-center mt-3"
                                            >
                                                <Input
                                                    placeholder="DD"
                                                    type="number"
                                                    class="min-h-[56px]"
                                                    v-model="
                                                        booking.source.lead_traveler.dob.day
                                                    "
                                                    :readonly="!editable"
                                                />

                                                <Input
                                                    placeholder="MM"
                                                    type="number"
                                                    class="min-h-[56px]"
                                                    v-model="
                                                        booking.source.lead_traveler.dob.month
                                                    "
                                                    :readonly="!editable"
                                                />

                                                <Input
                                                    placeholder="YYYY"
                                                    type="number"
                                                    class="min-h-[56px]"
                                                    v-model="
                                                        booking.source.lead_traveler.dob.year
                                                    "
                                                    :readonly="!editable"
                                                />
                                            </div>
                                        </div>

                                        <div class="space-y-3 flex-1">
                                            <label class="font-semibold">
                                                Nationality
                                            </label>

                                            <v-select
                                                v-model="
                                                    booking.source.lead_traveler.nationality
                                                "
                                                :options="nationalities"
                                                class="w-full nationality"
                                                label="Select Filter"
                                                :disabled="!editable"
                                            >
                                                <template #no-options>
                                                    <span
                                                        >Select
                                                        Nationality</span
                                                    >
                                                </template>
                                            </v-select>
                                        </div>
                                    </div>
                                    <hr class="border-base-30 my-6" />
                                </div>
                                <div class="space-y-6" v-for="(traveller, index) in booking
                                            .source.general_traveler"
                                        :key="index">
                                    <h4 class="mt-6 text-lg">Traveller {{ index+2 }}</h4>
                                    <div class="">
                                        <label class="font-semibold">
                                            Full Name
                                            <span class="text-alert-red"
                                                >*</span
                                            >
                                        </label>
                                        <div
                                            class="flex gap-4 items-center mt-3"
                                        >
                                            <div>
                                                <v-select
                                                    v-model="
                                                        traveller.honorific
                                                    "
                                                    :options="honorifics"
                                                    class="min-w-[147px] nationality"
                                                    label="title"
                                                    :reduce="
                                                        (honorific) =>
                                                            honorific.title
                                                    "
                                                    :disabled="!editable"
                                                >
                                                    <template #no-options>
                                                        <span>
                                                            Select Title
                                                        </span>
                                                    </template>
                                                </v-select>
                                            </div>

                                            <div class="flex-1">
                                                <Input
                                                    placeholder="First Name"
                                                    type="text"
                                                    class="min-h-[56px]"
                                                    v-model="
                                                        traveller.first_name
                                                    "
                                                    :readonly="!editable"
                                                />
                                            </div>
                                            <div class="flex-1">
                                                <Input
                                                    placeholder="Last Name"
                                                    type="text"
                                                    class="min-h-[56px]"
                                                    v-model="
                                                        traveller.last_name
                                                    "
                                                    :readonly="!editable"
                                                />
                                            </div>
                                        </div>
                                    </div>
                                    <div
                                        class="flex gap-4 md:gap-6 flex-col md:flex-row"
                                    >
                                        <div class="space-y-3 flex-1">
                                            <label class="font-semibold">
                                                Email Address
                                                <span class="text-alert-red"
                                                    >*</span
                                                >
                                            </label>
                                            <Input
                                                placeholder="Email Address"
                                                type="email"
                                                class="min-h-[56px]"
                                                v-model="traveller.email"
                                                :readonly="!editable"
                                            />
                                        </div>
                                        <div class="space-y-3 flex-1">
                                            <label class="font-semibold">
                                                Phone Number
                                            </label>
                                            <Input
                                                placeholder="Phone Number"
                                                type="email"
                                                class="min-h-[56px]"
                                                v-model="
                                                    traveller.phone_number
                                                "
                                                :readonly="!editable"
                                            />
                                        </div>
                                    </div>
                                    <div
                                        class="flex gap-6 flex-col md:flex-row"
                                    >
                                        <div class="space-y-3 flex-1">
                                            <label class="font-semibold">
                                                Date of Birth
                                            </label>
                                            <div
                                                class="flex gap-4 items-center mt-3"
                                            >
                                                <Input
                                                    placeholder="DD"
                                                    type="number"
                                                    class="min-h-[56px]"
                                                    v-model="
                                                        traveller.dob.day
                                                    "
                                                    :readonly="!editable"
                                                />

                                                <Input
                                                    placeholder="MM"
                                                    type="number"
                                                    class="min-h-[56px]"
                                                    v-model="
                                                        traveller.dob.month
                                                    "
                                                    :readonly="!editable"
                                                />

                                                <Input
                                                    placeholder="YYYY"
                                                    type="number"
                                                    class="min-h-[56px]"
                                                    v-model="
                                                        traveller.dob.year
                                                    "
                                                    :readonly="!editable"
                                                />
                                            </div>
                                        </div>

                                        <div class="space-y-3 flex-1">
                                            <label class="font-semibold">
                                                Nationality
                                            </label>

                                            <v-select
                                                v-model="
                                                    traveller.nationality
                                                "
                                                :options="nationalities"
                                                class="w-full nationality"
                                                label="Select Filter"
                                                :disabled="!editable"
                                            >
                                                <template #no-options>
                                                    <span
                                                        >Select
                                                        Nationality</span
                                                    >
                                                </template>
                                            </v-select>
                                        </div>
                                    </div>
                                    <div class="mt-8 relative">
                                        <label
                                            class="font-semibold text-base-90 absolute top-[14px] left-4"
                                            >Additional Notes:
                                        </label>
                                        <textarea
                                            rows="2"
                                            readonly="true"
                                            class="mt-1.5 w-full border border-base-30 min-h-[126px] text-sm rounded shadow-1 pt-11 py-2.5 px-4"
                                            :value="traveller.notes"
                                        ></textarea>
                                    </div>
                                    <hr class="border-base-30 my-6" />
                                </div>
                            </div>

                            <!-- Payment Details -->
                            <div class="mt-12">
                                <h3 class="text-xl">Payment Details</h3>
                                <div
                                    class="border-b border-base-30 mt-4 mb-6"
                                ></div>
                                <div class="">
                                    <div
                                        class="flex gap-4 md:gap-6 flex-col md:flex-row"
                                    >
                                        <div class="space-y-1.5 flex-1">
                                            <label class="font-semibold"
                                                >Payment Gateway
                                            </label>
                                            <Input
                                                placeholder="Stripe"
                                                type="text"
                                                class="min-h-[56px]"
                                                v-model="
                                                    booking.payment
                                                        .payment_gateway.name
                                                "
                                                readonly
                                            />
                                        </div>
                                        <div class="space-y-1.5 flex-1">
                                            <label class="font-semibold"
                                                >Total Amount
                                            </label>
                                            <div class="flex">
                                                <div
                                                    class="flex items-center gap-1.5  pl-1 rounded border border-base-30"
                                                >
                                                    <span
                                                        class="flex items-center text-base-100 whitespace-nowrap py-[13px] px-3  rounded-sm bg-base-20 text-[13px] font-medium"
                                                        >{{
                                                            booking.payment
                                                                .currency
                                                        }}</span
                                                    >
                                                    <Input
                                                        v-model="
                                                            booking.payment
                                                                .amount
                                                        "
                                                        placeholder="$6000"
                                                        
                                                        class="w-full min-h-[54px] border-transparent"
                                                        type="text"
                                                        readonly
                                                    />
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="space-y-4 mt-8">
                                        <label class="font-semibold text-xl"
                                            >Your Notes
                                        </label>
                                        <textarea
                                            rows="2"
                                            class="mt-1.5 w-full border border-base-30 min-h-[180px] text-sm rounded shadow-1 py-2.5 px-4"
                                            v-model="booking.source.admin_notes"
                                        ></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="max-w-[352px] w-full">
                            <div
                                class="bg-primary-10 sticky top-20 rounded-lg p-6"
                            >
                                <h4 class="text-xl text-base-90">
                                    Booking Summary
                                </h4>
                                <div
                                    class=""
                                    v-if="booking.type == 'custom-booking'"
                                >
                                    <div
                                        class="my-4 border-base-30 border-b"
                                    ></div>
                                    <div class="space-y-1.5">
                                        <div
                                            v-if="
                                                booking.source.trip.type ==
                                                    'single day' &&
                                                (booking.source.trip.hours ||
                                                    booking.source.trip.minutes)
                                            "
                                            class="flex text-sm justify-between gap-3"
                                        >
                                            <label
                                                class="basis-[135px] text-base-70"
                                                >Duration:</label
                                            >
                                            <strong class="flex-1">
                                                {{
                                                    booking.source.trip.hours
                                                        ? `${booking.source.trip.hours} hrs`
                                                        : ""
                                                }}
                                                {{
                                                    booking.source.trip.minutes
                                                        ? `${booking.source.trip.minutes} mins`
                                                        : ""
                                                }}
                                            </strong>
                                        </div>
                                        <div
                                            v-if="booking.source.duration"
                                            class="flex text-sm justify-between gap-3"
                                        >
                                            <label
                                                class="basis-[135px] text-base-70"
                                                >Duration:</label
                                            >
                                            <strong class="flex-1">
                                                {{ booking.source.duration
                                                }}{{
                                                    booking.source.duration > 1
                                                        ? " Days"
                                                        : " Day"
                                                }}
                                            </strong>
                                        </div>
                                        <div
                                            class="flex text-sm justify-between gap-3"
                                            v-if="booking.source.start_at"
                                        >
                                            <label
                                                class="basis-[135px] text-base-70"
                                            >
                                                Starts on:
                                            </label>
                                            <strong class="flex-1">
                                                {{
                                                    new Date(
                                                        booking.source?.start_at,
                                                    ).toLocaleDateString(
                                                        "en-GB",
                                                        {
                                                            day: "2-digit",
                                                            month: "short",
                                                            year: "numeric",
                                                        },
                                                    )
                                                }}
                                            </strong>
                                        </div>
                                        <div
                                            class="flex text-sm justify-between gap-3"
                                            v-if="booking.source.end_at"
                                        >
                                            <label
                                                class="basis-[135px] text-base-70"
                                                >Ends on:</label
                                            >
                                            <strong class="flex-1">
                                                {{
                                                    new Date(
                                                        booking.source.end_at,
                                                    ).toLocaleDateString(
                                                        "en-GB",
                                                        {
                                                            day: "2-digit",
                                                            month: "short",
                                                            year: "numeric",
                                                        },
                                                    )
                                                }}
                                            </strong>
                                        </div>
                                        <div
                                            v-if="booking.source.time"
                                            class="flex text-sm justify-between gap-3"
                                        >
                                            <label
                                                class="basis-[135px] text-base-70"
                                            >
                                                Time:
                                            </label>
                                            <strong class="flex-1">
                                                {{
                                                    time24to12(
                                                        booking.source.time,
                                                    )
                                                }}
                                            </strong>
                                        </div>
                                        <div
                                            class="flex text-sm justify-between gap-3"
                                        >
                                            <label
                                                class="basis-[135px] text-base-70"
                                            >
                                                No. of Travellers:
                                            </label>
                                            <strong class="flex-1">
                                                {{
                                                    booking.source.max_travelers
                                                }}</strong
                                            >
                                        </div>
                                    </div>
                                </div>
                                <div class="my-3 border-base-30 border-b"></div>
                                <h4 class="text-lg text-base-90">
                                    Price Details
                                </h4>

                                <div class="my-3 border-base-30 border-b"></div>
                                <div
                                    class="flex items-center text-base-100 font-semibold justify-between mt-2"
                                >
                                    <p class="">Total:</p>
                                    <p class="text-xl">
                                        {{ booking.payment.currency
                                        }}{{ booking.source.price }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </Layout>
</template>
<style lang="scss">
.nationality.vs--searchable .vs__dropdown-toggle {
    @apply min-h-[56px];
}
</style>
