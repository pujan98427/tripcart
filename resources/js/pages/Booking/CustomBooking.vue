<script setup lang="ts">
import Header from "@/components/Header.vue";
import SearchField from "@/components/SearchField.vue";
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import TableLoader from "@/components/TableLoader.vue";
import { createToaster } from "@/toast";
import { onMounted, ref, watch, computed } from "vue";
import Pagination from "@/components/Pagination.vue";
import { useDebounceFn } from "@vueuse/core";
import EmptyCase from "@/components/EmptyCase.vue";

import { customBookingLists, multiDeleteCustomBooking } from "@/services/custom-booking";
import DeleteModal from "@/components/DeleteModal.vue";
import MultiDelete from "@/components/MultiDelete.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";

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
    { name: "Processing", value: "processing" },
];
const checkedBookings = ref([]);
const showDeleteModal = ref(false);
const deleteId = ref(null);
const isAllSelected = ref(false);
const isDeleting = ref(false);

const filters = ref({
    perPage: 10,
    page: 1,
    search_key: "",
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
    title: "No Custom booking data available",
});

async function fetchBookings() {
    try {
        isLoading.value = true;
        const response = await customBookingLists({ ...filters.value });
        bookings.value = response.data;
        if (
            filters.value.page != 1 &&
            response.data.length < 1 &&
            filters.value.search_key.length > 0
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
            filters.value.search_key.length > 0
        ) {
            emptyMessage.value.title = `${filters.value.search_key} doesn't exist`;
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

const changeStatus = (index) => {
    currentStatus.value = statusList[index].value;
    filters.value.status = statusList[index].value;
    filters.value.page = 1;
}

/*
* Multi Delete
*/
const checkAllBookings = () => {
    isAllSelected.value = !isAllSelected.value;
    if (isAllSelected.value == true) {
        checkedBookings.value = bookings.value.data.map((booking) => booking.payment_code);
    } else {
        checkedBookings.value = [];
    }
};
const isAllChecked = computed(() => {
    return checkedBookings.value.length === bookings.value.data.length;
});
const confirmDelete = async () => {
    isDeleting.value = true;
    try {
        let formData;
        if (checkedBookings.value.length > 0) {
            formData = { bookingId: checkedBookings.value };
        } else {
            formData = { bookingId: [deleteId.value] };
        }
        await multiDeleteCustomBooking(formData);
        
        showDeleteModal.value = false;
        checkedBookings.value = [];
        deleteId.value = null;
        toast.success("Deleted successfully");
        await fetchBookings();
    } catch (e) {
        toast.error("Error deleting booking");
    } finally {
        isDeleting.value = false;
    }
};
const cancelDeleteSelected = () => {
    checkedBookings.value = [];
    isAllSelected.value = false;
};
const toggleDeleteModal = (id) => {
    showDeleteModal.value = !showDeleteModal.value;
    deleteId.value = id;
};

</script>

<template>
    <Layout>
        <Header />
        <main>
            <AsideMenu />
            <section class="pl-[282px]">
                <div class="max-w-[1139px] p-8  pr-16 laptop-md:pr-[92px]bg-white mx-auto">
                    <div class=" mb-6">
                        <h1 class="text-3xl">Booking Reports</h1>
                        <div class="border-b border-base-30 my-6"></div>
                        <div class="flex justify-between items-center">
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
                            <SearchField
                                v-model="filters.search_key"
                                class="max-w-[320px]"
                            />

                        </div>
                    </div>
                    <div v-if="isLoading" class="-mt-6">
                        <TableLoader />
                    </div>
                    <div v-else>
                        <div
                            class="mt-4 border border-base-20 rounded-lg small-v-scroll overflow-x-auto overflow-y-hidden"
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
                                            class="px-6 py-3 text-base-70 text-left font-medium text-sm flex items-center gap-3"
                                        >
                                            <span class="inline-flex items-center">
                                                <input
                                                    id="checkAllBookings"
                                                    v-model="isAllSelected"
                                                    class="hidden select-all-checkbox"
                                                    type="checkbox"
                                                    :checked="isAllChecked"
                                                    @click="checkAllBookings"
                                                />
                                                <label
                                                    for="checkAllBookings"
                                                    class="rounded border bg-white border-base-30 w-5 h-5 cursor-pointer"
                                                ></label>
                                            </span>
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
                                        <th
                                            class="px-6 py-3 text-base-70 font-medium text-sm"
                                        >
                                            Actions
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
                                                    class="flex items-center gap-3 px-6 py-4 relative font-medium text-sm text-primary-100 text-left align-middle"
                                                >
                                                    <span
                                                        class="inline-flex items-center"
                                                    >
                                                        <input
                                                            class="hidden simple-checkbox"
                                                            type="checkbox"
                                                            :id="item.payment_code"
                                                            :value="item.payment_code"
                                                            v-model="
                                                                checkedBookings
                                                            "
                                                        />
                                                        <label
                                                            :for="item.payment_code"
                                                            class="rounded border bg-white border-base-30 w-5 h-5 cursor-pointer"
                                                        ></label>
                                                    </span>
                                                    <router-link
                                                            :to="{
                                                                name: 'custom-booking-show',
                                                                params: {
                                                                    code: item.payment_code,
                                                                },
                                                            }"
                                                        >
                                                        #{{ bookings.meta.total - ((bookings.meta.current_page - 1) * bookings.meta.per_page + index) }}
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
                                                    {{item.currency}}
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
                                                <td class="px-6 py-4 text-center text-sm">
                                                    <span
                                                        class="inline-block relative group text-base-50 hover:text-alert-red cursor-pointer"
                                                        @click="
                                                            toggleDeleteModal(
                                                                item.payment_code,
                                                            )
                                                        "
                                                    >
                                                        <DeleteSvg />
                                                        <span
                                                            class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block custom-transition"
                                                        >
                                                            <span
                                                                class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"
                                                            ></span>
                                                            Delete
                                                        </span>
                                                    </span>
                                                </td>
                                            </tr>
                                        </template>
                                        <template v-if="item.invoice">
                                            <tr
                                                class="rounded-2xl border-b border-base-20 last:border-b-0"
                                            >
                                                <td
                                                    class="flex items-center gap-3 px-6 py-4 relative font-medium text-sm text-primary-100 text-left align-middle"
                                                >
                                                    <span
                                                        class="inline-flex items-center"
                                                    >
                                                        <input
                                                            class="hidden simple-checkbox"
                                                            type="checkbox"
                                                            :id="item.payment_code"
                                                            :value="item.payment_code"
                                                            v-model="
                                                                checkedBookings
                                                            "
                                                        />
                                                        <label
                                                            :for="item.payment_code"
                                                            class="rounded border bg-white border-base-30 w-5 h-5 cursor-pointer"
                                                        ></label>
                                                    </span>
                                                    <router-link
                                                            :to="{
                                                                name: 'custom-booking-show',
                                                                params: {
                                                                    code: item.payment_code,
                                                                },
                                                            }"
                                                        >
                                                        #{{ bookings.meta.total - ((bookings.meta.current_page - 1) * bookings.meta.per_page + index) }}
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
                                                    {{item.currency}}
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
                                                <td class="px-6 py-4 text-center text-sm">
                                                    <span
                                                        class="inline-block relative group text-base-50 hover:text-alert-red cursor-pointer"
                                                        @click="
                                                            toggleDeleteModal(
                                                                item.payment_code,
                                                            )
                                                        "
                                                    >
                                                        <DeleteSvg />
                                                        <span
                                                            class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block custom-transition"
                                                        >
                                                            <span
                                                                class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"
                                                            ></span>
                                                            Delete
                                                        </span>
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
        <DeleteModal
            v-if="showDeleteModal"
            :submitting="isDeleting"
            @confirm-delete="confirmDelete"
            @cancel-delete="
                showDeleteModal = false;
                deleteId = null;
            "
        />
        <MultiDelete
            v-if="checkedBookings.length > 0"
            :image-ids="checkedBookings"
            @delete-clicked="toggleDeleteModal"
            @delete-cancelled="cancelDeleteSelected"
        ></MultiDelete>
    </Layout>
</template>
