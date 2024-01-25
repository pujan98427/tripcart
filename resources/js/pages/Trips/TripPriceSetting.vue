<script setup lang="ts">
import { onMounted, ref } from 'vue';
import Input from '@/components/Input.vue';
import Button from '@/components/Button.vue';
import SelectField from '@/components/SelectField.vue';
import SwitchToggle from '@/components/SwitchToggle.vue';
import sellingTypes from '@/config/sellingTypes.js';
import HelpToolSvg from '@/svgs/HelpToolSvg.vue';
import ToolTip from '@/components/ToolTip.vue';
import ButtonOutline from '@/components/ButtonOutline.vue';
import HorizontalDotSvg from '@/svgs/HorizontalDotSvg.vue';
import { useTripStore } from '@/store/useTripStore.js';
import { createToaster } from '@/toast';
import { storeToRefs } from 'pinia';
import axios, { AxiosError, AxiosResponse } from 'axios';
import useLocalization from '@/composables/useLocalization';
import messages from '@/lang/tripPrice.json';
import ValidationError from '@/components/ValidationError.vue';
import ThePeekGroupDiscountModal from '@/pages/Trips/components/ThePeekGroupDiscountModal.vue';

const toast = createToaster();
const useTrip = useTripStore();
const { t } = useLocalization('en', messages);

/**
 * Price category
 */
interface PriceCategoryInterface {
    name: string;
    slug: string;
}

/**
 * Pricing
 */

interface DiscountInterface {
    min?: number;
    max?: number;
    amount: number;
}

interface PricingInterface {
    label: string;
    sellingPrice: number;
    sellingType: string;
    crossedPrice?: number;
    minPax: number;
    maxPax?: number;
    groupDiscountEnabled: boolean;
    discounts: Array<DiscountInterface>;
}

interface PriceErrorInterface {
    label?: string[];
    sellingPrice?: string[];
    sellingType?: string[];
    crossedPrice?: string[];
    minPax?: string[];
    maxPax?: string[];
    groupDiscountEnabled?: string[];
    discounts?: Array<{
        min?: Array<string>;
        max?: Array<string>;
        amount?: Array<string>;
    }>;
}

const priceError = ref<PriceErrorInterface>({});

const {
    pricing,
    priceCategories,
}: {
    pricing: Array<PricingInterface>;
    priceCategories: Array<PriceCategoryInterface>;
} = storeToRefs(useTrip);

function populatePriceAndDiscount(): void {
    priceCategories.value.forEach((category) => {
        pricing.value.push({
            for: category.slug,
            sellingPrice: null,
            sellingType: 'per_person',
            crossedPrice: null,
            minPax: 1,
            maxPax: null,
            groupDiscountEnabled: false,
            discounts: [],
        });
    });
}

function fetchPriceCategory(): void {
    useTrip.fetchCategories();
    if (!pricing.value.length) {
        populatePriceAndDiscount();
    }
}

onMounted(fetchPriceCategory);

const emits = defineEmits<{
    (event: 'saved', menu: string);
}>();

