<script setup lang="ts">
import { onMounted, onUnmounted, ref, watch } from "vue";
import Input from "@/components/Input.vue";
import Button from "@/components/Button.vue";
import SelectField from "@/components/SelectField.vue";
import SwitchToggle from "@/components/SwitchToggle.vue";
import sellingTypes from "@/config/sellingTypes.js";
import HelpToolSvg from "@/svgs/HelpToolSvg.vue";
import ToolTip from "@/components/ToolTip.vue";
import Subdued from "@/components/Subdued.vue";
import { useTripStore } from "@/store/useTripStore.js";
import { createToaster } from "@/toast";
import { storeToRefs } from "pinia";
import { AxiosError, AxiosResponse } from "axios";
import useLocalization from "@/composables/useLocalization";
import messages from "@/lang/tripPrice.json";
import ValidationError from "@/components/ValidationError.vue";
import TheDerivedGroupDiscount from "@/pages/Trips/components/TheDerivedGroupDiscount.vue";
import { useRoute, useRouter } from "vue-router";
import { useAuthStore } from "@/store/useAuthStore";
import {
    checkTripExists,
    getCurrency,
    getTripPriceCategory,
} from "@/services/trip";
import { useEventBus } from "@/eventBus";
import RadioToggle from "@/components/RadioToggle.vue";
import { useAccountStore } from "@/store/account.store";
import { getDepositAmount } from "@/services/trip";
import PaymentUpgradeAlert from "@/components/PaymentUpgradeAlert.vue";
import AddSvg from "@/svgs/AddSvg.vue";
import ButtonOutline from "@/components/ButtonOutline.vue";
import { getFeature } from "@/services/features";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import TripDepositAmout from "./TripDepositAmout.vue";
import { usePackageStore } from "@/store/usePackageStore.js";

const toast = createToaster();
const packageStore = usePackageStore();
const useTrip = useTripStore();
const { generalTrip, tripCheckerStack } = storeToRefs(useTrip);
const { t } = useLocalization("en", messages);
const location = useRoute();
const router = useRouter();
const useAuth = useAuthStore();
const { emitEvent, onEvent, offEvent } = useEventBus();

/**
 * Pricing
 */

interface DiscountInterface {
    min?: number;
    max?: number;
    amount: number;
}

interface GroupSizeDiscountInterface {
    group_name?: string;
    group_size?: number;
    amount: number;
}

interface PricingInterface {
    name: string;
    for: string;
    sellingPrice?: number;
    sellingType: "per_person" | "per_group";
    crossedPrice?: number;
    minPax: number;
    maxPax?: number;
    groupDiscountType?: "group_range_discount" | "group_size_discount";
    groupDiscountEnabled: boolean;
    discounts: Array<DiscountInterface>;
    groupSizeDiscounts: Array<GroupSizeDiscountInterface>;
}

interface PriceErrorInterface {
    label?: string[];
    sellingPrice?: string[];
    sellingType?: string[];
    crossedPrice?: string[];
    minPax?: string[];
    maxPax?: string[];
    groupDiscountType?: string[];
    groupDiscountEnabled?: string[];
    discounts?: Array<{
        min?: Array<string>;
        max?: Array<string>;
        amount?: Array<string>;
    }>;
    groupSizeDiscounts?: Array<{
        group_name?: Array<string>;
        group_size?: Array<string>;
        amount?: Array<string>;
    }>;
    deposit_value?: Array<string>;
}

const priceError = ref<PriceErrorInterface>({});

const {
    pricing,
    dates,
    depositType,
    depositValue,
}: {
    pricing: Array<PricingInterface>;
} = storeToRefs(useTrip);

