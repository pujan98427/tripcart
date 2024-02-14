<script setup lang="ts">
import Header from "@/components/Header.vue";
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import ArrowLeftSvg from "@/svgs/ArrowLeftSvg.vue";
import axios, { AxiosError, AxiosResponse } from "axios";
import { ref, onMounted } from "vue";
import { useRoute, useRouter } from "vue-router";
import { createToaster } from "@/toast";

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

function fetchBooking(): void {
    axios
        .get(`/api/v1/bookings/${location.params.slug}`)
        .then((response: AxiosResponse) => {
            booking.value = response.data.data;
        })
        .catch((error: AxiosError) => {
            // @ts-expect-error
            toast.error(error.response.data.message);
        });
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
                        <button
                            class="group hover:text-primary-100"
                            @click="goBack"
                        >
                            <span
                                class="inline-block text-base-50 group-hover:text-primary-100 mr-2"
                                ><ArrowLeftSvg
                            /></span>
                            Booking #{{ location.params.slug }}
                        </button>
                    </h2>
                    <div class="border-t border-base-30 mt-4"></div>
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
                    </div>
                    <div class="border-t border-base-30"></div>
                </div>
            </section>
        </main>
    </Layout>
</template>
