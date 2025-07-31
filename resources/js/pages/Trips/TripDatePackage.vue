<script setup lang="ts">
import Accordion from "@/components/Accordion.vue";
import Input from "@/components/Input.vue";
import {usePackageStore} from "@/store/usePackageStore";
import { useTripStore } from "@/store/useTripStore";
import { PropType, ref } from 'vue';
import TheDiscountModal from "@/pages/Trips/components/TheDiscountModal.vue";
import { storeToRefs } from "pinia";
import TripLoader from "@/components/TripLoader.vue";

interface PricingInterface {
  for: string;
  name: string;
  tripPackageId?: string;
  sellingPrice: number | null;
  sellingType: string;
  crossedPrice: number | null;
  isSellingPriceChanged: boolean;
  groupDiscountType: string;
  discounts: any[];
  groupSizeDiscounts: any[];
}

const props = defineProps({
  datePricing: {
    type: Array as PropType<PricingInterface[]>,
    required: true
  },
    currency: {
        type: String,
        required: true
    }
});
const useTrip = useTripStore();

const packageStore = usePackageStore();

// For discount modal
const showDiscountModel = ref(false);
const selectedPriceIndex = ref(0);
const discountModalTitle = ref("");

function priceChange(price) {
    // Find matching price category in useTrip.pricing
    const originalPrice = useTrip.pricing.find(p => p.for === price.for);

    if (!originalPrice || !price.sellingPrice) {
        price.isSellingPriceChanged = false;
        return;
    }

    // Check if selling types match and price is different
    if (
        originalPrice.sellingType === price.sellingType &&
        originalPrice.sellingPrice !== price.sellingPrice &&
        price.sellingPrice > 0
    ) {
        price.isSellingPriceChanged = true;
    } else {
        price.isSellingPriceChanged = false;
    }
}

function openGroupDiscountModal(category: string, priceIndex: number, price) {
    showDiscountModel.value = true;
    selectedPriceIndex.value = priceIndex;
    discountModalTitle.value = category;

    // Initialize discounts if empty
    if (!price.discounts.length) {
        price.discounts.push({
            min: 1,
            max: null,
            amount: price.sellingPrice ?? null,
        });
    }

    // Initialize group size discounts if empty
    if (!price.groupSizeDiscounts.length) {
        const originalPrice = useTrip.pricing.find(p => p.for === price.for);
        price.groupSizeDiscounts = originalPrice?.groupSizeDiscounts?.map(discount => ({
            ...discount,
            is_active: false
        })) ?? [];
    }
}

function calculatePriceDiscount(discountIndex: number): void {
    const currentPrice = props.datePricing[selectedPriceIndex.value];
    const currentMinValue = Number(currentPrice.discounts[discountIndex].min);
    const currentMaxValue = Number(currentPrice.discounts[discountIndex].max);
    if (currentMaxValue === 0) {
        return;
    }
    let priceMaxPax = Number(props.datePricing[selectedPriceIndex.value].max);
    priceMaxPax = Number.isNaN(priceMaxPax) ? 0 : priceMaxPax;
    const maxInput = document.querySelector(`input[data-discount-max="${selectedPriceIndex.value}-${discountIndex}"]`) as HTMLInputElement;
    if (maxInput) {
        maxInput.min = discountIndex === 0 ? "1" : String(currentMinValue);
        if (priceMaxPax !== 0) {
            maxInput.max = String(priceMaxPax);
        } else if (Number(discountIndex) < currentPrice.discounts.length - 1) {
            const nextMin = Number(currentPrice.discounts[Number(discountIndex) + 1].min);
            maxInput.max = String(nextMin);
        }else{
            maxInput.removeAttribute('max');
        }
    }
    if(currentMaxValue && !currentMinValue){
        currentPrice.discounts[discountIndex].min = discountIndex === 0 ? 1 : 
        (Number(discountIndex) > 0 ? Number(currentPrice.discounts[Number(discountIndex) - 1].max) + 1 : 1);
    }
    if(priceMaxPax !== 0 && priceMaxPax <= currentMaxValue){
        currentPrice.discounts[discountIndex].max = priceMaxPax;
        currentPrice.discounts.length = Number(discountIndex) + 1;
        return;
    }
    const addNewDiscount = () => {
        currentPrice.discounts.push({
            min: currentMaxValue + 1,
            max: null,
            amount: currentPrice.sellingPrice ?? null,
        });
    };
    const updateNextDiscountMin = () => {
        if(Number(discountIndex) < currentPrice.discounts.length - 1) {
            if (currentMaxValue !== 0) {
                currentPrice.discounts[Number(discountIndex) + 1].min = currentMaxValue + 1;
            }
        }
    };

    if(discountIndex === 0){
       currentPrice.discounts[0].min = 1;
        if(currentPrice.discounts.length === 1){
            addNewDiscount();
        }else{
            updateNextDiscountMin();
        }
        if(currentPrice.discounts.length > 1 && (currentPrice.discounts[discountIndex].max == null || currentPrice.discounts[discountIndex].max == '')){
            currentPrice.discounts[discountIndex].max = currentPrice.discounts[discountIndex].min;
        }
        return;
    }

    if(currentMaxValue >= currentMinValue){
        if(currentPrice.discounts.length - 1 === discountIndex){
            addNewDiscount();
        }else{
            updateNextDiscountMin();
        }
    }
    validateGroupDiscount(discountIndex);
}