const getCurrencies = async () => {
    try {
        const response = await getCurrency();
        let currencies = response.data;

        if (useAuth.user.currency != null) {
            currencies.map((data) => {
                if (data.symbol === useAuth.user.currency) {
                    packageStore.currency =
                        data.code.toUpperCase() + " " + data.symbol;
                }
            });
        }
    } catch (error) {
        console.log(error);
    }
};
const checkIfTripExists = async (slug = "") => {
    try {
        const response = await checkTripExists(slug);
        if (response.status === 200) {
            await router.push({
                name: "trips-edit",
                params: {
                    slug: generalTrip.value.slug,
                },
            });
        }
    } catch (error) {
        console.log(error);
    }
};
function populatePriceAndDiscount(): void {
    useTrip.priceCategories.forEach((category) => {
        pricing.value.push({
            name: category.name,
            for: category.slug,
            sellingPrice: null,
            sellingType: "per_person",
            crossedPrice: null,
            minPax: 1,
            maxPax: null,
            groupDiscountType: "group_range_discount",
            groupDiscountEnabled: false,
            discounts: [],
            groupSizeDiscounts: [],
        });
    });
}

async function fetchPriceCategory(): void {
    try {
        const response = await getTripPriceCategory(useTrip.getOldSlug);
        pricing.value = response.data.data;

        // removing the index of pricing categories which are not active
        pricing.value = pricing.value.filter(
            (obj) => Object.keys(obj).length > 0,
        );

        // To add empty fields in of the active categories which may have been added or made active after creating specific tour pricing.value

        let pricingSlugs = [];
        pricing.value.forEach((price) => {
            pricingSlugs.push(price.for);
        });
        useTrip.priceCategories.map((category) => {
            if (!pricingSlugs.includes(category.slug)) {
                pricing.value.push({
                    name: category.name,
                    for: category.slug,
                    sellingPrice: null,
                    sellingType: "per_person",
                    crossedPrice: null,
                    minPax: 1,
                    maxPax: null,
                    groupDiscountType: "group_range_discount",
                    groupDiscountEnabled: false,
                    discounts: [],
                    groupSizeDiscounts: [],
                });
            }
        });
        if (pricing.value.length < 1) {
            populatePriceAndDiscount();
        }
    } catch (error) {
        toast.error("Unable to load the prices");
    }
}

function fetchPriceCategoryAndCheckIfItIsEditPage(): void {
    useTrip.fetchCategories();
    if (location.name === "trips-edit") {
        fetchPriceCategory();
        return;
    }
    if (!pricing.value.length) {
        populatePriceAndDiscount();
    }
}

const fetchDepositAmount = async () => {
    try {
        const response = await getDepositAmount(generalTrip.value.slug);
        depositType.value = response.data.data.deposit_type;
        depositValue.value = response.data.data.deposit_value;
        packageStore.globalDepositValue = response.data.data.global_deposit_value;
        packageStore.setOldDepositData(depositType.value, depositValue.value);
    } catch (error) {
        console.log(error);
    }
};

const oldDepositData = {
    type: "",
    value: "",
};
const setOldDepositData = (type, value) => {
    oldDepositData.value = {
        type: type,
        value: value,
    };
};
watch(
    () => depositType.value,
    (newValue) => {
        if (newValue === oldDepositData.value.type) {
            depositValue.value = oldDepositData.value.value;
        } else {
            depositValue.value = "";
        }
    },
);

const store = useAccountStore();

async function getFeatures() {
    try {
        const response = await getFeature();
        packageStore.groupSizeDiscountEnabled =
            response.data.is_feature_enabled.group_size;
    } catch (error) {
        console.log(error);
    }
}

onMounted(async () => {
    await store.dispatchGetAgencyProfile();
    fetchPriceCategoryAndCheckIfItIsEditPage();
    await packageStore.fetchCurrency(useAuth.user.currency);
    await packageStore.fetchFeatures();
    onEvent("tripChangeEventHandler", (data) => {
        if (data.component == "TripPriceSetting") {
            savePricing({ ...data, is_toster: true });
        }
    });

    await packageStore.fetchDepositAmount(generalTrip.value.slug);
});

onUnmounted(() => {
    offEvent("tripChangeEventHandler");
    if (!tripCheckerStack.value.is_back) {
        savePricing({ is_toster: false });
    }
    useTrip.$resetLoading();
});

