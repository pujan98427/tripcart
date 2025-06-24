<script setup lang="ts">
import { onMounted, onUnmounted, ref, watch, watchEffect } from "vue";
import Input from "@/components/Input.vue";
import SwitchToggle from "@/components/SwitchToggle.vue";
import HelpToolSvg from "@/svgs/HelpToolSvg.vue";
import ToolTip from "@/components/ToolTip.vue";
import { useTripStore } from "@/store/useTripStore.js";
import { createToaster } from "@/toast";
import { storeToRefs } from "pinia";
import useLocalization from "@/composables/useLocalization";
import messages from "@/lang/tripPrice.json";
import ValidationError from "@/components/ValidationError.vue";
import TheDerivedGroupDiscount from "@/pages/Trips/components/TheDerivedGroupDiscount.vue";
import { useRoute, useRouter } from "vue-router";
import { checkTripExists, getTripPriceCategory } from "@/services/trip";
import { useEventBus } from "@/eventBus";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import { usePackageStore } from "@/store/usePackageStore.js";
import AddSvg from "@/svgs/AddSvg.vue";
import ButtonOutline from "@/components/ButtonOutline.vue";
import { debounce } from "lodash";

const toast = createToaster();
const packageStore = usePackageStore();
const useTrip = useTripStore();
const { generalTrip, pricing } = storeToRefs(useTrip);
const { t } = useLocalization("en", messages);
const location = useRoute();
const router = useRouter();
const { emitEvent, onEvent, offEvent } = useEventBus();

function reorderPricingArray(primaryPriceCategorySlug) {
    // Create a map from slug to index for quick lookup
    const orderMap = Object.fromEntries(
        useTrip.priceCategories.map((item, index) => [item.slug, index]),
    );

    // Find the primary category and the other categories
    const primaryCategory = pricing.value.find(
        (price) => price.for === primaryPriceCategorySlug,
    );
    const otherCategories = pricing.value.filter(
        (price) => price.for !== primaryPriceCategorySlug,
    );

    // Sort other categories according to original order
    otherCategories.sort((a, b) => {
        return orderMap[a.for] - orderMap[b.for];
    });

    // Create new array with primary category first, followed by others in original order
    if (primaryCategory) {
        pricing.value = [primaryCategory, ...otherCategories];
    }
}

// Watch for primary price category changes
watch(
    () => useTrip.primaryPriceCategorySlug,
    (newValue, oldValue) => {
        if (pricing.value && pricing.value.length > 0) {
            // Update groupDiscountType
            if (oldValue && newValue !== oldValue) {
                pricing.value.forEach((price) => {
                    // Disable the group discount for the previously selected primary category if it was using a group size discount
                    if (
                        oldValue &&
                        price.for === oldValue &&
                        price.groupDiscountType === "group_size_discount"
                    ) {
                        price.groupDiscountEnabled = false;
                    }
                    if (
                        price.groupDiscountType &&
                        price.groupDiscountType !== "group_range_discount"
                    ) {
                        price.groupDiscountType = "group_range_discount";
                    }
                });
            }

            // Reorder pricing array
            if (newValue) {
                reorderPricingArray(newValue);
            }
        }
    },
    { immediate: true },
);

