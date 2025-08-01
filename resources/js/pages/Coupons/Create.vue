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
import { getCoupon, getCreateMeta, saveCoupon } from "@/services/Coupon";
import ValidationError from "@/components/ValidationError.vue";
import SpinnerSvg1 from "@/svgs/SpinnerSvg1.vue";
import ArrowLeftSvg from "@/svgs/ArrowLeftSvg.vue";
import SwitchToggle from "@/components/SwitchToggle.vue";
import { createToaster } from "@/toast";
import { useRoute, useRouter } from "vue-router";
import { onBeforeMount } from "vue";


const coupon = ref<Coupon>(<Coupon>{
    value_type: "percentage",
    status: "active",
});
const tours = ref([]);
const currency = ref("");
const submitting = ref(false);
const toast = createToaster();

const router = useRouter();
const route = useRoute();

const createCoupon = async () => {
    try {
        submitting.value = true;
        const response = await saveCoupon(coupon.value);
        if (response?.data?.status == "success") {
            coupon.value = <Coupon>response.data.data;
            toast.success(response?.data?.message);
            await router.push({
                name: "edit-coupon",
                params: { id: response.data.data.id },
            });
            validationErrors.value = {};
        } else {
            toast.error(response?.data?.message);
        }
    } catch (error) {
        toast.error(error.response?.data?.message);
        validationErrors.value = error.response?.data?.errors || {};
    } finally {
        submitting.value = false;
    }
};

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

interface ValidationErrorsInterface {
    title: Array<string>;
    code: Array<string>;
    end_date: Array<string>;
    start_date: Array<string>;
    usage_limit: Array<string>;
    value: Array<string>;
}
const validationErrors = ref<ValidationErrorsInterface>({
    title: [],
    code: [],
    end_date: [],
    start_date: [],
    usage_limit: [],
    value: [],
});

onMounted(() => {
    getCreateMetaData();
});

onBeforeMount(async () => {
    if (route.params.id) {
        const response = await getCoupon(route.params.id);
        coupon.value = response.data.data;
    }
});
</script>

