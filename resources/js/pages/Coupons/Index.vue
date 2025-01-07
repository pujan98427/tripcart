<script setup lang="ts">
import Header from "@/components/Header.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import Button from "@/components/Button.vue";
import AddSvg from "@/svgs/AddSvg.vue";
import CopySvg from "@/svgs/CopySvg.vue";
import Layout from "@/layouts/Layout.vue";
import SearchField from "@/components/SearchField.vue";
import { onMounted, ref } from "vue";
import VSelect from "vue-select";
import "vue-select/dist/vue-select.css";
import TableLoader from "@/components/TableLoader.vue";
import EmptyCase from "@/components/EmptyCase.vue";
import { useRouter } from "vue-router";
const router = useRouter();

const loading = ref(false);
const emptyMessage = ref({
    title: "No Coupons available",
});

function addNewCoupon() {
    router.push({
        name: "create-coupons",
    });
}

onMounted(() => {});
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
                            <span
                                class="text-[12px] inline-block text-white bg-alert-green font-medium px-3 py-0.5 rounded-2xl capitalize whitespace-nowrap"
                            >
                                0
                            </span>
                        </div>
                        <div class="flex gap-2">
                            <v-select
                                :clearable="false"
                                class="w-[220px] text-sm"
                                placeholder="Select Filter"
                            >
                                <template #no-options>
                                    <span></span>
                                </template>
                            </v-select>
                            <SearchField class="max-w-[280px] w-full h-full" />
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
                                                <span
                                                    class="inline-flex items-center gap-1"
                                                >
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
                                            class="px-6 py-3 border-b text-center border-base-20 text-base-70 font-medium text-sm"
                                        >
                                            Start Date
                                        </th>
                                        <th
                                            class="px-6 py-3 border-b text-center border-base-20 text-base-70 font-medium text-sm"
                                        >
                                            End Date
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="w-full">
                                    <tr
                                        class="rounded-2xl border-b border-base-20 last:border-b-0"
                                    >
                                        <td
                                            class="px-6 py-4 max-[1024px]:whitespace-nowrap tablet-md:w-[255px] relative font-medium text-sm text-base-100 text-left align-middle"
                                        >
                                            <div
                                                class="flex items-center gap-4"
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
                                                <span
                                                    class="inline-flex items-center gap-1"
                                                >
                                                    Name
                                                </span>
                                            </div>
                                        </td>
                                        <td
                                            class="px-6 py-4 text-center whitespace-nowrap"
                                        >
                                            <span
                                                class="inline-block text-xs font-medium px-3 py-0.5 whitespace-nowrap rounded-2xl capitalize text-alert-green bg-green-100"
                                                >Active</span
                                            >
                                            <!-- <span
                                                class="inline-block text-xs font-medium px-3 py-0.5 whitespace-nowrap rounded-2xl capitalize text-danger-500 bg-red-100"
                                                >Expired</span
                                            >
                                            <span
                                                class="inline-block text-xs font-medium px-3 py-0.5 whitespace-nowrap rounded-2xl capitalize text-[#5D6B98] bg-[#EFF1F5]"
                                                >Inactive</span
                                            > -->
                                        </td>
                                        <td
                                            class="max-[1024px]:whitespace-nowrap tablet-md:w-[192px] text-sm whitespace-nowrap bg-base-10 text-left text-base-70"
                                        >
                                            <button
                                                class="px-6 py-4 flex items-center gap-8"
                                            >
                                                SUMMER2024
                                                <span class="inline-flex">
                                                    <CopySvg />
                                                </span>
                                            </button>
                                        </td>
                                        <td
                                            class="px-6 py-4 text-center whitespace-nowrap text-base-70"
                                        >
                                            <span>20.00%</span>
                                        </td>
                                        <td
                                            class="px-6 py-4 text-center whitespace-nowrap text-base-70"
                                        >
                                            <span>45/100</span>
                                        </td>
                                        <td
                                            class="px-6 py-4 text-center whitespace-nowrap text-base-70"
                                        >
                                            <span
                                                class="line-clamp-2 [&_*]:inline [&_*]:px-1"
                                                >Dec 1, 2024</span
                                            >
                                        </td>
                                        <td
                                            class="px-6 py-4 text-center whitespace-nowrap text-base-70"
                                        >
                                            <span
                                                class="line-clamp-2 [&_*]:inline [&_*]:px-1"
                                                >Dec 1, 2024</span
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