// Watch for minPax changes and sync with first discount
watch(
    () => pricing.value,
    (newPricing) => {
        if (newPricing && newPricing.length > 0) {
            newPricing.forEach((price, index) => {
                // Watch for minPax changes in each price object
                watch(
                    () => price.minPax,
                    (newMinPax) => {
                        if (price.groupDiscountEnabled && price.groupDiscountType === 'group_range_discount') {
                            syncFirstDiscountWithMinPax(index);
                        }
                    },
                    { deep: true }
                );
            });
        }
    },
    { deep: true, immediate: true }
);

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
            minPax: null,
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

        // removing the pricing from multi package
        pricing.value = pricing.value.filter(
            (obj) => obj.tripPackageId === null,
        );

        // To add empty fields in of the active categories which may have been added or made active after creating specific tour pricing.value

        let pricingSlugs = [];
        let pricingLength = pricing.value.length; //is price already populated?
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
                    minPax:
                        pricingLength === 0 &&
                        category.slug === useTrip.primaryPriceCategorySlug
                            ? 1
                            : null,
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
        // Reorder pricing array based on primary price category
        if (useTrip.primaryPriceCategorySlug) {
            reorderPricingArray(useTrip.primaryPriceCategorySlug);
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

// const store = useAccountStore();
//
// async function getFeatures() {
//     try {
//         const response = await getFeature();
//         packageStore.groupSizeDiscountEnabled =
//             response.data.is_feature_enabled.group_size;
//     } catch (error) {
//         console.log(error);
//     }
// }

onMounted(async () => {
    await packageStore.initializePackageType(generalTrip.value.slug);

    fetchPriceCategoryAndCheckIfItIsEditPage();
});

onUnmounted(() => {
    //     any cleanup
});

const emits = defineEmits<{
    (event: "saved", menu: string);
}>();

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
    if (currentMaxValue === 0) {
        return;
    }

    let priceMaxPax = Number(pricing.value[pricingIndex].maxPax);
    priceMaxPax = Number.isNaN(priceMaxPax) ? 0 : priceMaxPax;

    // Add dynamic min/max constraints for max input
    const maxInput = document.querySelector(
        `input[data-discount-max="${pricingIndex}-${discountIndex}"]`,
    ) as HTMLInputElement;
    if (maxInput) {
        // Set min constraint - allow max to be equal to min
        maxInput.min = discountIndex === 0 ? String(pricing.value[pricingIndex].minPax ?? 1) : String(currentMinValue);

        // Set max constraint only if there's a limit
        if (priceMaxPax !== 0) {
            maxInput.max = String(priceMaxPax);
        } else if (
            Number(discountIndex) <
            pricing.value[pricingIndex].discounts.length - 1
        ) {
            const nextMin = Number(
                pricing.value[pricingIndex].discounts[Number(discountIndex) + 1]
                    .min,
            );
            maxInput.max = String(nextMin);
        } else {
            maxInput.removeAttribute("max"); // Remove max constraint if no limit
        }
    }

    // Auto-set min field when max is added
    if (currentMaxValue && !currentMinValue) {
        pricing.value[pricingIndex].discounts[discountIndex].min =
            discountIndex === 0
                ? pricing.value[pricingIndex].minPax ?? 1
                : Number(discountIndex) > 0
                  ? Number(
                        pricing.value[pricingIndex].discounts[
                            Number(discountIndex) - 1
                        ].max,
                    ) + 1
                  : pricing.value[pricingIndex].minPax ?? 1;
    }

    // Handle max pax limit
    if (priceMaxPax !== 0 && priceMaxPax <= currentMaxValue) {
        pricing.value[pricingIndex].discounts[discountIndex].max = priceMaxPax;
        pricing.value[pricingIndex].discounts.length =
            Number(discountIndex) + 1;
        return;
    }

    // Helper function to add new discount
    const addNewDiscount = () => {
        pricing.value[pricingIndex].discounts.push({
            min: currentMaxValue + 1,
            max: pricing.value[pricingIndex].maxPax ?? null,
            amount: pricing.value[pricingIndex].sellingPrice,
        });
    };

    // Helper function to update next discount's min value
    const updateNextDiscountMin = () => {
        if (
            Number(discountIndex) <
            pricing.value[pricingIndex].discounts.length - 1
        ) {
            if (currentMaxValue !== 0) {
                pricing.value[pricingIndex].discounts[
                    Number(discountIndex) + 1
                ].min = currentMaxValue + 1;
            }
        }
    };

    // Handle first discount case
    if (discountIndex === 0) {
        pricing.value[pricingIndex].discounts[discountIndex].min = pricing.value[pricingIndex].minPax ?? 1;

        if (pricing.value[pricingIndex].discounts.length === 1) {
            addNewDiscount();
        } else {
            updateNextDiscountMin();
        }

        // Handle empty max value case
        if (
            pricing.value[pricingIndex].discounts.length > 1 &&
            (pricing.value[pricingIndex].discounts[discountIndex].max == null ||
                pricing.value[pricingIndex].discounts[discountIndex].max == "")
        ) {
            pricing.value[pricingIndex].discounts[discountIndex].max =
                pricing.value[pricingIndex].discounts[discountIndex].min;
        }
        return;
    }

    // Handle other discount cases
    if (currentMaxValue >= currentMinValue) {
        if (
            pricing.value[pricingIndex].discounts.length - 1 ===
            discountIndex
        ) {
            addNewDiscount();
        } else {
            updateNextDiscountMin();
        }
    }
    validateGroupDiscount(pricingIndex, discountIndex);
}
const debouncedUpdateDiscounts = debounce((index, discountIndex) => {
    updateDiscounts(index, discountIndex);

}, 600); // 600ms delay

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
    if (discountElement.max && discountElement.max <= discountElement.min) {
        discountElement.max = discountElement.min;
    }
    if (discountElement.max == "" || discountElement.max == null) {
        //check if there is a next discount
        if (
            Number(discountIndex) <
            pricing.value[pricingIndex].discounts.length - 1
        ) {
            discountElement.max =
                pricing.value[pricingIndex].discounts[Number(discountIndex) + 1]
                    .min - 1;
            if (discountElement.max < discountElement.min) {
                discountElement.max = discountElement.min + 1;
            }
        }
    }
}

