<script lang="ts" setup>
import { storeToRefs } from "pinia";
import { createToaster } from "@/toast";
import Input from "@/components/Input.vue";
import { onMounted, ref, watch } from "vue";
import Button from "@/components/Button.vue";
import TableLoader from "@/components/TableLoader.vue";
import AlertCircleSvg from "@/svgs/AlertCircleSvg.vue";
import SwitchToggle from "@/components/SwitchToggle.vue";
import { useGatewayStore } from "@/store/paymentGateway";
import ValidationError from "@/components/ValidationError.vue";
import AlertBox from "@/components/AlertBox.vue";
import { bookingFeeData, saveBookingFee } from "@/services/payment";
import { useAuthStore } from "@/store/useAuthStore";
import PaymentUpgradeAlert from "@/components/PaymentUpgradeAlert.vue";

const useGateway = useGatewayStore();
const { bookingFee } = storeToRefs(useGateway);

const loading = ref(true);
const toast = createToaster();
const authStore = useAuthStore();

interface ValidationErrorsInterface {
    booking_fee_label: Array<string>;
    booking_fee_percentage: Array<string>;
    show_booking_fee: Array<string>;
    booking_fee_tooltip: Array<string>;
}

const validationErrors = ref<ValidationErrorsInterface>({
    booking_fee_label: [],
    booking_fee_percentage: [],
    show_booking_fee: [],
    booking_fee_tooltip: [],
});

onMounted(() => {
    fetchBookingFee();
});
const fetchBookingFee = async (): void => {
    loading.value = true;
    try {
        const bookingFeeResponse = await bookingFeeData();
        bookingFee.value = bookingFeeResponse?.data?.data;
    } catch (error) {
        // toast.error(error.response.data.message);
    } finally {
        loading.value = false;
    }
};

const saveBookingFeeData = async (): void => {
    // loading.value = true;
    try {
        validationErrors.value = {
            booking_fee_label: [],
            booking_fee_percentage: [],
            show_booking_fee: [],
        };
        const response = await saveBookingFee(bookingFee.value);
        toast.success(response?.data?.message);
    } catch (error) {
        if (error.response?.status === 422) {
            validationErrors.value = error.response.data.errors;
        }
    } finally {
        loading.value = false;
    }
};
</script>

<template>
    <div class="" v-if="loading">
        <TableLoader />
    </div>
    <div class="relative" v-else>
        <div class="mt-8 space-y-6">
            <AlertBox class="mb-6">
                The booking fee is added during checkout and will appear as an
                additional charge on top of the total amount at the time of
                payment.
            </AlertBox>

            <div class="flex flex-col tablet-md:flex-row gap-4">
                <div class="basis-[248px] gap-1.5">
                    <label class="text-sm font-semibold text-base-100">
                        Show Booking Fee</label
                    >
                </div>
                <div class="flex-1">
                    <SwitchToggle v-model="bookingFee.show_booking_fee" />
                </div>
            </div>
            <div v-if="bookingFee.show_booking_fee" class="bg-base-10 p-6 mt-6 rounded-lg border border-base-20 space-y-6">
                <div class="flex flex-col tablet-md:flex-row gap-4">
                    <div class="basis-[248px] inline-flex items-center gap-1.5">
                        <label class="text-sm font-semibold text-base-100">
                            Booking Fee Label</label
                        >
                    </div>
                    <div class="flex-1">
                        <Input
                            v-model="bookingFee.booking_fee_label"
                            class="w-full"
                            placeholder="Booking Fee Label"
                            type="text"
                        />
                        <ValidationError
                            :errors="validationErrors.booking_fee_label"
                        />
                    </div>
                </div>
                <div class="flex flex-col tablet-md:flex-row gap-4">
                    <div class="basis-[248px] inline-flex items-center gap-1.5">
                        <label class="text-sm font-semibold text-base-100">
                            Booking Fee Percentage</label
                        >
                    </div>
                    <div class="flex-1">
                        <div class="flex">
                            <Input
                                v-model="bookingFee.booking_fee_percentage"
                                class="max-w-[256px] deposit-percentage rounded-r-[0] remove-spin-button"
                                placeholder="Booking Fee percentage"
                                type="number"
                            />
                            <span
                                class="border border-base-30 rounded-r px-3 font-medium py-2"
                                >%</span
                            >
                        </div>
                        <ValidationError
                            :errors="validationErrors.booking_fee_percentage"
                        />
                    </div>
                </div>
                <div class="flex flex-col tablet-md:flex-row gap-4">
                    <div class="basis-[248px] inline-flex items-center gap-1.5">
                        <label class="text-sm font-semibold text-base-100">
                            Booking Fee Tooltip</label
                        >
                    </div>
                    <div class="flex-1">
                        <Input
                            v-model="bookingFee.booking_fee_tooltip"
                            class="w-full"
                            placeholder="Card processing Fee: 3%"
                            type="text"
                        />
                        <ValidationError
                            :errors="validationErrors.booking_fee_tooltip"
                        />
                    </div>
                </div>
            </div>
            <div class="border-t border-base-20 pt-2"></div>
            <Button class="pt-2" @click.prevent="saveBookingFeeData"
                >Save</Button
            >
        </div>
        <PaymentUpgradeAlert
            v-if="!authStore.user.plansAndUsages.booking_fee"
            :padding="true"
            :buttonLabel="'Upgrade Now'"
        >
            Booking fee feature is not available in your current plan. Upgrade
            your plan to use this feature.</PaymentUpgradeAlert
        >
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
