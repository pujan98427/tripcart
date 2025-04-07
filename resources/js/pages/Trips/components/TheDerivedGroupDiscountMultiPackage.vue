<script setup lang="ts">
import { ref, onMounted } from 'vue';
import Input from '@/components/Input.vue';
import { useTripStore } from '@/store/useTripStore.js';
import { storeToRefs } from 'pinia';
import { usePackageStore } from "@/store/usePackageStore.js";

interface PropsInterface {
    priceIndex: string | number;
    priceSlug: string;
    packageSlug: string;
}

const props = withDefaults(defineProps<PropsInterface>(), {
    priceIndex: 0,
    priceSlug: '',
    packageSlug: null,
});
const packageStore = usePackageStore();

const useTrip = useTripStore();

const { dates } = storeToRefs(useTrip);

const groupDiscounts = ref([]);

function populateGroupDiscountField(): void {
    const priceSlug = props.priceSlug == '' ? useTrip.priceCategories[props.priceIndex].slug : props.priceSlug;

    if (!useTrip.dates.length) {
        groupDiscounts.value.length = 0;
        return;
    }

    useTrip.dates.forEach((date, dateIndex) => {
        date.pricing.forEach((price, priceIndex) => {
            if (
                price.for === priceSlug &&
                useTrip.pricing[priceIndex].sellingType === price.sellingType &&
                props.packageSlug === price.tripPackageSlug &&
                price.discounts.length
            ) {
                groupDiscounts.value.push({
                    dateIndex: dateIndex,
                    priceIndex: priceIndex,
                    sellingPrice: price.sellingPrice,
                    maxPax: date.totalPax,
                    discounts: price.discounts,
                });
            }
        });
    });
}

onMounted(async() => {
    await useTrip.fetchDates();
    populateGroupDiscountField();
});

function pushToDepartureDate(priceIndex: string | number): void {
    const dateIndex = groupDiscounts.value[priceIndex].dateIndex;
    const datePricingIndex = groupDiscounts.value[priceIndex].priceIndex;

    dates.value[dateIndex].pricing[datePricingIndex].discounts =
        groupDiscounts.value[priceIndex].discounts;
}

function reUpdateDiscounts(
    priceIndex: string | number,
    discountIndex: string | number,
): void {
    const currentMin = Number(
        groupDiscounts.value[priceIndex].discounts[discountIndex].min,
    );

    const currentMax = Number(
        groupDiscounts.value[priceIndex].discounts[discountIndex].max,
    );

    if (currentMax <= 0) {
        groupDiscounts.value[priceIndex].discounts.length = discountIndex
            ? discountIndex
            : 1;
    }

    let priceMaxPax = Number(groupDiscounts.value[priceIndex].maxPax);
    priceMaxPax = Number.isNaN(priceMaxPax) ? 0 : priceMaxPax;

    if (priceMaxPax !== 0 && priceMaxPax <= currentMax) {
        groupDiscounts.value[priceIndex].discounts[discountIndex].max =
            priceMaxPax ? priceMaxPax : null;

        groupDiscounts.value[priceIndex].discounts.length =
            Number(discountIndex) + 1;

        pushToDepartureDate(priceIndex);

        return;
    }

    if (discountIndex === 0) {
        groupDiscounts.value[priceIndex].discounts[0].min = 1;
        if (currentMax < 2) {
            groupDiscounts.value[priceIndex].discounts[0].max = 2;
        } else {
            if (groupDiscounts.value[priceIndex].discounts.length === 1) {
                groupDiscounts.value[priceIndex].discounts.push({
                    min: currentMax + 1,
                    max: priceMaxPax ? priceMaxPax : null,
                    amount: groupDiscounts.value[priceIndex].sellingPrice,
                });
            } else {
                groupDiscounts.value[priceIndex].discounts[1].min =
                    currentMax + 1;
            }
        }

        pushToDepartureDate(priceIndex);

        return;
    }

    if (currentMax > currentMin) {
        if (
            groupDiscounts.value[priceIndex].discounts.length - 1 ===
            discountIndex
        ) {
            groupDiscounts.value[priceIndex].discounts.push({
                min: currentMax + 1,
                max: priceMaxPax ? priceMaxPax : null,
                amount: groupDiscounts.value[priceIndex].sellingPrice,
            });
        } else {
            groupDiscounts.value[priceIndex].discounts[discountIndex + 1].min =
                currentMax + 1;
        }
    }

    pushToDepartureDate(priceIndex);
}
</script>

<template>
    <template v-for="(price, index) in groupDiscounts">
        <div class="bg-base-10 p-6 mt-6 rounded-lg border border-base-20">
            <p class="mt-4 text-sm text-base-70">
                Group discount for selling price - {{ price.sellingPrice ?? 0 }}
            </p>
            <div class="max-w-[527px] flex gap-5 mt-6">
                <div class="">
                    <div class="inline-flex items-center gap-1.5 mb-1.5">
                        <label
                            for="email_address"
                            class="text-sm font-semibold text-base-500"
                            >Number of person</label
                        >
                    </div>
                    <div class="space-y-4">
                        <div
                            class="flex items-center"
                            v-for="(discount, discountIndex) in price.discounts"
                        >
                            <Input
                                v-model="discount.min"
                                type="number"
                                min="0"
                                readonly
                                tabindex="-1"
                            />
                            <span class="text-black inline-block mx-3"> - </span>
                            <Input
                                v-model="discount.max"
                                type="number"
                                min="0"
                                placeholder="Unlimited"
                                @change="reUpdateDiscounts(index, discountIndex)"
                                readonly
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
                    </div>
                    <div class="space-y-4">
                        <div
                            class="flex-1 flex items-center bg-white gap-1.5 max-w-[320px] pl-1 rounded border border-base-30"
                            v-for="discount in price.discounts"
                        >
                            <span
                                class="flex items-center text-base-100 whitespace-nowrap py-0.5 px-3 min-h-[36px] rounded-sm bg-base-20 text-[13px] font-medium"
                            >
                                {{ packageStore.currency }}
                            </span>
                            <Input
                                class="w-full border-transparent h-[42px]"
                                v-model="discount.amount"
                                type="number"
                                min="0"
                                readonly
                                @change="pushToDepartureDate(index)"
                                v-numericOnly
                            />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </template>
</template>

<style scoped></style>