function savePricing(): void {
    if (!useTrip.isTripSaved) {
        toast.warning('Please save the trip first');
        return;
    }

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

function updateDiscounts(
    pricingIndex: number | string,
    discountIndex: string | number,
): void {
    const currentMinValue = Number(
        pricing.value[pricingIndex].discounts[discountIndex].min,
    );
    const currentMaxValue = Number(
        pricing.value[pricingIndex].discounts[discountIndex].max,
    );

    if (currentMaxValue <= 0) {
        pricing.value[pricingIndex].discounts.length = discountIndex
            ? discountIndex
            : 1;
    }

    let priceMaxPax = Number(pricing.value[pricingIndex].maxPax);
    priceMaxPax = Number.isNaN(priceMaxPax) ? 0 : priceMaxPax;

    if (priceMaxPax !== 0) {
        if (priceMaxPax <= currentMaxValue) {
            pricing.value[pricingIndex].discounts[discountIndex].max =
                priceMaxPax;

            pricing.value[pricingIndex].discounts.length =
                Number(discountIndex) + 1;
            return;
        }
    }

    if (discountIndex === 0) {
        pricing.value[pricingIndex].discounts[discountIndex].min = 1;
        if (currentMaxValue < 2) {
            pricing.value[pricingIndex].discounts[discountIndex].max = 2;
        } else {
            if (pricing.value[pricingIndex].discounts.length === 1) {
                pricing.value[pricingIndex].discounts.push({
                    min: currentMaxValue + 1,
                    max: pricing.value[pricingIndex].maxPax ?? null,
                    amount: pricing.value[pricingIndex].sellingPrice,
                });
            } else {
                pricing.value[pricingIndex].discounts[discountIndex + 1].min =
                    currentMaxValue + 1;
            }
        }
        return;
    }

    if (currentMaxValue > currentMinValue) {
        if (
            pricing.value[pricingIndex].discounts.length - 1 ===
            discountIndex
        ) {
            pricing.value[pricingIndex].discounts.push({
                min: currentMaxValue + 1,
                max: pricing.value[pricingIndex].maxPax ?? null,
                amount: pricing.value[pricingIndex].sellingPrice,
            });
        } else {
            pricing.value[pricingIndex].discounts[discountIndex + 1].min =
                currentMaxValue + 1;
        }
    }
}

function populateDiscountField(pricingIndex: number | string): void {
    if (pricing.value[pricingIndex].discounts.length) {
        return;
    }
    pricing.value[pricingIndex].discounts.push({
        min: pricing.value[pricingIndex].minPax,
        max: pricing.value[pricingIndex].maxPax,
        amount: pricing.value[pricingIndex].sellingPrice,
    });
}

/**
 * Trip date group discount
 */

const toggleDiscountModal = ref<boolean>(false);
const discountData = ref([]);

function peekTripDateGroupDiscount(categoryIndex: string | number): void {
    toggleDiscountModal.value = true;
    discountData.value.length = 0;

    if (useTrip.dates.length < 1) {
        discountData.value = [];
    }

    useTrip.dates.forEach((date) => {
        if (date.pricing[categoryIndex].discounts.length) {
            discountData.value.push({
                type: 'date',
                value: date.startingDate,
            });
            discountData.value.push({
                type: 'table',
                value: date.pricing[categoryIndex].discounts,
            });
        }
    });
}
</script>

<template>
    <div class="">
        <div class="flex items-center justify-between ">

            <h2 class="text-xl text-base-90">{{ t('title') }}</h2>
            <div class="flex items-center justify-end gap-4 ">
                    <ButtonOutline classes="py-[6px] px-6 " >Draft</ButtonOutline>
                    <Button classes="py-[6px] px-6 " >Publish</Button>
                    <span class="text-base-50  border-l border-base-30 pl-4">
                        <HorizontalDotSvg />
                    </span>
            </div> 
        </div>
        <div class="border-b border-base-20 my-4"></div>
        <div class="space-y-6" v-if="pricing.length">
            <!-- field -->
            <template v-if="priceCategories.length">
                <div
                    class="flex items-start gap-4 flex-1"
                    v-for="(category, index) in priceCategories"
                    :key="category.slug"
                >
                    <div class="flex-1">
                        <div
                            class="border-b border-base-20 my-4"
                            v-if="index !== 0"
                        ></div>
                        <h2>{{ category.name }}</h2>
                        <div class="mt-6 space-y-6">
                            <div>
                                <div
                                    class="flex flex-col tablet-md:flex-row gap-4"
                                >
                                    <div
                                        class="basis-[248px] inline-flex items-center gap-1.5"
                                    >
                                        <label
                                            for="email_address"
                                            class="text-sm font-semibold text-base-100"
                                        >
                                            {{ t('selling_price') }}</label
                                        >
                                    </div>
                                    <div
                                        class="flex items-center gap-1.5 flex-1"
                                    >
                                        <div class="w-full">
                                            <Input
                                                type="number"
                                                placeholder="$ 250"
                                                class="w-full"
                                                min="1"
                                                v-model.number="
                                                    pricing[index].sellingPrice
                                                "
                                                v-optimistic
                                            />
                                        </div>
                                        <div>
                                            <SelectField
                                                :lists="sellingTypes"
                                                valueKey="slug"
                                                nameKey="title"
                                                class="w-full"
                                                v-model="
                                                    pricing[index].sellingType
                                                "
                                            />
                                        </div>
                                    </div>
                                </div>
                                <ValidationError :errors="[]" />
                            </div>
                            <!-- field -->
                            <div class="flex flex-col tablet-md:flex-row gap-4">
                                <div
                                    class="basis-[248px] inline-flex items-center gap-1.5"
                                >
                                    <label
                                        for="email_address"
                                        class="text-sm font-semibold text-base-100"
                                    >
                                        {{ t('crossed_price') }}
                                    </label>
                                </div>
                                <div class="flex-1">
                                    <Input
                                        type="number"
                                        placeholder="$ 320"
                                        class="w-full"
                                        min="1"
                                        v-model="pricing[index].crossedPrice"
                                        v-optimistic
                                    />
                                </div>
                            </div>
                            <!-- field -->

                            <div class="flex flex-col tablet-md:flex-row gap-4">
                                <div
                                    class="basis-[248px] inline-flex items-center gap-1.5"
                                >
                                    <label
                                        for="email_address"
                                        class="text-sm font-semibold text-base-100"
                                    >
                                        {{ t('min_pax') }}</label
                                    >
                                </div>
                                <div
                                    class="flex items-center gap-4 tablet-md:gap-20 flex-1"
                                >
                                    <div class="w-full max-w-[294px]">
                                        <Input
                                            type="number"
                                            placeholder="1"
                                            class="w-full"
                                            min="1"
                                            v-model.number="
                                                pricing[index].minPax
                                            "
                                            v-optimistic
                                        />
                                    </div>
                                    <div
                                        class="inline-flex items-center gap-1.5 flex-1"
                                    >
                                        <div
                                            class="flex items-center basis-[164px] w-full"
                                        >
                                            <label
                                                for="email_address"
                                                class="text-sm font-semibold text-base-100"
                                            >
                                                {{ t('max_pax') }}</label
                                            >
                                        </div>
                                        <div class="flex-1">
                                            <Input
                                                type="number"
                                                placeholder="Unlimited"
                                                class="w-full"
                                                min="1"
                                                v-model="pricing[index].maxPax"
                                            />
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- field -->
                            <div>
                                <div
                                    class="flex flex-col tablet-md:flex-row gap-4"
                                >
                                    <div
                                        class="basis-[248px] inline-flex items-center gap-1.5"
                                    >
                                        <label
                                            for="email_address"
                                            class="text-sm font-semibold text-base-100"
                                        >
                                            {{ t('group_discount') }}</label
                                        >
                                        <span
                                            class="inline-block text-base-50 hoverElement relative cursor-pointer"
                                        >
                                            <HelpToolSvg />
                                            <ToolTip>{{
                                                t('group_discount_info')
                                            }}</ToolTip>
                                        </span>
                                    </div>
                                    <div
                                        class="flex items-center gap-1.5 flex-1"
                                    >
                                        <SwitchToggle
                                            v-model="
                                                pricing[index]
                                                    .groupDiscountEnabled
                                            "
                                            @update:model-value="
                                                populateDiscountField(index)
                                            "
                                        />
                                    </div>
                                </div>
                            </div>
                            <div v-if="pricing[index].groupDiscountEnabled">
                                <div class="border-b border-base-20 my-4"></div>
                                <p class="mt-4 text-sm text-base-70">
                                    <span
                                        class="text-primary-100 underline underline-offset-2 cursor-pointer"
                                        @click="
                                            peekTripDateGroupDiscount(index)
                                        "
                                        >Click here</span
                                    >
                                    to see group discount for selling price -
                                    {{ pricing[index].sellingPrice ?? 0 }}
                                </p>
                                <div class="max-w-[527px] flex gap-5 mt-6">
                                    <div class="">
                                        <div
                                            class="inline-flex items-center gap-1.5 mb-1.5"
                                        >
                                            <label
                                                for="email_address"
                                                class="text-sm font-semibold text-base-100"
                                                >{{ t('no_of_person') }}</label
                                            >
                                        </div>
                                        <div class="space-y-4">
                                            <div
                                                class="flex items-center"
                                                v-for="(
                                                    discount, discountIndex
                                                ) in pricing[index].discounts"
                                            >
                                                <Input
                                                    v-model="discount.min"
                                                    type="number"
                                                    min="0"
                                                    readonly
                                                />
                                                <span
                                                    class="text-black inline-block mx-3"
                                                >
                                                    -
                                                </span>
                                                <Input
                                                    v-model="discount.max"
                                                    type="number"
                                                    min="0"
                                                    placeholder="Unlimited"
                                                    @update:model-value="
                                                        updateDiscounts(
                                                            index,
                                                            discountIndex,
                                                        )
                                                    "
                                                />
                                            </div>
                                        </div>
                                    </div>
                                    <div class="">
                                        <div
                                            class="inline-flex items-center gap-1.5 mb-1.5"
                                        >
                                            <label
                                                for="email_address"
                                                class="text-sm font-semibold text-base-100"
                                                >{{ t('price_person') }}</label
                                            >
                                        </div>
                                        <div class="space-y-4">
                                            <div
                                                class="flex items-center"
                                                v-for="discount in pricing[
                                                    index
                                                ].discounts"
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
                        </div>
                    </div>
                </div>
            </template>
        </div>
        <div class="border-b border-base-20 mt-6"></div>
        <Button classes="py-[7px] px-6 mt-8" @button-clicked="savePricing">
            {{ t('save') }}
        </Button>
        <the-peek-group-discount-modal
            @close="toggleDiscountModal = false"
            :structure="discountData"
            :toggle="toggleDiscountModal"
        >
        </the-peek-group-discount-modal>
    </div>
</template>
