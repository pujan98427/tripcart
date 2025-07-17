<script setup lang="ts">
import { ref } from "vue";
import Input from "@/components/Input.vue";
import RadioToggle from "@/components/RadioToggle.vue";
import Subdued from "@/components/Subdued.vue";
import { useTripStore } from "@/store/useTripStore";
import PaymentUpgradeAlert from "@/components/PaymentUpgradeAlert.vue";
import SwitchToggle from "@/components/SwitchToggle.vue";
import { storeToRefs } from "pinia";
const tripStore = useTripStore();

const props = defineProps<{
  depositType: string;
  depositValue: string | number;
  globalDepositValue: string | number;
  currency: string;
  priceError: any;
  isDepositPaymentEnabled: boolean;
  hasDepositPaymentFeature: boolean;
}>();

const emit = defineEmits<{
  (e: 'update:depositType', value: string): void;
  (e: 'update:depositValue', value: string | number): void;
  (e: 'update:globalDepositValue', value: string | number): void;
}>();

const { generalTrip } = storeToRefs(tripStore);
</script>

<template>
 <div class="relative border border-base-20 rounded-2xl p-1" v-if="isDepositPaymentEnabled">
            <div class="py-4 flex justify-between items-center rounded-2xl bg-base-20 px-6">
                <div class="">
                    <h4 class="text-xl">Deposit Amount</h4>
                    <Subdued class="!mt-1">
                        Changes made here will override global deposit payment
                        settings.
                    </Subdued>

                </div>
                <div class="">
                    <SwitchToggle v-model="generalTrip.is_deposit_amount_enabled"/>
                </div>
            </div>
            <PaymentUpgradeAlert
                :padding="true"
                :margin="'mt-[66px]'"
                :buttonLabel="'Upgrade Now'"
                v-if="!hasDepositPaymentFeature"
            >
                Deposit Payment feature is not available in your current plan.
                Upgrade your plan to use this feature.
            </PaymentUpgradeAlert>
            <div class="space-y-5 px-6 pt-4 pb-6">
                <div
                    class="flex tablet-md:items-center flex-col tablet-md:flex-row gap-4 tablet-md:gap-8"
                >
                    <div class="tablet-md:basis-[280px]">
                        <label
                            class="text-sm font-medium text-base-100"
                            for="package_type"
                            >Select Deposit Type
                        </label>
                    </div>
                    <div class="flex-1 space-x-4">
                        <RadioToggle
                            :modelValue="depositType"
                            @update:modelValue="
                                (val) => {
                                    emit('update:depositType', val);
                                    emit('update:globalDepositValue', '');
                                }
                            "
                            name="depositType"
                            label="Percentage"
                            value="percentage"
                        ></RadioToggle>
                        <RadioToggle
                            :modelValue="depositType"
                            @update:modelValue="
                                (val) => {
                                    emit('update:depositType', val);
                                    emit('update:globalDepositValue', '');
                                }
                            "
                            name="depositType"
                            label="Fixed Amount"
                            value="fixed_amount"
                           
                        ></RadioToggle>
                    </div>
                </div>
                <div
                    class="flex flex-col tablet-md:flex-row gap-4 tablet-md:gap-8"
                    
                >
                    <div class="tablet-md:basis-[280px] inline-flex items-center gap-1.5">
                        <label
                            for="currency"
                            class="text-sm font-medium text-base-100"
                        >
                            Deposit
                            <span
                                v-text="
                                    depositType === 'percentage'
                                        ? 'Percentage'
                                        : 'Fixed Amount'
                                "
                            ></span>
                        </label>
                    </div>
                    <div class="flex-1 tablet-md:max-w-[190px]">
                        <div
                            class="flex items-center bg-white gap-1.5 tablet-md:max-w-[320px] px-1 rounded border border-base-30"
                        >
                            <span
                                v-if="depositType !== 'percentage' && currency.length > 0"
                                class="flex items-center text-base-100 whitespace-nowrap py-0.5 px-3 min-h-[36px] rounded-sm bg-base-20 text-[13px] font-medium"
                                >{{ currency }}</span
                            >
                            <Input
                                :modelValue="depositValue"
                                @update:modelValue="
                                    (val) => emit('update:depositValue', val)
                                "
                                :placeholder="globalDepositValue"
                                id="custom_payment_price"
                                class="w-full border-transparent h-[42px] remove-spin-button"
                                type="number"
                            />
                            <span
                                v-if="depositType === 'percentage'"
                                class="flex items-center text-base-100 whitespace-nowrap py-0.5 px-3 min-h-[36px] rounded-sm bg-base-20 text-[13px] font-medium"
                                >%</span
                            >
                        </div>
                    </div>
                </div>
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
