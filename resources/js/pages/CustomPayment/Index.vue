<script setup lang="ts">
import { ref, onMounted, computed, watch } from "vue";
import Header from "@/components/Header.vue";
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import SearchField from "@/components/SearchField.vue";
import Button from "@/components/Button.vue";
import AddSvg from "@/svgs/AddSvg.vue";
import EditSvg from "@/svgs/EditSvg.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import TableLoader from "@/components/TableLoader.vue";
import EmptyCase from "@/components/EmptyCase.vue";
import Pagination from "@/components/Pagination.vue";
import DeleteModal from "@/components/DeleteModal.vue";
import MultiDelete from "@/components/MultiDelete.vue";
import { useAuthStore } from "@/store/useAuthStore";
import { createToaster } from "@/toast";
import { useRouter } from "vue-router";
import PreviewLink from "@/components/PreviewLink.vue";
import PaymentUpgradeAlert from "@/components/PaymentUpgradeAlert.vue";
import {
    customPaymentLists,
    deleteCustomPayment,
    deleteCustomBulkPayment,
} from "@/services/custom-booking";
const authStore = useAuthStore();
const loading = ref(false);
const customPayments = ref({});
const show_delete_modal = ref(false);
const emptyMessage = ref({
    title: "You haven't created any custom payments yet.",
});
const router = useRouter();
const toast = createToaster();
const filters = ref({
    perPage: 10,
    page: 1,
    searchKey: "",
});
const isAllSelected = ref(false);
const codeToBeDelete = ref("");
const checkedPayments = ref([]);
function addCustomPayment() {
    router.push({
        name: "custom-payment-create",
    });
}

function toggleDeleteModal(bookingCode = "") {
    codeToBeDelete.value = bookingCode;
    show_delete_modal.value = !show_delete_modal.value;
}

const confirmDelete = async () => {
    try {
        console.log(checkedPayments.value, codeToBeDelete.value);
        if (codeToBeDelete.value) {
            const response = await deleteCustomPayment(codeToBeDelete.value);
            if (response.data.status == "success") {
                await fetchCustomPaymentLists();
                toast.success(response?.data?.message);
                codeToBeDelete.value = "";
            }
        } else if (checkedPayments.value.length) {
            const response = await deleteCustomBulkPayment(
                checkedPayments.value,
            );
            if (response.data.status == "success") {
                await fetchCustomPaymentLists();
                toast.success(response?.data?.message);
                checkedPayments.value = [];
            }
        }
    } catch (error) {
        console.log("An error occurred. Please try again later.");
    } finally {
        show_delete_modal.value = false;
    }
};

function cancelDelete() {
    codeToBeDelete.value = "";
    show_delete_modal.value = false;
}

function cancelDeleteSelected() {
    show_delete_modal.value = false;
}

