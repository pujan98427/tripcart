<script setup lang="ts">
import Header from "@/components/Header.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import Button from "@/components/Button.vue";
import AddSvg from "@/svgs/AddSvg.vue";
import CheckedSvg from "@/svgs/CheckedSvg.vue";
import CopySvg from "@/svgs/CopySvg.vue";
import Layout from "@/layouts/Layout.vue";
import SearchField from "@/components/SearchField.vue";
import { onMounted, ref } from "vue";
import VSelect from "vue-select";
import "vue-select/dist/vue-select.css";
import TableLoader from "@/components/TableLoader.vue";
import EmptyCase from "@/components/EmptyCase.vue";
import { RouterLink } from "vue-router";
import { deleteMultipleCoupons, getCoupons } from "@/services/Coupon";
import { CouponList } from "@/services/Coupon/type";
import { watch } from "vue";
import { useDebounceFn } from "@vueuse/core";
import { useRouter } from "vue-router";
import MultiDelete from "@/components/MultiDelete.vue";
import DeleteModal from "@/components/DeleteModal.vue";
import { createToaster } from "@/toast";
import { useAuthStore } from "@/store/useAuthStore";
import PaymentUpgradeAlert from "@/components/PaymentUpgradeAlert.vue";
import Pagination from "@/components/Pagination.vue";

const authStore = useAuthStore();
const router = useRouter();
const toast = createToaster();
const loading = ref(false);
const filter = ref({
    status: "",
    search: "",
    page: 1,
    perPage: 10,
});
const couponList = ref<CouponList>(<CouponList>{});
const emptyMessage = ref({
    title: "No Coupons available",
});
const copied = ref(null);
const filterOptions = [
    { value: "", label: "All" },
    { value: "active", label: "Active" },
    { value: "inactive", label: "Inactive" },
    { value: "expired", label: "Expired" },
];

const getCouponList = async () => {
    loading.value = true;
    const response = await getCoupons(filter.value);
    couponList.value = response.data;
    if (
            filter.value.page != 1 &&
            response.data.data.length < 1 &&
            filter.value.search.length > 0
        ) {
            loading.value = true;
            filter.value.page = 1;
        } else {
            filter.value.page = response.data.meta.current_page;
            loading.value = false;
        }
    loading.value = false;
};
const addNewCoupon = () => {
    router.push({
        name: "create-coupon",
    });
};
const copyToClipboard = (text: string, index: number): void => {
    navigator.clipboard
        .writeText(text)
        .then(() => {
            copied.value = index;
            setTimeout(() => {
                copied.value = null;
            }, 2000);
        })
        .catch((err) => {
            console.error("Failed to copy text: ", err);
        });
};

// Multi Delete
const isAllSelected = ref(false);
const isAllChecked = ref(false);
const checkedCoupons = ref([]);
const showDeleteModal = ref(false);
const deleteSubmitting = ref(false);
const checkAllCoupons = () => {
    isAllSelected.value = !isAllSelected.value;
    if (isAllSelected.value) {
        checkedCoupons.value = couponList.value.data
            .filter((coupon) => coupon.usage_count < 1) // Filter out coupons that don't meet the condition
            .map((coupon) => coupon.id); // Map to get only the IDs
    } else {
        checkedCoupons.value = [];
    }
};
const toggleDeleteModal = (id) => {
    showDeleteModal.value = !showDeleteModal.value;
};
const cancelDeleteSelected = () => {
    checkedCoupons.value = [];
    isAllSelected.value = false;
};
const confirmDelete = async () => {
    try {
        deleteSubmitting.value = true;
        let formData;
        if (checkedCoupons.value.length > 0) {
            formData = { couponId: checkedCoupons.value };
        }
        const response = await deleteMultipleCoupons(formData);
        if (response) {
            showDeleteModal.value = false;
            checkedCoupons.value = [];
            isAllSelected.value = false;
            toast.success(response.data.message);
            await getCouponList();
        }
    } catch (e) {
        toast.error(e.response.data.message);
    } finally {
        deleteSubmitting.value = false;
    }
};

const debounceFn = useDebounceFn(async () => {
    await getCouponList();
}, 500);
onMounted(() => {
    getCouponList();
});
watch(
    filter,
    () => {
        debounceFn();
    },
    { deep: true },
);
function paginationData(pagination_param, page_no) {
    switch (pagination_param) {
        case "prev":
            filter.value.page = filter.value.page - 1;
            break;
        case "page":
            filter.value.page = page_no;
            break;
        case "next":
            filter.value.page = filter.value.page + 1;
            break;
        default:
            break;
    }
}
</script>

