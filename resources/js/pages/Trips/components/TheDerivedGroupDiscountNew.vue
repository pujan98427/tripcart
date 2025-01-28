<script setup lang="ts">
import { ref, onMounted } from 'vue';
import Input from '@/components/Input.vue';
import { useTripStore } from '@/store/useTripStore.js';
import { storeToRefs } from 'pinia';

interface PropsInterface {
    priceIndex: string | number;
}

const props = withDefaults(defineProps<PropsInterface>(), {
    priceIndex: 0,
});

const useTrip = useTripStore();
const { dates } = storeToRefs(useTrip);

const groupDiscounts = ref([]);

// Populate groupDiscounts based on the priceIndex and available trip data
function populateGroupDiscountField(): void {
    const priceSlug = useTrip.priceCategories[props.priceIndex]?.slug;

    groupDiscounts.value = useTrip.dates.flatMap((date, dateIndex) => {
        return date.pricing
            .map((price, priceIndex) => {
                if (
                    price.for === priceSlug &&
                    useTrip.pricing[priceIndex]?.sellingType === price.sellingType &&
                    price.discounts.length
                ) {
                    return {
                        dateIndex,
                        priceIndex,
                        sellingPrice: price.sellingPrice,
                        maxPax: date.totalPax,
                        discounts: [...price.discounts],
                    };
                }
                return null;
            })
            .filter(Boolean);
    });
}

// Update the discounts in the trip store based on groupDiscounts
function syncDiscountsToStore(priceIndex: number): void {
    const { dateIndex, priceIndex: pricingIndex, discounts } =
        groupDiscounts.value[priceIndex];
    dates.value[dateIndex].pricing[pricingIndex].discounts = discounts;
}

// Recalculate discounts when user modifies them
function updateDiscounts(
    priceIndex: number,
    discountIndex: number,
): void {
    const discount = groupDiscounts.value[priceIndex].discounts[discountIndex];
    const maxPax = Number(groupDiscounts.value[priceIndex].maxPax) || 0;

    if (discount.max <= 0) {
        groupDiscounts.value[priceIndex].discounts.splice(discountIndex);
    } else if (discount.max >= maxPax) {
        discount.max = maxPax || null;
        groupDiscounts.value[priceIndex].discounts = groupDiscounts.value[
            priceIndex
            ].discounts.slice(0, discountIndex + 1);
    } else if (discountIndex === 0) {
        discount.min = 1;
        if (discount.max < 2) discount.max = 2;
        addNextDiscount(priceIndex, discountIndex, maxPax);
    } else if (discount.max > discount.min) {
        addNextDiscount(priceIndex, discountIndex, maxPax);
    }

    syncDiscountsToStore(priceIndex);
}

// Add a new discount entry after the current one
function addNextDiscount(
    priceIndex: number,
    discountIndex: number,
    maxPax: number,
): void {
    const currentMax = groupDiscounts.value[priceIndex].discounts[discountIndex]
        .max;
    const nextMin = currentMax + 1;

    const nextDiscount = {
        min: nextMin,
        max: maxPax || null,
        amount: groupDiscounts.value[priceIndex].sellingPrice,
    };

    if (
        discountIndex ===
        groupDiscounts.value[priceIndex].discounts.length - 1
    ) {
        groupDiscounts.value[priceIndex].discounts.push(nextDiscount);
    } else {
        groupDiscounts.value[priceIndex].discounts[discountIndex + 1].min =
            nextMin;
    }
}

onMounted(populateGroupDiscountField);
</script>

<template>
    <template v-for="(price, index) in groupDiscounts" :key="index">
        <p class="mt-4 text-sm text-base-70">
            Group discount for selling price - ${{ price.sellingPrice ?? 0 }}
        </p>
        <div class="max-w-[527px] flex gap-5 mt-6">
            <div>
                <label class="text-sm font-semibold text-base-500 mb-1.5 block"
                >Number of persons</label
                >
                <div class="space-y-4">
                    <div
                        class="flex items-center"
                        v-for="(discount, discountIndex) in price.discounts"
                        :key="discountIndex"
                    >
                        <Input
                            v-model="discount.min"
                            type="number"
                            min="0"
                            readonly
                            tabindex="-1"
                        />
                        <span class="text-black mx-3"> - </span>
                        <Input
                            v-model="discount.max"
                            type="number"
                            min="0"
                            placeholder="Unlimited"
                            @change="updateDiscounts(index, discountIndex)"
                        />
                    </div>
                </div>
            </div>
            <div>
                <label class="text-sm font-semibold text-base-500 mb-1.5 block"
                >Price/person</label
                >
                <div class="space-y-4">
                    <div
                        class="flex items-center"
                        v-for="discount in price.discounts"
                        :key="discount.min"
                    >
                        <Input
                            v-model="discount.amount"
                            type="number"
                            min="0"
                            @change="syncDiscountsToStore(index)"
                        />
                    </div>
                </div>
            </div>
        </div>
    </template>
</template>

<style scoped></style>