// add a row to group discounts array if it is empty and group discount is enabled
function populateDiscountField(pricingIndex: number): void {
    if (pricing.value[pricingIndex].discounts.length == 0) {
        pricing.value[pricingIndex].discounts.push({
            min: pricing.value[pricingIndex].minPax ?? 1,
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

// Sync first discount min value with minPax
function syncFirstDiscountWithMinPax(pricingIndex: number): void {
    const price = pricing.value[pricingIndex];
    if (price.discounts.length > 0) {
        // Update the first discount's min value to match minPax
        price.discounts[0].min = price.minPax ?? 1;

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

// Add to component props
interface Props {
    priceError?: {
        [key: string]: string[];
    };
}

const props = withDefaults(defineProps<Props>(), {
    priceError: () => ({}),
});

defineExpose({
    fetchPriceCategoryAndCheckIfItIsEditPage,
});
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
                                                    v-if="
                                                        packageStore.currency
                                                            ?.length > 0
                                                    "
                                                    class="flex items-center text-base-100 whitespace-nowrap py-0.5 px-3 min-h-[36px] rounded-sm bg-base-20 text-[13px] font-medium"
                                                    >{{
                                                        packageStore.currency
                                                    }}</span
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
                                            </div>
                                            <ValidationError
                                                :errors="
                                                    props.priceError[
                                                        `pricing.${index}.sellingPrice`
                                                    ]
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
                                                v-if="
                                                    packageStore.currency
                                                        ?.length > 0
                                                "
                                                class="flex items-center text-base-100 whitespace-nowrap py-0.5 px-3 min-h-[36px] rounded-sm bg-base-20 text-[13px] font-medium"
                                                >{{
                                                    packageStore.currency
                                                }}</span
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
                                                props.priceError[
                                                    `pricing.${index}.crossedPrice`
                                                ]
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
                                            Number of Pax.
                                            <span
                                                class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer mx-2"
                                            >
                                                <HelpToolSvg />
                                                <ToolTip
                                                    class=" "
                                                    :centerMode="true"
                                                    :bottomMode="true"
                                                    >Set the minimum and maximum
                                                    number of participants
                                                    required to book this tour.
                                                    If there's no minimum
                                                    needed, just leave the
                                                    fields blank or enter
                                                    0.</ToolTip
                                                >
                                            </span>
                                        </label>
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
                                                placeholder="0"
                                                class="max-w-[152px] mt-1.5"
                                                min="0"
                                                v-model.number="price.minPax"
                                                v-optimistic
                                                v-numericOnly
                                                @update:model-value="
                                                    price.groupDiscountEnabled && 
                                                    price.groupDiscountType === 'group_range_discount' && 
                                                    syncFirstDiscountWithMinPax(index)
                                                "
                                            />
                                        </div>
                                        <div class="">
                                            <label
                                                class="text-sm block font-medium text-base-100"
                                                for="package_type"
                                            >
                                                {{ t("max_pax") }}
                                            </label>
                                            <Input
                                                type="number"
                                                placeholder="∞"
                                                class="max-w-[152px] mt-1.5"
                                                min="1"
                                                v-model.number="price.maxPax"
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
                                <!--show group discount type if group discount is enabled
                                and matches selected primary category
                                and trip is multi day
                                and group size enabled from global setting-->
                                <div
                                    v-if="
                                        price.groupDiscountEnabled &&
                                        price.for ==
                                            useTrip.primaryPriceCategorySlug &&
                                        generalTrip.type === 'multi day' &&
                                        packageStore.groupSizeDiscountEnabled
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
                                    class="bg-base-10 p-6 mt-6 rounded-lg border border-base-20"
                                >
                                    <p class="text-sm text-base-70">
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
                                                        placeholder="∞"
                                                        :data-discount-max="`${index}-${discountIndex}`"
                                                        @update:model-value="
                                                            debouncedUpdateDiscounts(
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
                                                                props
                                                                    .priceError[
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
                                                                props
                                                                    .priceError[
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
                                                                props
                                                                    .priceError[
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