const emits = defineEmits<{
    (event: "saved", menu: string);
}>();

function savePricing(payload: any): void {
    let showToast = true;
    let is_published = tripCheckerStack.value.is_published;
    let is_updated = false;
    let isCatchError = false;
    if (typeof payload == "object") {
        const objectKeys = Object.keys(payload);
        showToast = objectKeys.includes("is_toster") ? payload.is_toster : true;
        is_published = objectKeys.includes("is_published")
            ? payload.is_published
            : is_published;
        is_updated = objectKeys.includes("is_updated")
            ? payload.is_updated
            : is_updated;
    }

    useTrip
        .savePricing()
        .then((response: AxiosResponse) => {
            if (!is_updated) {
                checkIfTripExists(generalTrip.value.slug);
            }
            priceError.value = [] as PriceErrorInterface;
            oldDepositData.value = {
                type: depositType.value,
                value: depositValue.value,
            };
        })
        .catch((error: AxiosError) => {
            isCatchError = true;
            priceError.value = error.response?.data?.errors;
            toast.error("Error while saving price");
        })
        .finally(() => {
            useTrip.$resetLoading();
            if (showToast && !isCatchError) {
                emitEvent("tripSavedEventHandler");
            }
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
    validateGroupDiscount(pricingIndex, discountIndex);
}
function validateGroupDiscount(
    pricingIndex: number | string,
    discountIndex: string | number,
): void {
    const priceElement = { ...pricing.value[pricingIndex] };
    const discountElement = priceElement.discounts[discountIndex];
    const sellingPrice = parseFloat(priceElement.sellingPrice);
    if (
        (discountElement.max == "" || discountElement.max == null) &&
        (discountElement.amount == "" || discountElement.amount == null)
    ) {
        pricing.value[pricingIndex].discounts.splice(discountIndex, 1);
        return;
    }
    if (parseFloat(discountElement.amount) > sellingPrice) {
        pricing.value[pricingIndex].discounts[discountIndex].amount =
            sellingPrice;
    }
}

// add a row to group discounts array if it is empty and group discount is enabled
function populateDiscountField(pricingIndex: number): void {
    if (pricing.value[pricingIndex].discounts.length == 0) {
        pricing.value[pricingIndex].discounts.push({
            min: pricing.value[pricingIndex].minPax,
            max: pricing.value[pricingIndex].maxPax,
            amount: pricing.value[pricingIndex].sellingPrice,
        });
    }

    if (
        pricing.value[pricingIndex].groupSizeDiscounts.length == 0 &&
        packageStore.groupSizeDiscountEnabled
    ) {
        pricing.value[pricingIndex].groupSizeDiscounts.push({
            group_name: "",
            group_size: 1,
            amount: pricing.value[pricingIndex].sellingPrice,
        });
    }
}

/*
 * Error Message
 */

function errorMessage(
    index: number | string,
    field: string,
): Array<string | null> {
    if (priceError.value[`pricing.${index}.${field}`]) {
        return priceError.value[`pricing.${index}.${field}`];
    }
    return [];
}
const currentPackageCategory = ref(0);
</script>

<template>
    <div class="mt-6">
        <div class="space-y-6" v-if="pricing.length">
            <!-- field -->
            <template v-if="useTrip.priceCategories.length">
                <div class="border-b border-base-20">
                    <nav aria-label="Tabs" class="-mb-px flex space-x-5">
                        <button
                            v-for="(price, index) in pricing"
                            :key="`tab-${index}`"
                            @click.prevent="currentPackageCategory = index"
                            :class="[
                                currentPackageCategory == index
                                    ? 'border-primary-100 text-primary-100'
                                    : ' border-transparent hover:border-primary-100 hover:text-primary-100 text-base-80',
                                'inline-flex items-center border-b  px-1 pb-3 text-sm font-semibold',
                            ]"
                        >
                            {{ price.name }}
                        </button>
                    </nav>
                </div>
                <template v-for="(price, index) in pricing" :key="price.for">
                    <div
                        class="flex items-start gap-4 flex-1"
                        v-if="currentPackageCategory == index"
                    >
                        <div class="flex-1">
                            <div class="space-y-6">
                                <div>
                                    <div
                                        class="flex flex-col tablet-md:flex-row gap-4"
                                    >
                                        <div
                                            class="basis-[280px] inline-flex items-center gap-1.5"
                                        >
                                            <label
                                                for="email_address"
                                                class="text-sm font-semibold text-base-100"
                                            >
                                                {{ t("selling_price") }}

                                                <span
                                                    class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer ml-1"
                                                >
                                                    <HelpToolSvg />
                                                    <ToolTip
                                                        :centerMode="true"
                                                        class="!z-[99999]"
                                                        :bottomMode="true"
                                                        >Selling Price is the
                                                        discounted amount
                                                        charged at booking. It
                                                        is shown alongside the
                                                        Crossed Price to
                                                        highlight the savings.
                                                    </ToolTip>
                                                </span>
                                            </label>
                                        </div>
                                        <div class="flex-1">
                                            <div
                                                class="flex items-center gap-1.5 max-w-[320px] pl-1 rounded border border-base-30"
                                            >
                                                <span
                                                    v-if="currency.length > 0"
                                                    class="flex items-center text-base-100 whitespace-nowrap py-0.5 px-3 min-h-[36px] rounded-sm bg-base-20 text-[13px] font-medium"
                                                    >({{ currency }})</span
                                                >
                                                <Input
                                                    class="w-full border-transparent"
                                                    type="text"
                                                    min="1"
                                                    placeholder="250"
                                                    v-model="price.sellingPrice"
                                                    v-optimistic
                                                    v-numericOnly
                                                />
                                                <!-- <div>
                                                    <SelectField
                                                        :lists="sellingTypes"
                                                        valueKey="slug"
                                                        nameKey="title"
                                                        class="w-full"
                                                        v-model="
                                                            price.sellingType
                                                        "
                                                    />
                                                </div> -->
                                            </div>
                                            <ValidationError
                                                :errors="
                                                    errorMessage(
                                                        index,
                                                        'sellingPrice',
                                                    )
                                                "
                                            />
                                        </div>
                                    </div>
                                </div>
                                <!-- field -->
                                <div
                                    class="flex flex-col tablet-md:flex-row gap-4"
                                >
                                
                                    <div
                                        class="basis-[280px] inline-flex items-center gap-1.5"
                                    >
                                        <label
                                            for="email_address"
                                            class="text-sm font-semibold text-base-100"
                                        >
                                            {{ t("crossed_price") }}
                                            
                                            <span
                                                class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer mx-2"
                                            >
                                                <HelpToolSvg />
                                                <ToolTip
                                                    class=" "
                                                    :centerMode="true"
                                                    :bottomMode="true"
                                                    >Crossed Price is the
                                                    original price of tours.
                                                    This price is visually
                                                    crossed out to highlight the
                                                    discounted price. Make sure
                                                    that this is higher than the
                                                    Selling Price.</ToolTip
                                                >
                                            </span>
                                        </label>
                                    </div>
                                    <div class="flex-1">
                                        <div
                                                class="flex items-center gap-1.5 max-w-[320px] pl-1 rounded border border-base-30"
                                            >
                                                <span
                                                    v-if="currency.length > 0"
                                                    class="flex items-center text-base-100 whitespace-nowrap py-0.5 px-3 min-h-[36px] rounded-sm bg-base-20 text-[13px] font-medium"
                                                    >({{ currency }})</span
                                                >
                                                <Input
                                                    class="w-full border-transparent"
                                                    type="text"
                                                    min="1"
                                                    placeholder="320"
                                                    v-model="price.crossedPrice"
                                                    v-optimistic
                                                    v-numericOnly
                                                />
                                              
                                            </div>
                                  
                                        <ValidationError
                                            :errors="
                                                errorMessage(
                                                    index,
                                                    'crossedPrice',
                                                )
                                            "
                                        />
                                    </div>
                                </div>
                                <!-- field -->

                                <div
                                    class="flex flex-col tablet-md:flex-row gap-4"
                                >
                                    <div
                                        class="basis-[280px] inline-flex items-center gap-1.5"
                                    >
                                        <label
                                            for="email_address"
                                            class="text-sm font-semibold text-base-100"
                                        >
                                        Number of Pax. </label
                                        >
                                    </div>
                                    

                                    <div class="flex-1 flex items-center gap-4">
                                    <div class="">
                                        <label
                                            class="text-sm block font-medium text-base-100"
                                            for="package_type"
                                            >{{ t("min_pax") }}
                                        </label>
                                        <Input
                                        type="number"
                                                placeholder="1"
                                                class="max-w-[152px] mt-1.5"
                                                min="1"
                                                v-model.number="price.minPax"
                                                v-optimistic
                                                v-numericOnly
                                           
                                        />
                                    </div>
                                    <div class="">
                                        <label
                                            class="text-sm block font-medium text-base-100"
                                            for="package_type"
                                            > {{ t("max_pax") }}
                                        </label>
                                        <Input
                                        type="number"
                                                placeholder="1"
                                                class="max-w-[152px] mt-1.5"
                                                min="1"
                                                v-model.number="price.minPax"
                                                v-optimistic
                                                v-numericOnly
                                        />
                                    </div>
                                </div>
                                </div>
                                <!-- field -->

                                <!--toggle group discount-->
                                <div>
                                    <div
                                        class="flex flex-col tablet-md:flex-row gap-4"
                                    >
                                        <div
                                            class="basis-[280px] inline-flex items-center gap-1.5"
                                        >
                                            <label
                                                class="text-sm font-semibold text-base-100"
                                            >
                                                Group Discount</label
                                            >
                                            <span
                                                class="inline-block text-base-50 hoverElement relative cursor-pointer"
                                            >
                                                <!-- <HelpToolSvg /> -->
                                                <ToolTip>{{
                                                    t("group_discount_info")
                                                }}</ToolTip>
                                            </span>
                                        </div>
                                        <div
                                            class="flex items-center gap-1.5 flex-1"
                                        >
                                            <SwitchToggle
                                                v-model="
                                                    price.groupDiscountEnabled
                                                "
                                                @update:model-value="
                                                    populateDiscountField(index)
                                                "
                                            />
                                        </div>
                                    </div>
                                </div>
                                <!--end toggle group discount-->

                                <!-- field  -->
                                <!--show group discount type if group discount is enabled and index is 0(index -0 means primary price category)-->
                                <div
                                    v-if="
                                        price.groupDiscountEnabled &&
                                        index == 0 &&
                                        groupSizeDiscountEnabled
                                    "
                                    class="flex flex-col tablet-md:flex-row gap-4"
                                >
                                    <div
                                        class="basis-[248px] inline-flex items-center gap-1.5"
                                    >
                                        <label
                                            class="text-sm font-semibold text-base-100"
                                            for="email_address"
                                            >Group Options</label
                                        >
                                    </div>
                                    <div class="flex-1 max-w-[500px]">
                                        <fieldset
                                            class="mt-4 p-1 rounded flex items-center bg-base-20 space-x-1"
                                        >
                                            <span class="block flex-1">
                                                <input
                                                    :id="`group_discount_type_${price.for}_group_range_discount`"
                                                    :name="`group_discount_type_${price.for}`"
                                                    class="hidden peer"
                                                    type="radio"
                                                    value="group_range_discount"
                                                    v-model="
                                                        price.groupDiscountType
                                                    "
                                                    @update:model-value="
                                                        populateDiscountField(
                                                            index,
                                                        )
                                                    "
                                                />
                                                <label
                                                    :for="`group_discount_type_${price.for}_group_range_discount`"
                                                    class="gap-2 py-2 inline-block rounded cursor-pointer text-sm peer-checked:bg-white font-medium peer-checked:font-semibold peer-checked:text-primary-100 peer-checked:shadow-17 hover:shadow-17 hover:bg-white transition-all duration-300 w-full text-center ease-in-out px-4"
                                                >
                                                    Group Discount
                                                </label>
                                            </span>
                                            <span class="block flex-1">
                                                <input
                                                    :id="`group_discount_type_${price.for}_group_size_discount`"
                                                    :name="`group_discount_type_${price.for}`"
                                                    class="hidden peer"
                                                    type="radio"
                                                    value="group_size_discount"
                                                    v-model="
                                                        price.groupDiscountType
                                                    "
                                                    @update:model-value="
                                                        populateDiscountField(
                                                            index,
                                                        )
                                                    "
                                                />
                                                <label
                                                    :for="`group_discount_type_${price.for}_group_size_discount`"
                                                    class="gap-2 py-2 inline-block rounded cursor-pointer text-sm font-medium peer-checked:font-semibold peer-checked:text-primary-100 peer-checked:bg-white peer-checked:shadow-17 hover:shadow-17 hover:bg-white transition-all duration-300 w-full text-center ease-in-out px-4"
                                                >
                                                    Group Size
                                                </label>
                                            </span>
                                        </fieldset>
                                    </div>
                                </div>
                                <!-- field  -->

                                <!--group range discount-->
                                <div
                                    v-if="
                                        price.groupDiscountEnabled &&
                                        price.groupDiscountType ===
                                            'group_range_discount'
                                    "
                                >
                                    <div
                                        class="border-b border-base-30 my-4"
                                    ></div>
                                    <p class="mt-4 text-sm text-base-70">
                                        Group discount for selling price -
                                        {{ price.sellingPrice ?? 0 }}
                                    </p>
                                    <div class="max-w-[527px] flex gap-5 mt-6">
                                        <div class="">
                                            <div
                                                class="inline-flex items-center gap-1.5 mb-1.5"
                                            >
                                                <label
                                                    for="email_address"
                                                    class="text-sm font-semibold text-base-100"
                                                    >{{
                                                        t("no_of_person")
                                                    }}</label
                                                >
                                            </div>
                                            <div class="space-y-4">
                                                <div
                                                    class="flex items-center"
                                                    v-for="(
                                                        discount, discountIndex
                                                    ) in price.discounts"
                                                    :key="discountIndex"
                                                >
                                                    <Input
                                                        v-model="discount.min"
                                                        type="number"
                                                        min="0"
                                                        readonly
                                                        tabindex="-1"
                                                        v-numericOnly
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
                                                        v-numericOnly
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
                                                    >{{
                                                        t("price_person")
                                                    }}</label
                                                >
                                            </div>
                                            <div class="space-y-4">
                                                <div
                                                    class="flex items-center"
                                                    v-for="(
                                                        discount, discountIndex
                                                    ) in price.discounts"
                                                    :key="discountIndex"
                                                >
                                                    <Input
                                                        v-model="
                                                            discount.amount
                                                        "
                                                        type="number"
                                                        min="0"
                                                        @update:model-value="
                                                            validateGroupDiscount(
                                                                index,
                                                                discountIndex,
                                                            )
                                                        "
                                                        v-numericOnly
                                                    />
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <the-derived-group-discount
                                    v-if="
                                        price.groupDiscountEnabled &&
                                        price.groupDiscountType ===
                                            'group_range_discount'
                                    "
                                    :price-index="index"
                                />
                                <!--end group range discount-->

                                <!--group size discount-->
                                <div
                                    v-if="
                                        price.groupDiscountEnabled &&
                                        price.groupDiscountType ===
                                            'group_size_discount'
                                    "
                                >
                                    <div
                                        class="border-b border-base-30 my-4"
                                    ></div>
                                    <div
                                        class="max-w-[670px] text-left bg-white border border-base-20 rounded-lg mt-6"
                                    >
                                        <table class="w-full rounded-lg">
                                            <thead>
                                                <tr
                                                    class="rounded-t-2xl bg-base-10"
                                                >
                                                    <th
                                                        class="px-6 py-3 border-b border-base-20 text-base-70 text-left font-medium text-sm"
                                                    >
                                                        Group Name
                                                    </th>
                                                    <th
                                                        class="px-6 py-3 border-b border-base-20 text-base-70 text-left font-medium text-sm"
                                                    >
                                                        Group Size
                                                    </th>
                                                    <th
                                                        class="px-6 py-3 border-b border-base-20 text-base-70 text-left font-medium text-sm"
                                                    >
                                                        Price/Person
                                                    </th>
                                                    <th
                                                        class="px-6 py-3 border-b border-base-20 text-base-70 text-left font-medium text-sm"
                                                    >
                                                        Action
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr
                                                    v-for="(
                                                        discount, discountIndex
                                                    ) in price.groupSizeDiscounts"
                                                    :key="discountIndex"
                                                    class="rounded-2xl border-b border-base-20 last:border-b-0"
                                                >
                                                    <td
                                                        class="px-6 py-4 w-[287px]"
                                                    >
                                                        <Input
                                                            v-model="
                                                                discount.group_name
                                                            "
                                                            type="text"
                                                            tabindex="-1"
                                                            placeholder="Enter Group Name"
                                                        />
                                                        <ValidationError
                                                            :errors="
                                                                priceError[
                                                                    `pricing.${index}.groupSizeDiscounts.${discountIndex}.group_name`
                                                                ]
                                                            "
                                                        />
                                                    </td>
                                                    <td class="px-6 py-4">
                                                        <Input
                                                            v-model="
                                                                discount.group_size
                                                            "
                                                            type="number"
                                                            min="0"
                                                            placeholder="0"
                                                            v-numericOnly
                                                        />
                                                        <ValidationError
                                                            :errors="
                                                                priceError[
                                                                    `pricing.${index}.groupSizeDiscounts.${discountIndex}.group_size`
                                                                ]
                                                            "
                                                        />
                                                    </td>
                                                    <td class="px-6 py-4">
                                                        <Input
                                                            v-model="
                                                                discount.amount
                                                            "
                                                            type="number"
                                                            min="0"
                                                            :placeholder="
                                                                price.sellingPrice
                                                            "
                                                            v-numericOnly
                                                        />
                                                        <ValidationError
                                                            :errors="
                                                                priceError[
                                                                    `pricing.${index}.groupSizeDiscounts.${discountIndex}.amount`
                                                                ]
                                                            "
                                                        />
                                                    </td>
                                                    <td
                                                        class="px-6 py-4 text-center"
                                                    >
                                                        <span
                                                            class="inline-block relative group text-alert-red hover:text-alert-red/90 cursor-pointer"
                                                            @click="
                                                                price.groupSizeDiscounts.splice(
                                                                    discountIndex,
                                                                    1,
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
                                            </tbody>
                                        </table>
                                    </div>

                                    <ButtonOutline
                                        class="mt-6"
                                        @click="
                                            price.groupSizeDiscounts.push({
                                                group_name: ``,
                                                group_size: null,
                                                amount: null,
                                            })
                                        "
                                    >
                                        <span class="inline-flex">
                                            <AddSvg />
                                        </span>
                                        Add More Options
                                    </ButtonOutline>
                                </div>
                                <!--end group range discount-->
                            </div>
                        </div>
                    </div>
                </template>
            </template>
        </div>

        <!-- // Deposit Payment -->

        <div class="border-b border-base-30 mt- my-6"></div>
        <TripDepositAmout
            v-model:depositType="depositType"
            v-model:depositValue="depositValue"
            v-model:globalDepositValue="packageStore.globalDepositValue"
            :currency="packageStore.currency"
            :priceError="priceError"
            :isDepositPaymentEnabled="
                store.companyProfile.accept_deposit_payment
            "
            :hasDepositPaymentFeature="
                useAuth.user.plansAndUsages.deposit_payment
            "
        />
    </div>
</template>
<style scoped>
.remove-spin-button::-webkit-outer-spin-button,
.remove-spin-button::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
}

.remove-spin-button[type="number"] {
    -moz-appearance: textfield;
}
</style>
