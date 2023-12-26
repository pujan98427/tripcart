<script setup lang="ts">
import { onMounted, watch, computed, ref } from 'vue';
import HelpToolSvg from '@/svgs/HelpToolSvg.vue';
import Input from '@/components/Input.vue';
import Button from '@/components/Button.vue';
import RadioToggle from '@/components/RadioToggle.vue';
import SelectField from '@/components/SelectField.vue';
import SwitchToggle from '@/components/SwitchToggle.vue';
import sellingTypes from '@/config/sellingTypes.js';
import { useTripStore } from '@/store/useTripStore.js';
import { createToaster } from '@/toast';
import { storeToRefs } from 'pinia';
import { AxiosError, AxiosResponse } from 'axios';
import useLocalization from '@/composables/useLocalization';
import messages from '@/lang/tripPrice.json';
import { useDebounceFn } from '@vueuse/core';

const toast = createToaster();
const useTrip = useTripStore();
const { t } = useLocalization('en', messages);

const discountIndex = ref<number>(0);

/**
 * Pricing
 */

interface PricingInterface {
    label: string;
    sellingPrice: number;
    sellingType: string;
    crossedPrice?: number;
    minPax: number;
    maxPax?: number;
    groupDiscountEnabled: boolean;
}

interface DiscountInterface {
    min?: number;
    max?: number;
    amount: number;
}

const {
    pricing,
    discounts,
}: {
    pricing: Array<PricingInterface>;
    discounts: Array<DiscountInterface>;
} = storeToRefs(useTrip);

function populateAdultField(): void {
    pricing.value.push({
        label: 'Adult',
        sellingPrice: 0,
        sellingType: 'per_person',
        crossedPrice: null,
        minPax: 1,
        maxPax: 16,
        groupDiscountEnabled: false,
    });
    discounts.value.push([
        {
            min: 1,
            max: 16,
            amount: 0,
        },
    ]);
}

onMounted(populateAdultField);

const emits = defineEmits<{
    (event: 'saved', menu: string);
}>();

function savePricing(): void {
    useTrip
        .savePricing()
        .then((response: AxiosResponse) => {
            toast.success(response.data.message);
            emits('saved', 'DateSetting');
        })
        .catch((error: AxiosError) => {
            toast.error('Error while saving price');
        });
}

/**
 * Group discount
 */

function provisionDiscounts(): void {
    let maxPax = pricing.value[0].maxPax;
    let minPax = pricing.value[0].minPax;

    if (discounts.value[discountIndex.value].length) {
        discounts.value[discountIndex.value][0].min = minPax;
        discounts.value[discountIndex.value][
            discounts.value[discountIndex.value].length - 1
        ].max = maxPax;
        return;
    }
    discounts.value[discountIndex.value].push({
        min: minPax,
        max: maxPax,
        amount: pricing.value[0].sellingPrice,
    });
    return;
}

const discountDebounced = useDebounceFn(provisionDiscounts, 500);

watch(pricing.value, discountDebounced);

/**
 * when discount value changes
 */
function provisionDiscountsChange(): void {
    let maxPax = pricing.value[0].maxPax;
    let minPax = pricing.value[0].minPax;

    for (let i = 0; i <= discounts.value[0].length; i++) {
        console.log(i);
    }
}

const provisionDiscountsChangeDebounced = useDebounceFn(
    provisionDiscountsChange,
    500,
);

