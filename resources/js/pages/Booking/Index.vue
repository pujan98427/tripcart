<script setup lang="ts">
import Header from "@/components/Header.vue";
import ArrowDownSvg from "@/svgs/ArrowDownSvg.vue";
import SearchField from "@/components/SearchField.vue";
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import TableLoader from "@/components/TableLoader.vue";
import { createToaster } from "@/toast";
import {onMounted, ref, watch} from "vue";
import Pagination from "@/components/Pagination.vue";
import { useDebounceFn } from "@vueuse/core";
import EmptyCase from "@/components/EmptyCase.vue";
import {getBookings} from "@/services/booking";
import { useAccountStore } from "@/store/account.store.ts";

const accountStore = useAccountStore();
const toast = createToaster();
const isLoading = ref(true);
const debounceFn = useDebounceFn(() => {
    isLoading.value = true;
    fetchBookings();
}, 500);
const currentStatus = ref("all_status");
const statusList = [
    { name: "All Status", value: "all_status" },
    { name: "Completed", value: "completed" },
    { name: "Pending", value: "pending" },
    { name: "Partial Paid", value: "partial_paid" },
];

const filters = ref({
    perPage: 10,
    page: 1,
    search_booking: "",
    sort_by: "id",
    sort_type: "desc",
    status: "all_status",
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


const changeStatus = (index) => {
    currentStatus.value = statusList[index].value;
    filters.value.status = statusList[index].value;
    filters.value.page = 1;
}

async function fetchBookings() {
    try{
        isLoading.value = true;
        const response = await getBookings({params: filters.value});

        bookings.value = response.data;
        if(filters.value.page != 1 && response.data.data.length < 1 && filters.value.search_booking.length > 0){
            isLoading.value = true;
            filters.value.page = 1;
        }else{
            filters.value.page = response.data.meta.current_page;
            isLoading.value = false;
        }

    }catch (e) {
        toast.error("Booking not found");
    }finally {
        isLoading.value = false;
        if(bookings.value.data.length < 1 && filters.value.search_booking.length > 0){
            emptyMessage.value.title = `${filters.value.search_booking} doesn't exist`;
        }
    }
}

onMounted(async () => {
    await accountStore.dispatchGetAgencyProfile();
    fetchBookings();
});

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
                        <ul class="flex">
                            <li
                                v-for="(status, index) in statusList"
                                :key="index"
                                class="group"
                            >
                                <input
                                    type="radio"
                                    name="status"
                                    :id="status.value"
                                    :value="status.value"
                                    class="hidden peer"
                                />

                                <label
                                    :for="status.value"
                                    class="block py-2.5 px-4 cursor-pointer text-sm font-semibold border peer-checked:border-primary-100 peer:border-primary-100 group-first:rounded-l group-last:rounded-r peer-checked:bg-primary-100 peer-checked:text-white hover:bg-primary-100 hover:border-primary-100 hover:text-white transition-all duration-300 w-full text-center ease-in-out"
                                    :class="currentStatus == status.value ? 'bg-primary-100 border-primary-100 text-white' : ''"
                                    @click="changeStatus(index)"
                                    >
                                    {{ status.name }}
                                </label>
                            </li>
                        </ul>
                        <SearchField v-model="filters.search_booking" class="max-w-[320px]" />
                    </div>
                    <div v-if="isLoading" class="-mt-6">
                        <TableLoader />
                    </div>
                    <div v-else>
                        <div
                            class="mt-8 border border-base-20 rounded-lg small-v-scroll overflow-x-auto overflow-y-hidden"
                        >
                            <EmptyCase v-if="bookings.data.length < 1 && !isLoading" :title="emptyMessage.title">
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
                                        > ID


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
                                        Remaining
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
                                <template v-for="(booking, index) in bookings.data" :key="index">
                                    <tr class="rounded-2xl border-b border-base-20 last:border-b-0" >
                                        <td class="px-6 py-4 relative font-medium text-sm text-base-100 text-left align-middle">
                                            <router-link
                                                class="align-middle text-primary-100 inline-block overflow-hidden"
                                                :to="{
                                                    name: 'single-booking-report',
                                                    params: {
                                                        slug: booking.id,
                                                    },
                                                }"
                                            >#{{ booking.booking_id }}</router-link
                                            >
                                        </td>

                                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                                            <router-link
                                                class="align-middle hover:text-primary-100 inline-block overflow-hidden"
                                                :to="{
                                                    name: 'single-booking-report',
                                                    params: {
                                                        slug: booking.id,
                                                    },
                                                }"
                                            >{{ booking.leader }}</router-link>
                                        </td>

                                        <td class="px-6 py-4 text-sm min-w-[200px] overflow-hidden">
                                            <span class="line-clamp-2">
                                                {{ booking.trip }}
                                            </span>
                                        </td>

                                        <td class="px-6 py-4 text-sm text-center">
                                            {{ booking.travelers }}
                                        </td>
                                        <td class="px-6 py-4 text-sm text-center whitespace-nowrap">
                                            {{ accountStore.companyProfile.currency}}{{ booking.amount }}
                                        </td>
                                        <td class="px-6 py-4 text-sm text-center whitespace-nowrap">
                                            {{ accountStore.companyProfile.currency}}{{ booking.remaining }}
                                        </td>
                                        <td class="px-6 py-4  text-sm whitespace-nowrap">
                                            {{ booking.date }}
                                        </td>
                                        <td class="px-6 py-4 text-center text-sm">
                                            <span
                                                class="inline-block text-sm font-medium px-3 py-0.5 rounded-2xl capitalize whitespace-nowrap"
                                                :class="
                                                    booking.status ===
                                                    'Completed'
                                                        ? 'text-alert-green bg-[#E6F5EE]'
                                                        : (booking.status === 'Pending' ? 'text-alert-red bg-alert-red/10' : 'text-alert-yellow bg-[#FEEFEE]')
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
                            @button-clicked="paginationData"
                        ></Pagination>
                    </div>
                </div>
            </section>
        </main>
    </Layout>
</template>
