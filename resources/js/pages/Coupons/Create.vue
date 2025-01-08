<script setup lang="ts">
import Header from "@/components/Header.vue";
import Input from "@/components/Input.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import Layout from "@/layouts/Layout.vue";
import ToolTip from "@/components/ToolTip.vue";
import VSelect from "vue-select";
import HelpToolSvg from "@/svgs/HelpToolSvg.vue";
import VueDatePicker from "@vuepic/vue-datepicker";
import "@vuepic/vue-datepicker/dist/main.css";
import RadioToggle from "@/components/RadioToggle.vue";
import Button from "@/components/Button.vue";
import SelectField from "@/components/SelectField.vue";
import { onMounted } from "vue";
import "vue-select/dist/vue-select.css";
import { Coupon } from "@/services/Coupon/type";
import { ref } from "vue";
import { getCreateMeta } from "@/services/Coupon";

const coupon = ref<Coupon>(<Coupon>{
    value_type: "percentage",
});
const tours = ref([]);
const currency = ref("");

function createCoupon() {
    console.log(coupon.value);
}

const formatCode = (e: InputEvent): void => {
    const input = e.target as HTMLInputElement;
    if (input) {
        const formattedValue = input.value.toUpperCase().replace(/\s+/g, "");
        input.value = formattedValue;
        coupon.value.code = formattedValue;
    }
};

const getCreateMetaData = async () => {
    const response = await getCreateMeta();
    tours.value = response.data.tours;
    currency.value = response.data.currency;
};

onMounted(() => {
    getCreateMetaData();
});
</script>