<template>
    <Layout>
        <Header />
        <main>
            <AsideMenu />
            <section class="pl-[282px]">
                <div class="border-b border-base-20">
                    <div class="max-w-[1139px] px-8 py-6 bg-white mx-auto">
                        <div class="flex items-center">
                            <router-link
                                :to="{ name: 'coupons' }"
                                class="hover:text-primary-100 border-r border-base-30 mr-4 pr-4"
                            >
                                <ArrowLeftSvg />
                            </router-link>
                            <h1 class="text-3xl">
                                {{ coupon.id ? "Update" : "Add New" }} Coupon
                            </h1>
                        </div>
                    </div>
                </div>
                <div class="max-w-[1139px] pl-8 pr-16 laptop-md:pr-[80px] py-6 bg-white mx-auto">
                    <form @submit.prevent="createCoupon">
                        <div
                            class="border-b border-base-20 pb-6 mb-8 space-y-6"
                        >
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
                                                Set a name for the coupon. This
                                                is different from the unique
                                                coupon code.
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
                                    <ValidationError
                                        :errors="validationErrors.title"
                                    />
                                </div>
                            </div>
                            <div class="flex flex-col tablet-md:flex-row gap-4">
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
                                                The unique code that customers
                                                need to redeem the coupon (e.g.,
                                                "SAVE20").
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
                                    <ValidationError
                                        :errors="validationErrors.code"
                                    />
                                </div>
                            </div>
                            <div>
                                <div class="flex flex-col tablet-md:flex-row gap-4">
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
                                                Set the discount amount the
                                                coupon will provide. (e.g.:
                                                “10%” or “$10”)
                                            </ToolTip>
                                        </span>
                                        </label>
                                    </div>
                                    <div class="">
                                        <div class="relative max-w-[200px] relative flex items-center gap-1.5">
                                            <div class="">
                                                <Input
                                                    id="coupon_amount"
                                                    class="w-full pr-20"
                                                    placeholder="Amount"
                                                    type="number"
                                                    v-model="coupon.value"
                                                />
                                            </div>
                                            <div
                                                class="absolute right-1 top-1/2 transform -translate-y-1/2 z-10"
                                            >
                                                <SelectField
                                                    :lists="[
                                                {
                                                    value: 'percentage',
                                                    label: '%',
                                                },
                                                {
                                                    value: 'fixed',
                                                    label: currency,
                                                },
                                            ]"
                                                    valueKey="value"
                                                    nameKey="label"
                                                    v-model="coupon.value_type"
                                                    class="w-fit min-w-[64px]"
                                                    buttonClass="rounded-sm bg-[#eff1f5] text-base font-medium text-base-100 py-[6px] pl-3 pr-7 h-fit"
                                                    listClass="!w-fit"
                                                />
                                            </div>
                                        </div>
                                        <ValidationError
                                            :errors="validationErrors.value"
                                        />
                                    </div>

                                </div>
                            </div>

                            <div class="flex flex-col tablet-md:flex-row gap-4">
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
                                                The coupon is only valid for
                                                tours selected here. If no tours
                                                are selected, they are valid for
                                                all tours.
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
                                        v-model="coupon.required_trips"
                                        label="name"
                                        value="id"
                                        :reduce="(item) => item.id"
                                    >
                                        <template #no-options>
                                            <span></span>
                                        </template>
                                    </v-select>
                                </div>
                            </div>
                            <div class="flex flex-col tablet-md:flex-row gap-4">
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
                                                The coupon is not valid for the
                                                tours listed here but remains
                                                valid for all other tours.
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
                                        v-model="coupon.excluded_trips"
                                        label="name"
                                        value="id"
                                        :options="tours"
                                        :reduce="(item) => item.id"
                                    >
                                        <template #no-options>
                                            <span></span>
                                        </template>
                                    </v-select>
                                </div>
                            </div>

                            <div class="flex flex-col tablet-md:flex-row gap-4">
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
                                                Set the date for when the coupon
                                                starts being valid.
                                            </ToolTip>
                                        </span>
                                    </label>
                                </div>
                                <div>
                                    <div class="flex items-center gap-1.5 flex-1">
                                        <vue-date-picker
                                            v-model="coupon.start_date"
                                            :min-date="new Date()"
                                            placeholder="Select Date"
                                            :enable-time-picker="false"
                                            class="w-full max-w-[320px] text-sm"
                                            format="MMM d, yyyy"
                                        />

                                    </div>
                                    <ValidationError
                                        :errors="validationErrors.start_date"
                                    />
                                </div>


                            </div>
                            <div class="flex flex-col tablet-md:flex-row gap-4">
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
                                                Set the date for when the coupon
                                                expires.
                                            </ToolTip>
                                        </span>
                                    </label>
                                </div>
                                <div class="flex items-center gap-1.5 flex-1">
                                    <vue-date-picker
                                        v-model="coupon.end_date"
                                        :min-date="new Date()"
                                        placeholder="Select Date"
                                        :enable-time-picker="false"
                                        class="w-full max-w-[320px] text-sm"
                                        format="MMM d, yyyy"
                                    />
                                    <ValidationError
                                        :errors="validationErrors.end_date"
                                    />
                                </div>
                            </div>
                            <div class="flex flex-col tablet-md:flex-row gap-4">
                                <div
                                    class="basis-[200px] inline-flex items-center gap-1.5"
                                >
                                    <label
                                        class="flex items-center gap-[4px] text-sm font-semibold text-base-100"
                                        for="coupon_min_amount"
                                    >
                                        Minimum Amount
                                        <span
                                            class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                                        >
                                            <HelpToolSvg />
                                            <ToolTip
                                                class="!z-[99999]"
                                                :centerMode="true"
                                                :bottomMode="true"
                                            >
                                                Set the minimum purchase amount
                                                required to use the coupon.
                                            </ToolTip>
                                        </span>
                                    </label>
                                </div>
                                <div class="max-w-[200px]">
                                    <Input
                                        id="coupon_min_amount"
                                        class="w-full"
                                        type="number"
                                        v-model="coupon.min_amount"
                                    />
                                </div>
                            </div>
                            <div class="flex flex-col tablet-md:flex-row gap-4">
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
                                                Set the number of times the
                                                coupon can be used.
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
                            <div class="flex flex-col tablet-md:flex-row gap-4">
                                <div
                                    class="basis-[200px] inline-flex items-center gap-1.5"
                                >
                                    <label
                                        class="flex items-center gap-[4px] text-sm font-semibold text-base-100"
                                        for="coupon_max_uses"
                                    >
                                        Limit Once Per Customer
                                        <span
                                            class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                                        >
                                            <HelpToolSvg />
                                            <ToolTip
                                                class="!z-[99999]"
                                                :centerMode="true"
                                                :bottomMode="true"
                                            >
                                                Set the number of times the
                                                coupon can be used.
                                            </ToolTip>
                                        </span>
                                    </label>
                                </div>
                                <div class="max-w-[200px] flex items-center">
                                    <SwitchToggle
                                        v-model="coupon.one_time_use"
                                    />
                                </div>
                            </div>
                            <div class="flex flex-col tablet-md:flex-row gap-4">
                                <div
                                    class="basis-[200px] inline-flex items-center gap-1.5"
                                >
                                    <label
                                        class="flex items-center gap-[4px] text-sm font-semibold text-base-100"
                                    >
                                        Status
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
                        <Button button-type="submit" class="inline-flex">
                            <SpinnerSvg1
                                v-if="submitting"
                                class="mr-1 mt-0.5"
                            />
                            {{ coupon.id ? "Update" : "Save" }}
                        </Button>
                    </form>
                </div>
            </section>
        </main>
    </Layout>
</template>