function validateGroupDiscount(discountIndex: number): void {
    const currentPrice = props.datePricing[selectedPriceIndex.value];
    const discountElement = currentPrice.discounts[discountIndex];
    const sellingPrice = parseFloat(currentPrice.sellingPrice);

    if(discountElement.max == "" || discountElement.max == null && (discountElement.amount == "" || discountElement.amount == null)){
        currentPrice.discounts.splice(discountIndex, 1);
        return;
    }
    if(parseFloat(discountElement.amount) > sellingPrice){
        currentPrice.discounts[discountIndex].amount = sellingPrice;
    }
    if(discountElement.max && discountElement.max <= discountElement.min){
        discountElement.max = discountElement.min;
    }
    if(discountElement.max == '' || discountElement.max == null){
        if(Number(discountIndex) < currentPrice.discounts.length - 1){
            currentPrice.discounts[discountIndex].max = currentPrice.discounts[Number(discountIndex) + 1].min - 1;
            if(discountElement.max < discountElement.min){
                currentPrice.discounts[discountIndex].max = discountElement.min + 1;
            }
        }
    }
}
</script>

<template>
    <!-- Trip Loader Component -->
    <TripLoader
        :data-loading="useTrip.tripCheckerStack.data_loading"
        :draft-loading="useTrip.tripCheckerStack.draft_loading"
        :save-loading="useTrip.tripCheckerStack.save_loading"
        :show-overlay="true"
        :show-inline="true"
    />
    
    <div class="mt-6">
        <div class="space-y-5">
            <div v-for="(tripPackage, index) in packageStore.packages" :key="index" class="bg-base-20 rounded-xl p-1">
                <Accordion :class="'py-1  px-6'">
                    <template #AccodionTitle>
                        <h4 class="leading-[1.6]">{{ tripPackage.name}}</h4>
                    </template>
                    <div class="px-6 pt-4 pb-6 bg-white rounded-lg">
                        <!-- category wise price -->
                        <template v-for="(datePrice, priceIndex) in props.datePricing" :key="priceIndex">
                            <div v-if="datePrice.tripPackageId == tripPackage.id" class="space-y-5 mt-5">
                                <div
                                    class="flex md:items-center flex-col tablet-md:flex-row gap:4 md:gap-8"
                                >
                                    <div class="basis-[280px]">
                                        <label
                                            class="text-sm font-medium text-base-100"
                                            for="package_type"
                                        >Selling Price ({{ datePrice.name }})
                                        </label>
                                    </div>
                                    <div class="flex-1">
                                        <div
                                            class="flex items-center gap-1.5 max-w-[320px] pl-1 rounded border border-base-30"
                                        >
                                        <span
                                            class="flex items-center text-base-100 whitespace-nowrap py-0.5 px-3 min-h-[36px] rounded-sm bg-base-20 text-[13px] font-medium"
                                        >{{ currency}}</span
                                        >
                                            <Input
                                                id="custom_payment_price"
                                                class="w-full border-transparent"
                                                type="text"
                                                v-model="datePrice.sellingPrice"
                                                @input="priceChange(datePrice)"
                                                :disabled="useTrip.tripCheckerStack.save_loading || useTrip.tripCheckerStack.draft_loading"
                                            />
                                        </div>
                                    </div>
                                </div>
                                <div
                                    v-if="datePrice.isSellingPriceChanged"
                                    class="flex  flex-col tablet-md:flex-row gap:4 md:gap-8"
                                >
                                    <div class="basis-[280px]">
                                        <label
                                            class="text-sm font-medium text-base-100"
                                            for="package_type"
                                        >Crossed Price ({{ datePrice.name }})
                                        </label>
                                    </div>
                                    <div class="flex-1">
                                        <div
                                            class="flex items-center gap-1.5 max-w-[320px] pl-1 rounded border border-base-30"
                                        >
                                        <span
                                            class="flex items-center text-base-100 whitespace-nowrap py-0.5 px-3 min-h-[36px] rounded-sm bg-base-20 text-[13px] font-medium"
                                        >{{ currency}}</span
                                        >
                                            <Input
                                                id="custom_payment_price"
                                                class="w-full border-transparent"
                                                type="text"
                                                v-model="datePrice.crossedPrice"
                                                :disabled="useTrip.tripCheckerStack.save_loading || useTrip.tripCheckerStack.draft_loading"
                                            />
                                        </div>
                                        <p
                                            class="font-normal text-sm mt-1.5 text-base-70"
                                        >
                                            Create group discount for the changed
                                            price
                                            <span
                                                class="text-primary-100 transition-all underline underline-offset-4 hover:underline-offset-[6px] cursor-pointer"
                                                @click="openGroupDiscountModal(datePrice.name, priceIndex, datePrice)"
                                            >from here.</span
                                            >
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </Accordion>
            </div>
        </div>
    </div>

    <the-discount-modal
        :price-category-title="discountModalTitle"
        :toggle="showDiscountModel"
        @close-modal="showDiscountModel = !showDiscountModel"
    >
        <div v-if="props.datePricing[selectedPriceIndex]">
            <div class="flex gap-5">
                <div class="">
                    <div class="inline-flex items-center gap-1.5 mb-1.5">
                        <label
                            for="email_address"
                            class="text-sm font-medium text-base-100"
                        >Number of {{ discountModalTitle }}</label>
                    </div>
                    <div class="space-y-4">
                        <div
                            class="flex items-center"
                            v-for="(discount, discountIndex) in props.datePricing[selectedPriceIndex].discounts"
                            :key="discountIndex"
                        >
                            <Input
                                v-model="discount.min"
                                type="number"
                                min="0"
                                readonly
                                tabindex="-1"
                                :disabled="useTrip.tripCheckerStack.save_loading || useTrip.tripCheckerStack.draft_loading"
                            />
                            <span class="text-black inline-block mx-3">-</span>
                            <Input
                                v-model="discount.max"
                                type="number"
                                min="0"
                                placeholder="∞"
                                :data-discount-max="`${selectedPriceIndex}-${discountIndex}`"
                                @update:model-value="calculatePriceDiscount(discountIndex)"
                                v-numericOnly
                                :disabled="useTrip.tripCheckerStack.save_loading || useTrip.tripCheckerStack.draft_loading"
                            />
                        </div>
                    </div>
                </div>
                <div class="">
                    <div class="inline-flex items-center gap-1.5 mb-1.5">
                        <label
                            for="email_address"
                            class="text-sm font-medium text-base-100"
                        >Price/Person</label>
                    </div>
                    <div class="space-y-4">
                        <div
                            class="flex items-center"
                            v-for="(discount, discountIndex) in props.datePricing[selectedPriceIndex].discounts"
                            :key="discountIndex"
                        >
                            <Input
                                v-model="discount.amount"
                                type="number"
                                min="0"
                                :disabled="useTrip.tripCheckerStack.save_loading || useTrip.tripCheckerStack.draft_loading"
                            />
                        </div>
                    </div>
                </div>
            </div>
            <div class="border-t border-base-20 pt-6 mt-6"></div>
        </div>
    </the-discount-modal>
</template>
