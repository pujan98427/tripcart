<script setup lang="ts">
import Header from "@/components/Header.vue";
import SearchField from "@/components/SearchField.vue";
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import TableLoader from "@/components/TableLoader.vue";
import { createToaster } from "@/toast";
import { onMounted, ref, watch } from "vue";
import Pagination from "@/components/Pagination.vue";
import { useDebounceFn } from "@vueuse/core";
import EmptyCase from "@/components/EmptyCase.vue";
import { useAccountStore } from "@/store/account.store.ts";

import { customBookingLists } from "@/services/custom-booking";

const accountStore = useAccountStore();
const toast = createToaster();
const isLoading = ref(true);
const debounceFn = useDebounceFn(() => {
    isLoading.value = true;
    fetchBookings();
}, 500);

const filters = ref({
    perPage: 10,
    page: 1,
    search_booking: "",
    sort_by: "id",
    sort_type: "desc",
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
    title: "No Custom booking data available",
});

async function fetchBookings() {
    try {
        isLoading.value = true;
        const response = await customBookingLists({ params: filters.value });
        bookings.value = response.data;
        if (
            filters.value.page != 1 &&
            response.data.length < 1 &&
            filters.value.search_booking.length > 0
        ) {
            isLoading.value = true;
            filters.value.page = 1;
        } else {
            filters.value.page = response.data.meta.current_page;
            isLoading.value = false;
        }
    } catch (e) {
        toast.error("Custom Booking not found");
    } finally {
        isLoading.value = false;
        if (
            bookings.value.data.length < 1 &&
            filters.value.search_booking.length > 0
        ) {
            emptyMessage.value.title = `${filters.value.search_booking} doesn't exist`;
        }
    }
}

onMounted(fetchBookings);

