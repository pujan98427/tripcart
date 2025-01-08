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
import { getCoupons } from "@/services/Coupon";
import { CouponList } from "@/services/Coupon/type";
import { watch } from "vue";
import { useDebounceFn } from "@vueuse/core";
import { useRouter } from "vue-router";
const router = useRouter();
const checkedCoupons = ref([]);

const loading = ref(false);
const filter = ref({
    status: "",
    search: "",
    page: 1,
});
const couponList = ref<CouponList>(<CouponList>{});
const emptyMessage = ref({
    title: "No Coupons available",
});
const copied = ref(null);

const getCouponList = async () => {
    loading.value = true;
    const response = await getCoupons(filter.value);
    couponList.value = response.data;
    loading.value = false;
};
function addNewCoupon() {
    router.push({
        name: "create-coupon",
    });
}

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

const filterOptions = [
    { value: "active", label: "Active" },
    { value: "inactive", label: "Inactive" },
    { value: "expired", label: "Expired" },
];
const debounceFn = useDebounceFn(() => {
    getCouponList();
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
</script>

<template>
    <Layout>
        <Header />
        <main>
            <AsideMenu />
            <section class="pl-[282px]">
                <div class="max-w-[1200px] p-8 bg-white mx-auto">
                    <div class="flex justify-between mb-6">
                        <div class="inline-flex items-center gap-3">
                            <h1 class="text-3xl">Coupons</h1>
                        </div>
                        <div class="flex gap-2">
                            <v-select
                                :options="filterOptions"
                                :clearable="false"
                                class="w-[220px] text-sm"
                                placeholder="Select Filter"
                                v-model="filter.status"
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
                    <div v-if="loading" class="-mt-6">
                        <TableLoader />
                    </div>
                    <div v-else>
                        <div
                            class="text-left bg-white mt-8 border border-base-20 rounded-lg small-v-scroll max-[1200px]:overflow-x-auto max-[1200px]:overflow-y-hidden"
                        >
                            <EmptyCase
                                v-if="false"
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
                                            class="px-6 py-3 border-b border-base-20 text-base-70 font-medium text-sm"
                                        >
                                            Status
                                        </th>
                                        <th
                                            class="px-6 py-3 border-b text-left border-base-20 text-base-70 font-medium text-sm"
                                        >
                                            Code
                                        </th>
                                        <th
                                            class="px-6 py-3 border-b border-base-20 text-base-70 font-medium text-sm"
                                        >
                                            Amount
                                        </th>
                                        <th
                                            class="px-6 py-3 border-b border-base-20 text-base-70 font-medium text-sm"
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
                                                        :disabled="
                                                            !coupon.usage_count
                                                        "
                                                        id="checkAllCoupons"
                                                        class="hidden select-all-checkbox"
                                                        type="checkbox"
                                                        :value="coupon.id"
                                                        v-model="checkedCoupons"
                                                    />
                                                    <label
                                                        for="checkAllCoupons"
                                                        class="rounded border bg-white border-base-30 w-5 h-5 cursor-pointer"
                                                    >
                                                    </label>
                                                </span>
                                                <span class="inline-flex gap-1">
                                                    {{ coupon.title }}
                                                </span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span
                                                v-if="
                                                    coupon.status === 'active'
                                                "
                                                class="inline-block text-xs font-medium px-3 py-0.5 whitespace-nowrap rounded-2xl capitalize text-alert-green bg-green-100"
                                                >Active</span
                                            >
                                            <span
                                                v-if="
                                                    coupon.status === 'expired'
                                                "
                                                class="inline-block text-xs font-medium px-3 py-0.5 whitespace-nowrap rounded-2xl capitalize text-danger-500 bg-red-100"
                                                >Expired</span
                                            >
                                            <span
                                                v-if="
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
                                                class="px-6 py-4 flex gap-8"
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
                                                        ><CheckedSvg />
                                                    </span>
                                                </span>
                                            </button>
                                        </td>
                                        <td
                                            class="px-6 py-4 whitespace-nowrap text-base-70"
                                        >
                                            <span>
                                                {{
                                                    coupon.value_type ===
                                                    "fixed"
                                                        ? coupon.currency
                                                        : ""
                                                }}{{ coupon.value
                                                }}{{
                                                    coupon.value_type ===
                                                    "percentage"
                                                        ? "%"
                                                        : ""
                                                }}
                                            </span>
                                        </td>
                                        <td
                                            class="px-6 py-4 whitespace-nowrap text-base-70"
                                        >
                                            <span
                                                >{{ coupon.usage_count }}/{{
                                                    coupon.usage_limit
                                                }}</span
                                            >
                                        </td>
                                        <td
                                            class="px-6 py-4 whitespace-nowrap text-base-70"
                                        >
                                            <span
                                                class="line-clamp-2 [&_*]:inline [&_*]:px-1"
                                                >{{ coupon.start_date }}</span
                                            >
                                        </td>
                                        <td
                                            class="px-6 py-4 whitespace-nowrap text-base-70"
                                        >
                                            <span
                                                class="line-clamp-2 [&_*]:inline [&_*]:px-1"
                                                >{{ coupon.end_date }}</span
                                            >
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </Layout>
</template>