watch(discounts.value, provisionDiscountsChange, { deep: true });
</script>
<template>
    <div class="">
        <div class="bg-white rounded-tl-2xl mt-2 p-8">
            <div class=" ">
                <h2 class="text-xl text-base-90 mb-4">{{ t('title') }}</h2>
                <div class="border-b border-base-20 mb-4"></div>
            </div>
            <div class="space-y-6" v-if="pricing.length">
                <!-- field -->
                <RadioToggle
                    class="gap-3"
                    v-model="pricing[0].label"
                    :value="pricing[0].label"
                >
                    {{ pricing[0].label }}
                </RadioToggle>
                <!-- field -->
                <div class="flex flex-col tablet-md:flex-row gap-4">
                    <div class="basis-[165px] inline-flex items-center gap-1.5">
                        <label
                            for="email_address"
                            class="text-sm font-semibold text-base-500"
                        >
                            Selling Price</label
                        >
                        <span class="inline-block text-base-50">
                            <HelpToolSvg />
                        </span>
                    </div>
                    <div class="flex items-center gap-1.5 flex-1">
                        <div class="w-full">
                            <Input
                                type="number"
                                placeholder="$ 250"
                                class="w-full"
                                min="1"
                                v-model="pricing[0].sellingPrice"
                            />
                        </div>
                        <div>
                            <SelectField
                                :lists="sellingTypes"
                                valueKey="slug"
                                nameKey="title"
                                class="w-full"
                                v-model="pricing[0].sellingType"
                            />
                        </div>
                    </div>
                </div>
                <!-- field -->
                <div class="flex flex-col tablet-md:flex-row gap-4">
                    <div class="basis-[165px] inline-flex items-center gap-1.5">
                        <label
                            for="email_address"
                            class="text-sm font-semibold text-base-500"
                        >
                            Crossed Price
                        </label>
                        <span class="inline-block text-base-50">
                            <HelpToolSvg />
                        </span>
                    </div>
                    <div class="flex-1">
                        <Input
                            type="number"
                            placeholder="$ 320"
                            class="w-full"
                            min="1"
                            v-model="pricing[0].crossedPrice"
                        />
                    </div>
                </div>
                <!-- field -->

                <div class="flex flex-col tablet-md:flex-row gap-4">
                    <div class="basis-[165px] inline-flex items-center gap-1.5">
                        <label
                            for="email_address"
                            class="text-sm font-semibold text-base-500"
                        >
                            Min Pax.</label
                        >
                        <span class="inline-block text-base-50">
                            <HelpToolSvg />
                        </span>
                    </div>
                    <div
                        class="flex items-center gap-4 tablet-md:gap-60 flex-1"
                    >
                        <div class="flex-1">
                            <Input
                                type="number"
                                placeholder="1"
                                class="w-full"
                                min="1"
                                v-model.number="pricing[0].minPax"
                            />
                        </div>
                        <div class="inline-flex items-center gap-1.5 flex-1">
                            <div class="flex items-center basis-[164px] w-full">
                                <label
                                    for="email_address"
                                    class="text-sm font-semibold text-base-500"
                                >
                                    Max Pax.</label
                                >
                                <span class="inline-block text-base-50">
                                    <HelpToolSvg />
                                </span>
                            </div>
                            <div class="flex-1">
                                <Input
                                    type="number"
                                    placeholder="20"
                                    class="w-full"
                                    min="1"
                                    v-model="pricing[0].maxPax"
                                />
                            </div>
                        </div>
                    </div>
                </div>
                <!-- field -->
                <div class="">
                    <div class="flex flex-col tablet-md:flex-row gap-4">
                        <div
                            class="basis-[165px] inline-flex items-center gap-1.5"
                        >
                            <label
                                for="email_address"
                                class="text-sm font-semibold text-base-500"
                            >
                                Group Discount</label
                            >
                            <span class="inline-block text-base-50">
                                <HelpToolSvg />
                            </span>
                        </div>
                        <div class="flex items-center gap-1.5 flex-1">
                            <SwitchToggle
                                v-model="pricing[0].groupDiscountEnabled"
                            />
                        </div>
                    </div>
                    <p class="mt-4 text-sm text-base-70">
                        Check this if you want to enable Group Discount. You can
                        add prices for the different groups.
                    </p>
                </div>
                <div
                    class="max-w-[527px] flex gap-5"
                    v-if="pricing[0].groupDiscountEnabled"
                >
                    <div class="">
                        <div class="inline-flex items-center gap-1.5 mb-1.5">
                            <label
                                for="email_address"
                                class="text-sm font-semibold text-base-500"
                                >Number of Person</label
                            >
                            <span class="inline-block text-base-50">
                                <HelpToolSvg />
                            </span>
                        </div>
                        <div
                            class="space-y-4"
                            v-if="discounts[discountIndex].length"
                        >
                            <div
                                class="flex items-center"
                                v-for="discount in discounts[discountIndex]"
                            >
                                <Input
                                    v-model="discount.min"
                                    type="number"
                                    min="0"
                                />
                                <span class="text-black inline-block mx-3">
                                    -
                                </span>
                                <Input
                                    v-model="discount.max"
                                    type="number"
                                    min="0"
                                />
                            </div>
                        </div>
                    </div>
                    <div class="">
                        <div class="inline-flex items-center gap-1.5 mb-1.5">
                            <label
                                for="email_address"
                                class="text-sm font-semibold text-base-500"
                                >Price/person</label
                            >
                            <span class="inline-block text-base-50">
                                <HelpToolSvg />
                            </span>
                        </div>
                        <div
                            class="space-y-4"
                            v-if="discounts[discountIndex].length"
                        >
                            <div
                                class="flex items-center"
                                v-for="discount in discounts[0]"
                            >
                                <Input
                                    v-model="discount.amount"
                                    type="number"
                                    min="0"
                                />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="border-b border-base-20 mt-6"></div>
            <Button classes="py-[7px] px-6 mt-8" @button-clicked="savePricing">
                Save & Continue
            </Button>
        </div>
    </div>
</template>