<template>
    <Layout>
        <Header />
        <AsideMenu />
        <main
            class="pl-[282px] bg-white min-h-[calc(100vh_-_80px)] overflow-hidden"
        >
            <section class="relative">
                <div class="max-w-[1200px] p-8 pr-16 laptop-md:pr-[92px] w-full mx-auto">
                    <div class="flex justify-between mb-6">
                        <div class="inline-flex items-center gap-3">
                            <h1 class="text-3xl">Coupons</h1>
                        </div>
                        <div class="flex gap-2">
                            <v-select
                                :reduce="(item) => item.value"
                                :options="filterOptions"
                                :clearable="false"
                                class="w-[220px] text-sm"
                                placeholder="Select Filter"
                                v-model="filter.status"
                                item-value="value"
                                item-text="label"
                            >
                                <template #no-options>
                                    <span></span>
                                </template>
                            </v-select>

                            <SearchField
                                v-model="filter.search"
                                class="max-w-[280px] w-full h-full"
                            />
                            <Button
                                classes="py-[11px] gap-2 inline-flex items-center px-6  text-sm"
                                @click="addNewCoupon"
                            >
                                <span class="inline-flex">
                                    <AddSvg />
                                </span>
                                Add Coupon
                            </Button>
                        </div>
                    </div>
                    <PaymentUpgradeAlert
                        :padding="true"
                        :margin="'mt-14'"
                        button-label="Select a Plan"
                        v-if="!authStore.user.plansAndUsages.coupon_discount"
                        >Discount Coupon feature is not available in your
                        current plan. Upgrade your plan to use this
                        feature.</PaymentUpgradeAlert
                    >
                    <div v-if="loading" class="-mt-6">
                        <TableLoader />
                    </div>
                    <div v-else>
                        <!-- <pre>{{ authStore.user.plansAndUsages }}</pre> -->

                        <div
                            class="text-left bg-white mt-8 border border-base-20 rounded-lg small-v-scroll max-[1388px]:overflow-x-auto max-[1388px]:overflow-y-hidden"
                        >
                            <EmptyCase
                                v-if="couponList.data?.length < 1"
                                :title="emptyMessage.title"
                            />
                            <table v-else class="w-full rounded-lg">
                                <thead class="w-full">
                                    <tr class="rounded-t-2xl bg-base-10">
                                        <th
                                            class="px-6 py-3 gap-3 border-b border-base-20 text-base-70 text-left font-medium text-sm"
                                        >
                                            <div
                                                class="flex items-center gap-3"
                                            >
                                                <span
                                                    class="inline-flex items-center"
                                                >
                                                    <input
                                                        id="checkAllCoupons"
                                                        class="hidden select-all-checkbox"
                                                        type="checkbox"
                                                        v-model="isAllSelected"
                                                        :checked="isAllChecked"
                                                        @click="checkAllCoupons"
                                                    />
                                                    <label
                                                        for="checkAllCoupons"
                                                        class="rounded border bg-white border-base-30 w-5 h-5 cursor-pointer"
                                                    >
                                                    </label>
                                                </span>
                                                <span class="inline-flex gap-1">
                                                    Name
                                                </span>
                                            </div>
                                        </th>
                                        <th
                                            class="px-6 py-3 border-b text-center border-base-20 text-base-70 font-medium text-sm"
                                        >
                                            Status
                                        </th>
                                        <th
                                            class="px-6 py-3 border-b text-left border-base-20 text-base-70 font-medium text-sm"
                                        >
                                            Code
                                        </th>
                                        <th
                                            class="px-6 py-3 border-b text-center border-base-20 text-base-70 font-medium text-sm"
                                        >
                                            Amount
                                        </th>
                                        <th
                                            class="px-6 py-3 border-b text-center border-base-20 text-base-70 font-medium text-sm"
                                        >
                                            Uses
                                        </th>
                                        <th
                                            class="px-6 py-3 border-b border-base-20 text-base-70 font-medium text-sm"
                                        >
                                            Start Date
                                        </th>
                                        <th
                                            class="px-6 py-3 border-b border-base-20 text-base-70 font-medium text-sm"
                                        >
                                            End Date
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="w-full">
                                    <tr
                                        v-for="(
                                            coupon, index
                                        ) in couponList.data"
                                        :key="coupon.id"
                                        class="rounded-2xl border-b border-base-20 last:border-b-0"
                                    >
                                        <td
                                            class="px-6 py-4 max-[1024px]:whitespace-nowrap tablet-md:w-[255px] relative font-medium text-sm text-base-100 text-left align-middle"
                                        >
                                            <div class="flex gap-4">
                                                <span class="inline-flex">
                                                    <input
                                                        v-if="
                                                            coupon.usage_count <
                                                            1
                                                        "
                                                        :id="`checkCoupon-${coupon.id}`"
                                                        class="hidden select-all-checkbox"
                                                        type="checkbox"
                                                        :value="coupon.id"
                                                        v-model="checkedCoupons"
                                                    />
                                                    <label
                                                        disabled
                                                        :for="`checkCoupon-${coupon.id}`"
                                                        class="rounded border bg-white border-base-30 w-5 h-5 cursor-pointer"
                                                    >
                                                    </label>
                                                </span>
                                                <span class="inline-flex gap-1">
                                                    <template
                                                        v-if="
                                                            coupon.usage_count >
                                                            0
                                                        "
                                                    >
                                                        {{ coupon.title }}
                                                    </template>
                                                    <router-link
                                                        v-else
                                                        :to="{
                                                            name: 'edit-coupon',
                                                            params: {
                                                                id: coupon.id,
                                                            },
                                                        }"
                                                        class="text-base-100 hover:text-primary-100 line-clamp-2"
                                                    >
                                                        {{ coupon.title }}
                                                    </router-link>
                                                </span>
                                            </div>
                                        </td>
                                        <td
                                            class="px-6 py-4 whitespace-nowrap text-center"
                                        >
                                            <span
                                                v-if="coupon.is_expired"
                                                class="inline-block text-xs font-medium px-3 py-0.5 whitespace-nowrap rounded-2xl capitalize text-danger-500 bg-red-100"
                                                >Expired</span
                                            >
                                            <span
                                                v-else-if="
                                                    coupon.status === 'active'
                                                "
                                                class="inline-block text-xs font-medium px-3 py-0.5 whitespace-nowrap rounded-2xl capitalize text-alert-green bg-green-100"
                                                >Active</span
                                            >

                                            <span
                                                v-else-if="
                                                    coupon.status === 'inactive'
                                                "
                                                class="inline-block text-xs font-medium px-3 py-0.5 whitespace-nowrap rounded-2xl capitalize text-[#5D6B98] bg-[#EFF1F5]"
                                                >Inactive</span
                                            >
                                        </td>
                                        <td
                                            class="max-[1024px]:whitespace-nowrap tablet-md:w-[192px] text-sm whitespace-nowrap bg-base-10 text-left text-base-70"
                                        >
                                            <button
                                                class="flex items-center justify-between w-full px-6 py-4 gap-8"
                                            >
                                                {{ coupon.code }}
                                                <span class="inline-flex">
                                                    <CopySvg
                                                        v-if="copied !== index"
                                                        @click.prevent="
                                                            copyToClipboard(
                                                                coupon.code,
                                                                index,
                                                            )
                                                        "
                                                    />
                                                    <span
                                                        v-else
                                                        class="text-alert-green"
                                                        ><CheckedSvg
                                                            class="w-5 h-5"
                                                        />
                                                    </span>
                                                </span>
                                            </button>
                                        </td>
                                        <td
                                            class="px-6 py-4 whitespace-nowrap text-center text-base-70"
                                        >
                                            <span>
                                                {{
                                                    coupon.value_type ===
                                                    "fixed"
                                                        ? coupon.currency
                                                        : ""
                                                }}{{ coupon.value.toFixed(2)
                                                }}{{
                                                    coupon.value_type ===
                                                    "percentage"
                                                        ? "%"
                                                        : ""
                                                }}
                                            </span>
                                        </td>
                                        <td
                                            class="px-6 py-4 whitespace-nowrap text-center text-base-70"
                                        >
                                            <span
                                                >{{ coupon.usage_count }}/{{
                                                    coupon.usage_limit || "∞"
                                                }}</span
                                            >
                                        </td>
                                        <td
                                            class="px-6 py-4 whitespace-nowrap text-base-70"
                                        >
                                            <span
                                                class="line-clamp-2 [&_*]:inline [&_*]:px-1"
                                                >{{
                                                    coupon.start_date_human
                                                }}</span
                                            >
                                        </td>
                                        <td
                                            class="px-6 py-4 whitespace-nowrap text-base-70"
                                        >
                                            <span
                                                class="line-clamp-2 [&_*]:inline [&_*]:px-1"
                                                >{{
                                                    coupon.end_date_human
                                                }}</span
                                            >
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <Pagination
                            v-if="
                                couponList.meta &&
                                couponList.meta.total > filter.perPage
                            "
                            :meta="couponList.meta"
                            :class="'pb-0'"
                            :links="couponList.links"
                            @buttonClicked="paginationData"
                        ></Pagination>
                    </div>
                </div>
            </section>
        </main>
        <DeleteModal
            :submitting="deleteSubmitting"
            v-if="showDeleteModal"
            @confirm-delete="confirmDelete"
            @cancel-delete="showDeleteModal = false"
        />
        <MultiDelete
            v-if="checkedCoupons.length > 0"
            :image-ids="checkedCoupons"
            @delete-clicked="toggleDeleteModal"
            @delete-cancelled="cancelDeleteSelected"
        ></MultiDelete>
    </Layout>
</template>