<template>
    <Layout>
        <Header />
        <main>
            <AsideMenu />
            <section class="pl-[282px]">
                <div class="border-b border-base-20">
                    <div class="max-w-[1200px] p-8 bg-white mx-auto">
                        <h1 class="text-3xl">Add New Coupon</h1>
                    </div>
                </div>
                <div class="max-w-[1200px] p-8 bg-white mx-auto">
                    <form @submit.prevent="createCoupon">
                        <div class="border-b border-base-20 pb-8 mb-8">
                            <div class="flex flex-col tablet-md:flex-row gap-4">
                                <div
                                    class="basis-[200px] inline-flex items-center gap-1.5"
                                >
                                    <label
                                        class="flex items-center gap-[4px] text-sm font-semibold text-base-100"
                                        for="coupon_name"
                                    >
                                        Name
                                        <span
                                            class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                                        >
                                            <HelpToolSvg />
                                            <ToolTip
                                                class="!z-[99999]"
                                                :centerMode="true"
                                                :bottomMode="true"
                                            >
                                                Lorem ipsum dolor sit amet,
                                                consectetur adipiscing elit.
                                            </ToolTip>
                                        </span>
                                    </label>
                                </div>
                                <div class="flex-1">
                                    <Input
                                        id="coupon_name"
                                        class="w-full"
                                        placeholder="Coupon name"
                                        type="string"
                                        v-model="coupon.title"
                                    />
                                </div>
                            </div>
                            <div
                                class="flex flex-col mt-6 tablet-md:flex-row gap-4"
                            >
                                <div
                                    class="basis-[200px] inline-flex items-center gap-1.5"
                                >
                                    <label
                                        class="flex items-center gap-[4px] text-sm font-semibold text-base-100"
                                        for="coupon_code"
                                    >
                                        Code
                                        <span
                                            class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                                        >
                                            <HelpToolSvg />
                                            <ToolTip
                                                class="!z-[99999]"
                                                :centerMode="true"
                                                :bottomMode="true"
                                            >
                                                Lorem ipsum dolor sit amet,
                                                consectetur adipiscing elit.
                                                Vivamus hendrerit sagittis dui a
                                                tempor. Nam lacinia bibendum
                                                nisi, vitae auctor justo
                                                consectetur eget.
                                            </ToolTip>
                                        </span>
                                    </label>
                                </div>
                                <div class="flex-1">
                                    <Input
                                        id="coupon_code"
                                        class="w-full"
                                        placeholder="Code"
                                        type="string"
                                        v-model="coupon.code"
                                        @input.prevent="formatCode"
                                    />
                                </div>
                            </div>
                            <div
                                class="flex flex-col mt-6 tablet-md:flex-row gap-4"
                            >
                                <div
                                    class="basis-[200px] inline-flex items-center gap-1.5"
                                >
                                    <label
                                        class="flex items-center gap-[4px] text-sm font-semibold text-base-100"
                                        for="coupon_amount"
                                    >
                                        Amount
                                        <span
                                            class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                                        >
                                            <HelpToolSvg />
                                            <ToolTip
                                                class="!z-[99999]"
                                                :centerMode="true"
                                                :bottomMode="true"
                                            >
                                                Lorem ipsum dolor sit amet,
                                                consectetur adipiscing elit.
                                                Vivamus hendrerit sagittis dui a
                                                tempor. Nam lacinia bibendum
                                                nisi, vitae auctor justo
                                                consectetur eget.
                                            </ToolTip>
                                        </span>
                                    </label>
                                </div>
                                <div class="flex items-center gap-1.5">
                                    <div class="max-w-[200px] relative">
                                        <Input
                                            id="coupon_amount"
                                            class="w-full"
                                            placeholder="Amount"
                                            type="number"
                                            v-model="coupon.value"
                                        />
                                    </div>
                                    <SelectField
                                        :lists="[
                                            { value: 'percentage', label: '%' },
                                            { value: 'fixed', label: currency },
                                        ]"
                                        valueKey="value"
                                        nameKey="label"
                                        v-model="coupon.value_type"
                                        class="w-full max-w-[100px]"
                                    />
                                </div>
                            </div>
                            <div
                                class="flex flex-col mt-6 tablet-md:flex-row gap-4"
                            >
                                <div
                                    class="basis-[200px] inline-flex items-center gap-1.5"
                                >
                                    <label
                                        class="flex items-center gap-[4px] text-sm font-semibold text-base-100"
                                    >
                                        Required Tours
                                        <span
                                            class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                                        >
                                            <HelpToolSvg />
                                            <ToolTip
                                                class="!z-[99999]"
                                                :centerMode="true"
                                                :bottomMode="true"
                                            >
                                                Lorem ipsum dolor sit amet,
                                                consectetur adipiscing elit.
                                                Vivamus hendrerit sagittis dui a
                                                tempor. Nam lacinia bibendum
                                                nisi, vitae auctor justo
                                                consectetur eget.
                                            </ToolTip>
                                        </span>
                                    </label>
                                </div>
                                <div class="flex-1">
                                    <v-select
                                        :options="tours"
                                        :clearable="false"
                                        class="max-w-[512px] text-sm"
                                        placeholder="Select Tours"
                                        multiple
                                        v-model="coupon.required_tours"
                                        label="name"
                                        value="id"
                                    >
                                        <template #no-options>
                                            <span></span>
                                        </template>
                                    </v-select>
                                </div>
                            </div>
                            <div
                                class="flex flex-col mt-6 tablet-md:flex-row gap-4"
                            >
                                <div
                                    class="basis-[200px] inline-flex items-center gap-1.5"
                                >
                                    <label
                                        class="flex items-center gap-[4px] text-sm font-semibold text-base-100"
                                    >
                                        Excluded Tours
                                        <span
                                            class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                                        >
                                            <HelpToolSvg />
                                            <ToolTip
                                                class="!z-[99999]"
                                                :centerMode="true"
                                                :bottomMode="true"
                                            >
                                                Lorem ipsum dolor sit amet,
                                                consectetur adipiscing elit.
                                                Vivamus hendrerit sagittis dui a
                                                tempor. Nam lacinia bibendum
                                                nisi, vitae auctor justo
                                                consectetur eget.
                                            </ToolTip>
                                        </span>
                                    </label>
                                </div>
                                <div class="flex-1">
                                    <v-select
                                        :clearable="false"
                                        class="max-w-[512px] text-sm"
                                        placeholder="Select Tours"
                                        multiple
                                        v-model="coupon.excluded_tours"
                                        label="name"
                                        value="id"
                                        :options="tours"
                                    >
                                        <template #no-options>
                                            <span></span>
                                        </template>
                                    </v-select>
                                </div>
                            </div>
                            <div
                                class="flex flex-col mt-6 tablet-md:flex-row gap-4"
                            >
                                <div
                                    class="basis-[200px] inline-flex items-center gap-1.5"
                                >
                                    <label
                                        class="flex items-center gap-[4px] text-sm font-semibold text-base-100"
                                    >
                                        Start Date
                                        <span
                                            class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                                        >
                                            <HelpToolSvg />
                                            <ToolTip
                                                class="!z-[99999]"
                                                :centerMode="true"
                                                :bottomMode="true"
                                            >
                                                Lorem ipsum dolor sit amet,
                                                consectetur adipiscing elit.
                                                Vivamus hendrerit sagittis dui a
                                                tempor. Nam lacinia bibendum
                                                nisi, vitae auctor justo
                                                consectetur eget.
                                            </ToolTip>
                                        </span>
                                    </label>
                                </div>
                                <div class="flex items-center gap-1.5 flex-1">
                                    <vue-date-picker
                                        v-model="coupon.start_date"
                                        :min-date="new Date()"
                                        placeholder="Select starting date..."
                                        :enable-time-picker="false"
                                        class="w-full max-w-[320px] text-sm"
                                        format="yyyy-MM-dd"
                                    />
                                </div>
                            </div>
                            <div
                                class="flex flex-col mt-6 tablet-md:flex-row gap-4"
                            >
                                <div
                                    class="basis-[200px] inline-flex items-center gap-1.5"
                                >
                                    <label
                                        class="flex items-center gap-[4px] text-sm font-semibold text-base-100"
                                    >
                                        Expiration Date
                                        <span
                                            class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                                        >
                                            <HelpToolSvg />
                                            <ToolTip
                                                class="!z-[99999]"
                                                :centerMode="true"
                                                :bottomMode="true"
                                            >
                                                Lorem ipsum dolor sit amet,
                                                consectetur adipiscing elit.
                                                Vivamus hendrerit sagittis dui a
                                                tempor. Nam lacinia bibendum
                                                nisi, vitae auctor justo
                                                consectetur eget.
                                            </ToolTip>
                                        </span>
                                    </label>
                                </div>
                                <div class="flex items-center gap-1.5 flex-1">
                                    <vue-date-picker
                                        v-model="coupon.end_date"
                                        :min-date="new Date()"
                                        placeholder="Select starting date..."
                                        :enable-time-picker="false"
                                        class="w-full max-w-[320px] text-sm"
                                        format="yyyy-MM-dd"
                                    />
                                </div>
                            </div>
                            <div
                                class="flex flex-col mt-6 tablet-md:flex-row gap-4"
                            >
                                <div
                                    class="basis-[200px] inline-flex items-center gap-1.5"
                                >
                                    <label
                                        class="flex items-center gap-[4px] text-sm font-semibold text-base-100"
                                        for="coupon_max_amount"
                                    >
                                        Maximum Amount
                                        <span
                                            class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                                        >
                                            <HelpToolSvg />
                                            <ToolTip
                                                class="!z-[99999]"
                                                :centerMode="true"
                                                :bottomMode="true"
                                            >
                                                Lorem ipsum dolor sit amet,
                                                consectetur adipiscing elit.
                                                Vivamus hendrerit sagittis dui a
                                                tempor. Nam lacinia bibendum
                                                nisi, vitae auctor justo
                                                consectetur eget.
                                            </ToolTip>
                                        </span>
                                    </label>
                                </div>
                                <div class="max-w-[200px]">
                                    <Input
                                        id="coupon_max_amount"
                                        class="w-full"
                                        type="number"
                                    />
                                </div>
                            </div>
                            <div
                                class="flex flex-col mt-6 tablet-md:flex-row gap-4"
                            >
                                <div
                                    class="basis-[200px] inline-flex items-center gap-1.5"
                                >
                                    <label
                                        class="flex items-center gap-[4px] text-sm font-semibold text-base-100"
                                        for="coupon_max_uses"
                                    >
                                        Add Max Uses
                                        <span
                                            class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                                        >
                                            <HelpToolSvg />
                                            <ToolTip
                                                class="!z-[99999]"
                                                :centerMode="true"
                                                :bottomMode="true"
                                            >
                                                Lorem ipsum dolor sit amet,
                                                consectetur adipiscing elit.
                                                Vivamus hendrerit sagittis dui a
                                                tempor. Nam lacinia bibendum
                                                nisi, vitae auctor justo
                                                consectetur eget.
                                            </ToolTip>
                                        </span>
                                    </label>
                                </div>
                                <div class="max-w-[200px]">
                                    <Input
                                        id="coupon_max_uses"
                                        class="w-full"
                                        type="number"
                                        v-model="coupon.usage_limit"
                                    />
                                </div>
                            </div>
                            <div
                                class="flex flex-col mt-6 tablet-md:flex-row gap-4"
                            >
                                <div
                                    class="basis-[200px] inline-flex items-center gap-1.5"
                                >
                                    <label
                                        class="flex items-center gap-[4px] text-sm font-semibold text-base-100"
                                    >
                                        Status
                                        <span
                                            class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                                        >
                                            <HelpToolSvg />
                                            <ToolTip
                                                class="!z-[99999]"
                                                :centerMode="true"
                                                :bottomMode="true"
                                            >
                                                Lorem ipsum dolor sit amet,
                                                consectetur adipiscing elit.
                                                Vivamus hendrerit sagittis dui a
                                                tempor. Nam lacinia bibendum
                                                nisi, vitae auctor justo
                                                consectetur eget.
                                            </ToolTip>
                                        </span>
                                    </label>
                                </div>
                                <div
                                    class="max-w-[200px] flex items-center gap-8"
                                >
                                    <RadioToggle
                                        name="coupon_status"
                                        value="active"
                                        class="gap-3 font-semibold"
                                        label="Active"
                                        checked
                                        v-model="coupon.status"
                                    ></RadioToggle>
                                    <RadioToggle
                                        name="coupon_status"
                                        value="inactive"
                                        class="gap-3 font-semibold"
                                        label="Inactive"
                                        v-model="coupon.status"
                                    ></RadioToggle>
                                </div>
                            </div>
                        </div>
                        <Button button-type="submit" class="py-3 px-6">
                            Save
                        </Button>
                    </form>
                </div>
            </section>
        </main>
    </Layout>
</template>