function paginationData(pagination_param, page_no) {
    switch (pagination_param) {
        case "prev":
            filters.value.page = filters.value.page - 1;
            break;
        case "page":
            filters.value.page = page_no;
            break;
        case "next":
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
            <section class="pl-[282px]">
                <div class="max-w-[1139px] p-8 bg-white mx-auto">
                    <div class="flex justify-between items-center mb-6">
                        <h1 class="text-3xl">Booking Reports</h1>
                        <SearchField
                            v-model="filters.search_booking"
                            class="max-w-[320px]"
                        />
                    </div>
                    <div v-if="isLoading" class="-mt-6">
                        <TableLoader />
                    </div>
                    <div v-else>
                        <div
                            class="mt-8 border border-base-20 rounded-lg small-v-scroll overflow-x-auto overflow-y-hidden"
                        >
                            <EmptyCase
                                v-if="bookings.data.length < 1 && !isLoading"
                                :title="emptyMessage.title"
                            >
                            </EmptyCase>
                            <table v-else class="w-full rounded-lg">
                                <thead class="w-full">
                                    <tr
                                        class="rounded-t-2xl bg-base-10 border-b border-base-20"
                                    >
                                        <th
                                            class="px-6 py-3 text-base-70 text-left font-medium text-sm"
                                        >
                                            <span
                                                class="align-middle inline-flex items-center gap-1"
                                            >
                                                ID
                                            </span>
                                        </th>
                                        <th
                                            class="px-6 py-3 border-b whitespace-nowrap text-left text-base-70 font-medium text-sm"
                                        >
                                            Lead Traveller Name
                                        </th>

                                        <th
                                            class="px-6 py-3 border-b whitespace-nowrap text-left text-base-70 font-medium text-sm"
                                        >
                                            Trip Name
                                        </th>

                                        <th
                                            class="px-6 py-3 text-base-70 font-medium text-sm text-center"
                                        >
                                            Travellers
                                        </th>
                                        <th
                                            class="px-6 py-3 text-base-70 font-medium text-sm"
                                        >
                                            Amount
                                        </th>

                                        <th
                                            class="px-6 py-3 text-base-70 font-medium text-sm"
                                        >
                                            Date
                                        </th>
                                        <th
                                            class="px-6 py-3 text-base-70 font-medium text-sm"
                                        >
                                            Status
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="w-full">
                                    <template
                                        v-for="(item, index) in bookings.data"
                                        :key="index"
                                    >
                                        <template v-if="item.booking">
                                            <tr
                                                class="rounded-2xl border-b border-base-20 last:border-b-0"
                                            >
                                                <td
                                                    class="px-6 py-4 relative font-medium text-sm text-primary-100 text-left align-middle"
                                                >
                                                    <router-link
                                                            :to="{
                                                                name: 'custom-booking-show',
                                                                params: {
                                                                    code: item.payment_code,
                                                                },
                                                            }"
                                                        >
                                                        #{{ index + 1 }}
                                                    </router-link>           
                                                </td>

                                                <td
                                                    class="px-6 py-4 whitespace-nowrap text-sm"
                                                >
                                                    <router-link
                                                        class="align-middle hover:text-primary-100 inline-block overflow-hidden"
                                                        :to="{
                                                            name: 'custom-booking-show',
                                                            params: {
                                                                code: item.payment_code,
                                                            },
                                                        }"
                                                    >
                                                        {{
                                                            item.booking
                                                                .lead_traveler
                                                                .name
                                                        }}
                                                    </router-link>
                                                </td>

                                                <td
                                                    class="px-6 py-4 text-sm min-w-[200px] overflow-hidden"
                                                >
                                                    <span class="line-clamp-2">
                                                        {{ item.booking.title }}
                                                    </span>
                                                </td>

                                                <td
                                                    class="px-6 py-4 text-sm text-center"
                                                >
                                                    {{
                                                        item.booking
                                                            .max_travelers
                                                    }}
                                                </td>
                                                <td
                                                    class="px-6 py-4 text-sm text-center whitespace-nowrap"
                                                >
                                                    {{
                                                        accountStore
                                                            .companyProfile
                                                            .currency
                                                    }}
                                                    {{ item.amount }}
                                                </td>

                                                <td
                                                    class="px-6 py-4 text-sm text-center whitespace-nowrap"
                                                >
                                                    {{ item.created_at }}
                                                </td>
                                                <td
                                                    class="px-6 py-4 text-center text-sm"
                                                >
                                                    <span
                                                        class="inline-block text-sm font-medium px-3 py-0.5 rounded-2xl capitalize whitespace-nowrap"
                                                        :class="{
                                                            'text-alert-green bg-[#E6F5EE]': item.status.toLowerCase() === 'completed',
                                                            'text-alert-red bg-alert-red/10': item.status.toLowerCase() === 'pending',
                                                            'text-alert-yellow bg-alert-yellow/10': item.status.toLowerCase() === 'started'
                                                        }"
                                                    >
                                                        {{ item.status }}
                                                    </span>
                                                </td>
                                            </tr>
                                        </template>
                                        <template v-if="item.invoice">
                                            <tr
                                                class="rounded-2xl border-b border-base-20 last:border-b-0"
                                            >
                                                <td
                                                    class="px-6 py-4 relative font-medium text-sm text-primary-100 text-left align-middle"
                                                >
                                                    <router-link
                                                            :to="{
                                                                name: 'custom-booking-show',
                                                                params: {
                                                                    code: item.payment_code,
                                                                },
                                                            }"
                                                        >
                                                        #{{ index + 1 }}
                                                    </router-link>                                                    
                                                </td>

                                                <td
                                                    class="px-6 py-4 whitespace-nowrap text-sm"
                                                >
                                                    <router-link
                                                        class="align-middle hover:text-primary-100 inline-block overflow-hidden"
                                                        :to="{
                                                            name: 'custom-booking-show',
                                                            params: {
                                                                code: item.payment_code,
                                                            },
                                                        }"
                                                    >
                                                        {{
                                                            item.invoice
                                                                .lead_traveler
                                                                .name
                                                        }}
                                                    </router-link>
                                                </td>

                                                <td
                                                    class="px-6 py-4 text-sm min-w-[200px] overflow-hidden"
                                                >
                                                    <span class="line-clamp-2">
                                                        {{ item.invoice.title }}
                                                    </span>
                                                </td>

                                                <td
                                                    class="px-6 py-4 text-sm text-center"
                                                >
                                                    -
                                                </td>
                                                <td
                                                    class="px-6 py-4 text-sm text-center whitespace-nowrap"
                                                >
                                                    {{
                                                        accountStore
                                                            .companyProfile
                                                            .currency
                                                    }}
                                                    {{ item.amount }}
                                                </td>

                                                <td
                                                    class="px-6 py-4 text-sm text-center whitespace-nowrap"
                                                >
                                                    {{ item.created_at }}
                                                </td>
                                                <td
                                                    class="px-6 py-4 text-center text-sm"
                                                >
                                                <span
                                                        class="inline-block text-sm font-medium px-3 py-0.5 rounded-2xl capitalize whitespace-nowrap"
                                                        :class="{
                                                            'text-alert-green bg-[#E6F5EE]': item.status.toLowerCase() === 'completed',
                                                            'text-alert-red bg-alert-red/10': item.status.toLowerCase() === 'pending',
                                                            'text-alert-yellow bg-alert-yellow/10': item.status.toLowerCase() === 'started'
                                                        }"
                                                    >
                                                        {{ item.status }}
                                                    </span>
                                                </td>
                                            </tr>
                                        </template>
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
                            @button-clicked="paginationData"
                        ></Pagination>
                    </div>
                </div>
            </section>
        </main>
    </Layout>
</template>