const checkAllTrips = () => {
    isAllSelected.value = !isAllSelected.value;

    if (isAllSelected.value == true) {
        checkedPayments.value = customPayments.value?.data.map(
            (payment) => payment.booking_code,
        );
    } else {
        checkedPayments.value = [];
    }
};
const isAllChecked = computed(() => {
    return checkedPayments.value.length === customPayments.value?.data?.length;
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
onMounted(async () => {
    fetchCustomPaymentLists();
});
const fetchCustomPaymentLists = async () => {
    try {
        loading.value = true;
        const response = await customPaymentLists({ ...filters.value });
        customPayments.value = response.data ?? {};
        loading.value = false;
    } catch (error) {
    } finally {
        loading.value = false;
    }
};
watch(
    filters,
    () => {
        fetchCustomPaymentLists();
    },
    {
        deep: true,
    },
);
</script>

<template>
    <Layout>
        <Header />
        <AsideMenu />
        <main
            class="pl-[282px] pl-[282px] bg-white min-h-[calc(100vh_-_80px)] overflow-hidden"
        >
            <section class="relative">
                <div class="max-w-[1200px] p-8 pr-16 laptop-md:pr-[92px] w-full mx-auto">
                    <div class="flex justify-between mb-6">
                        <div class="inline-flex items-center gap-3">
                            <h1 class="text-3xl">Custom Payments</h1>
                            <span
                                class="text-xs font-semibold text-white py-0.5 px-3 rounded-full bg-alert-green"
                                >{{ customPayments?.meta?.total ?? 0 }}</span
                            >
                        </div>
                        <div class="flex gap-2">
                            <SearchField
                                class="max-w-[280px] w-full h-full"
                                v-model="filters.searchKey"
                            />
                            <Button
                                classes="py-[11px] gap-2 inline-flex items-center px-6 text-sm"
                                @click="addCustomPayment"
                            >
                                <span class="inline-flex">
                                    <AddSvg />
                                </span>
                                Add New
                            </Button>
                        </div>
                    </div>
                    <transition name="slide-up" appear>
                        <div v-if="loading" class="-mt-6">
                            <TableLoader />
                        </div>
                        <div
                            v-else
                            class="text-left bg-white mt-8 pb-10 rounded-lg small-v-scroll overflow-y-hidden"
                        >
                            <table
                                v-if="customPayments?.data?.length"
                                class="w-full rounded-lg border border-base-20"
                            >
                                <thead class="w-full">
                                    <tr class="rounded-t-2xl bg-base-10">
                                        <th
                                            class="px-6 py-3 flex items-center gap-3 border-b border-base-20 text-base-70 text-left font-medium text-sm"
                                        >
                                            <span
                                                class="inline-flex items-center"
                                            >
                                                <input
                                                    id="checkAllCustomPayments"
                                                    class="hidden select-all-checkbox"
                                                    type="checkbox"
                                                    :checked="isAllChecked"
                                                    @click="checkAllTrips"
                                                    v-model="isAllSelected"
                                                />
                                                <label
                                                    for="checkAllCustomPayments"
                                                    class="rounded border bg-white border-base-30 w-5 h-5 cursor-pointer"
                                                ></label>
                                            </span>
                                            <span
                                                class="inline-flex items-center gap-1"
                                                >Name
                                            </span>
                                        </th>

                                        <th
                                            class="px-6 py-3 border-b tablet-md:w-[200px] text-left border-base-20 text-base-70 font-medium text-sm"
                                        >
                                            Email
                                        </th>
                                        <th
                                            class="px-6 py-3 border-b whitespace-nowrap text-left border-base-20 tablet-md:w-[264px] text-base-70 font-medium text-sm"
                                        >
                                            Tour Title
                                        </th>
                                        <th
                                            class="px-6 py-3 border-b text-center border-base-20 text-base-70 font-medium text-sm"
                                        >
                                            Travelers
                                        </th>
                                        <th
                                            class="px-6 py-3 border-b text-center border-base-20 text-base-70 font-medium text-sm"
                                        >
                                            Amount
                                        </th>
                                        <th
                                            class="px-6 py-3 border-b text-left border-base-20 text-base-70 font-medium text-sm"
                                        >
                                            Type
                                        </th>
                                        <th
                                            class="px-6 py-3 border-b text-center border-base-20 text-base-70 font-medium text-sm"
                                        >
                                            Status
                                        </th>
                                        <th
                                            class="px-6 py-3 border-b text-center border-base-20 text-base-70 font-medium text-sm"
                                        >
                                            Action
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="w-full">
                                    <template
                                        v-for="(
                                            payment, index
                                        ) in customPayments.data"
                                        :key="index"
                                    >
                                        <transition-group
                                            name="slide-up"
                                            appear
                                        >
                                            <tr
                                                class="rounded-2xl border-b border-base-20 last:border-b-0 even:bg-base-10"
                                            >
                                                <td
                                                    class="px-6 py-4 w-[186px] whitespace-nowrap relative font-medium text-sm text-base-100 text-left align-middle"
                                                >
                                                    <span
                                                        class="flex items-center gap-3"
                                                    >
                                                        <span
                                                            class="inline-flex items-center"
                                                        >
                                                            <input
                                                                class="hidden simple-checkbox"
                                                                type="checkbox"
                                                                :id="
                                                                    payment.booking_code
                                                                "
                                                                :value="
                                                                    payment.booking_code
                                                                "
                                                                v-model="
                                                                    checkedPayments
                                                                "
                                                                :disabled="
                                                                    payment.current_travelers
                                                                "
                                                            />
                                                            <label
                                                                :for="
                                                                    payment.booking_code
                                                                "
                                                                class="rounded border bg-white border-base-30 w-5 h-5 cursor-pointer"
                                                                :disabled="
                                                                    payment.current_travelers
                                                                "
                                                            ></label>
                                                        </span>
                                                        <span
                                                            class="align-middle inline-block overflow-hidden flex-1"
                                                        >
                                                            <router-link
                                                                class="line-clamp-2 hover:text-primary-100"
                                                                :to="{
                                                                    name: 'custom-payment-update',
                                                                    params: {
                                                                        code: payment.booking_code,
                                                                    },
                                                                }"
                                                            >
                                                                {{
                                                                    payment
                                                                        ?.lead_traveler
                                                                        ?.first_name
                                                                }}
                                                                {{
                                                                    payment
                                                                        ?.lead_traveler
                                                                        ?.last_name
                                                                }}
                                                            </router-link>
                                                        </span>
                                                    </span>
                                                </td>

                                                <td
                                                    class="px-6 py-4 group relative [word-break:break-word] tablet-md:w-[268px] text-sm text-base-70 text-left"
                                                >
                                                    <span class="line-clamp-1">
                                                        {{
                                                            payment
                                                                ?.lead_traveler
                                                                ?.email
                                                        }}
                                                    </span>
                                                    <span
                                                        class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-[14px] font-normal top-full rounded-lg block custom-transition"
                                                    >
                                                        <span
                                                            class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"
                                                        ></span>
                                                        {{
                                                            payment
                                                                ?.lead_traveler
                                                                ?.email
                                                        }}
                                                    </span>
                                                </td>
                                                <td
                                                    class="px-6 py-4 tablet-md:w-[172px] group relative text-sm text-base-70 text-left"
                                                >
                                                    <span class="line-clamp-1">
                                                        {{ payment.trip.name }}
                                                    </span>
                                                    <span
                                                        class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-[14px] font-normal top-full rounded-lg block custom-transition"
                                                    >
                                                        <span
                                                            class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"
                                                        ></span>
                                                        {{ payment.trip.name }}
                                                    </span>
                                                </td>
                                                <td
                                                    class="px-6 py-4 whitespace-nowrap text-sm text-base-70 text-center"
                                                >
                                                    <span>
                                                        {{
                                                            payment.max_travelers
                                                        }}
                                                    </span>
                                                </td>
                                                <td
                                                    class="px-6 py-4 whitespace-nowrap text-sm text-base-70 text-center"
                                                >
                                                    <span>
                                                        {{
                                                            authStore?.user
                                                                ?.currency
                                                        }}{{ payment.price }}
                                                    </span>
                                                </td>
                                                <td
                                                    class="px-6 py-4 whitespace-nowrap text-sm text-base-70 text-left"
                                                >
                                                    <span>
                                                        {{
                                                            payment.payment_type ==
                                                            0
                                                                ? "Group "
                                                                : "Individual "
                                                        }}
                                                    </span>
                                                </td>
                                                <td
                                                    class="px-6 py-4 whitespace-nowrap"
                                                >
                                                    <span
                                                        v-if="
                                                            payment.isCompleted
                                                        "
                                                        class="inline-block text-xs font-medium px-3 py-0.5 whitespace-nowrap rounded-2xl capitalize text-alert-green bg-green-100"
                                                        >Paid</span
                                                    >
                                                    <span
                                                        v-else
                                                        class="inline-block text-xs font-medium px-3 py-0.5 whitespace-nowrap rounded-2xl capitalize text-alert-yellow bg-[#F790091A]"
                                                        >Pending</span
                                                    >
                                                </td>
                                                <td
                                                    class="px-6 py-4 whitespace-nowrap"
                                                >
                                                    <span class="space-x-4">
                                                        <PreviewLink
                                                            v-if="
                                                                !payment.isCompleted
                                                            "
                                                            :url="`${payment.payment_link}/`"
                                                        />
                                                        <router-link
                                                            class="inline-block relative group text-base-50 hover:text-primary-100 cursor-pointer"
                                                            :to="{
                                                                name: 'custom-payment-update',
                                                                params: {
                                                                    code: payment.booking_code,
                                                                },
                                                            }"
                                                        >
                                                            <EditSvg />
                                                            <span
                                                                class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block custom-transition"
                                                            >
                                                                <span
                                                                    class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"
                                                                ></span>
                                                                Edit
                                                            </span>
                                                        </router-link>
                                                        <button
                                                            v-if="
                                                                !payment.current_travelers
                                                            "
                                                            class="inline-block relative group text-alert-red hover:text-alert-red/90 cursor-pointer"
                                                            @click="
                                                                toggleDeleteModal(
                                                                    payment.booking_code,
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
                                                        </button>
                                                    </span>
                                                </td>
                                            </tr>
                                        </transition-group>
                                    </template>
                                </tbody>
                            </table>
                            <EmptyCase v-else :title="emptyMessage.title" />
                        </div>
                    </transition>
                    <Pagination
                        v-if="customPayments?.meta?.total > 10"
                        :meta="customPayments.meta"
                        :class="'pb-0'"
                        :links="customPayments.links"
                        @buttonClicked="paginationData"
                    ></Pagination>
                    <transition
                        enter-active-class="transition ease-out duration-100"
                        enter-from-class="transform opacity-0 scale-95"
                        enter-to-class="transform opacity-100 scale-100"
                        leave-active-class="transition ease-in duration-75"
                        leave-from-class="transform opacity-100 scale-100"
                        leave-to-class="transform opacity-0 scale-95"
                    >
                        <DeleteModal
                            v-if="show_delete_modal"
                            @confirmDelete="confirmDelete"
                            @cancelDelete="cancelDelete"
                        />
                    </transition>
                    <transition
                        enter-active-class="transition-all ease duration-200"
                        enter-from-class="opacity-0"
                        enter-to-class="translate-y-0"
                        leave-active-class="transition-all ease duration-200"
                        leave-from-class="translate-y-0"
                        leave-to-class="opacity-0 translate-y-10"
                    >
                        <MultiDelete
                            v-if="checkedPayments.length > 0"
                            :imageIds="checkedPayments"
                            @deleteClicked="toggleDeleteModal"
                            @deleteCancelled="cancelDelete"
                        ></MultiDelete>
                    </transition>
                </div>
                <PaymentUpgradeAlert
                    :padding="true"
                    :margin="'mt-14'"
                    button-label="Select a Plan"
                    v-if="!authStore.user.plansAndUsages.custom_payment"
                    >Custom Payment feature is not available in your current
                    plan. Upgrade your plan to use this
                    feature.</PaymentUpgradeAlert
                >
            </section>
        </main>
    </Layout>
</template>

<style scoped>
.slide-up-enter {
    transform: translateX(10px);
    opacity: 0;
}
.slide-up-enter-active,
.slide-up-leave-active {
    transition: all 0.2s ease;
}
.slide-up-leave-to {
    transform: translateX(-10px);
    opacity: 0;
}
.slide-up-move {
    transition: transform 0.5s ease-out;
}
</style>
