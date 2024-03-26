<script setup lang="ts">
import Header from "@/components/Header.vue";
import ArrowDownSvg from "@/svgs/ArrowDownSvg.vue";
import SearchField from "@/components/SearchField.vue";
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import TableLoader from "@/components/TableLoader.vue";
import { createToaster } from "@/toast";
import {onMounted, ref, watch} from "vue";
import axios, { AxiosError, AxiosResponse } from "axios";
import Pagination from "@/components/Pagination.vue";
import { useDebounceFn } from '@vueuse/core';
import EmptyCase from "@/components/EmptyCase.vue";

const toast = createToaster();
const isLoading = ref(true);
const debounceFn = useDebounceFn(() => {
    isLoading.value = true;
    fetchBookings();
}, 500);

const filters = ref({
    perPage: 10,
    page: 1,
    search_booking: '',
});
watch(
    filters,
    () => {
        debounceFn();
    },
    {
        deep: true,
    },
);

const bookings = ref<Array<any>>([]);


const emptyMessage = ref({
    title: "No booking data available",
});

function fetchBookings(): void {
    isLoading.value = true;
    axios
        .get("/api/v1/bookings", {params: filters.value})
        .then((response: AxiosResponse) => {
            bookings.value = response.data;
            if(filters.value.page != 1 && response.data.data.length < 1 && filters.value.search_booking.length > 0){
                isLoading.value = true;
                filters.value.page = 1;
            }else{
                filters.value.page = response.data.meta.current_page;
                isLoading.value = false;
            }
        })
        .catch((error: AxiosError) => {
            toast.error("Booking not found");
        })
        .finally(() => {
            isLoading.value = false;
            if(bookings.value.data.length < 1 && filters.value.search_booking.length > 0){
                emptyMessage.value.title = `${filters.value.search_booking} doesn't exist`;
            }
        });
}

onMounted(fetchBookings);

function paginationData(pagination_param, page_no) {
    switch (pagination_param) {
        case 'prev':
            filters.value.page = filters.value.page - 1;
            break;
        case 'page':
            filters.value.page = page_no;
            break;
        case 'next':
            filters.value.page = filters.value.page + 1;
            break;
        default:
            break;
    }
}
</script>

<template>
    <Layout>
        <Header />
        <main>
            <AsideMenu />
            <section class="pl-[298px]">
                <div class="max-w-[1200px] p-8 bg-white ml-auto 2xl:mx-auto">
                    <div class="flex justify-between items-center mb-6">
                        <h1 class="text-3xl">Booking Reports</h1>
                        <SearchField class="max-w-[320px]" v-model="filters.search_booking" />
                    </div>
                    <div class="mt-8" v-if="isLoading">
                        <TableLoader />
                    </div>
                    <div v-else>
                    <div
                        class="mt-8 border border-base-20 rounded-lg small-v-scroll overflow-x-auto overflow-y-hidden"
                    >
                        <EmptyCase v-if="bookings.data.length < 1 && !isLoading" :title="emptyMessage.title">
                        </EmptyCase>
                        <table class="w-full rounded-lg" v-else>
                            <thead class="w-full">
                                <tr
                                    class="rounded-t-2xl bg-base-10 border-b border-base-20"
                                >
                                    <th
                                        class="px-6 py-3 text-base-70 text-left font-medium text-xs"
                                    >
                                        <span
                                            class="align-middle inline-flex items-center gap-1"
                                            >Booking ID

                                            <span
                                                class="inline-block transition-all"
                                            >
                                                <ArrowDownSvg />
                                            </span>
                                        </span>
                                    </th>
                                    <th
                                        class="px-6 py-3 border-b whitespace-nowrap text-left text-base-70 font-medium text-xs"
                                    >
                                        Lead Traveller Name
                                    </th>

                                    <th
                                        class="px-6 py-3 border-b whitespace-nowrap text-left text-base-70 font-medium text-xs"
                                    >
                                        Trip Name
                                    </th>

                                    <th
                                        class="px-6 py-3 text-base-70 font-medium text-xs text-center"
                                    >
                                        Travellers
                                    </th>
                                    <th
                                        class="px-6 py-3 text-base-70 font-medium text-xs"
                                    >
                                        Amount
                                    </th>
                                    <th
                                        class="px-6 py-3 text-base-70 font-medium text-xs"
                                    >
                                        Remaining
                                    </th>
                                    <th
                                        class="px-6 py-3 text-base-70 font-medium text-xs"
                                    >
                                        Date
                                    </th>
                                    <th
                                        class="px-6 py-3 text-base-70 font-medium text-xs"
                                    >
                                        Status
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="w-full">
                                <template v-for="booking in bookings.data">
                                    <tr
                                        class="rounded-2xl border-b border-light last:border-b-0"
                                    >
                                        <td
                                            class="px-6 py-4 relative font-medium text-sm text-base-100 text-left align-middle"
                                        >
                                            <router-link
                                                class="align-middle text-primary-100 inline-block overflow-hidden"
                                                :to="{
                                                    name: 'single-booking-report',
                                                    params: {
                                                        slug: booking.id,
                                                    },
                                                }"
                                                >#{{ booking.id }}</router-link
                                            >
                                        </td>

                                        <td
                                            class="px-6 py-4 whitespace-nowrap text-sm"
                                        >
                                            {{ booking.leader }}
                                        </td>

                                        <td
                                            class="px-6 py-4 text-sm min-w-[200px]"
                                        >
                                            {{ booking.trip }}
                                        </td>

                                        <td
                                            class="px-6 py-4 text-sm text-center"
                                        >
                                            {{ booking.travelers }}
                                        </td>
                                        <td
                                            class="px-6 py-4 text-center whitespace-nowrap"
                                        >
                                            US${{ booking.amount }}
                                        </td>
                                        <td
                                            class="px-6 py-4 text-center whitespace-nowrap"
                                        >
                                            US${{ booking.remaining }}
                                        </td>
                                        <td
                                            class="px-6 py-4 text-sm whitespace-nowrap"
                                        >
                                            {{ booking.date }}
                                        </td>
                                        <td
                                            class="px-6 py-4 text-center text-sm"
                                        >
                                            <span
                                                class="inline-block text-xs font-medium px-3 py-0.5 rounded-2xl capitalize"
                                                :class="
                                                    booking.status ===
                                                    'Completed'
                                                        ? 'text-alert-green bg-[#E6F5EE]'
                                                        : 'text-[#F79009] bg-[#FFF6EB]'
                                                "
                                            >
                                                {{ booking.status }}
                                            </span>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                        <Pagination
                            v-if="
                                bookings.meta &&
                                bookings.meta.total > filters.perPage
                            "
                            :meta="bookings.meta"
                            :class="'pb-0'"
                            :links="bookings.links"
                            @buttonClicked="paginationData"
                        ></Pagination>
                    </div>
                </div>
            </section>
        </main>
    </Layout>
</template>
