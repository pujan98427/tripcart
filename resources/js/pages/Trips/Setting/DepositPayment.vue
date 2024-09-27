<script setup lang="ts">
import Header from "@/components/Header.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import { onMounted, ref, watch } from "vue";
import Button from "@/components/Button.vue";
import Input from "@/components/Input.vue";
import RadioToggle from "@/components/RadioToggle.vue";
import { saveDepositPayment } from "@/services/trip";
import { createToaster } from "@/toast";
import { useAccountStore } from "@/store/account.store";
import ValidationError from "@/components/ValidationError.vue";
import Subdued from "@/components/Subdued.vue";
import SwitchToggle from "@/components/SwitchToggle.vue";

const toast = createToaster();
const depositType = ref("percentage");
const depositValue = ref("");
const acceptDepositPayment = ref(false);
const submitting = ref(false);
const store = useAccountStore();

const storeDepositPayment = async () => {
    try {
        submitting.value = true;
        const formData = {
            acceptDepositPayment: acceptDepositPayment.value,
            depositType: depositType.value,
            depositValue: depositValue.value,
        };
        const response = await saveDepositPayment(formData);
        if (response.status === 200) {
            toast.success(response.data.message);
            setOldDepositData(acceptDepositPayment.value ,depositType.value, depositValue.value);
        }
        validationErrors.value = {} as validationErrorsType;
    } catch (error) {
        validationErrors.value = error.response.data.errors;
        toast.error(error.response.data.message);
    } finally {
        submitting.value = false;
    }
};
const currency = ref("");
const oldDepositData = ref({
    acceptDepositPayment: false,
    type: "",
    value: "",
});
onMounted(async () => {
    // await store.dispatchGetAgencyProfile();
    if (
        store.companyProfile.deposit_type &&
        store.companyProfile.deposit_value
    ) {
        acceptDepositPayment.value = store.companyProfile.accept_deposit_payment;
        depositType.value = store.companyProfile.deposit_type;
        depositValue.value = store.companyProfile.deposit_value;
        setOldDepositData(
            store.companyProfile.accept_deposit_payment,
            store.companyProfile.deposit_type,
            store.companyProfile.deposit_value,
        );
    }
    currency.value = store.companyProfile.currency;
});

const setOldDepositData = (acceptDepositPayment ,type, value) => {
    oldDepositData.value = {
        acceptDepositPayment: acceptDepositPayment,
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

const validationErrors = ref<validationErrorsType>({
    depositType: [],
    depositValue: [],
});

interface validationErrorsType {
    depositType?: string[];
    depositValue?: string[];
}
</script>
<template>
    <Layout>
        <Header />
        <AsideMenu />
        <main
            class="pl-[282px] bg-white min-h-[calc(100vh_-_80px)] overflow-hidden"
        >
            <section class="max-w-[1139px] p-8 bg-white mx-auto">
                <h2 class="text-3xl text-base-90">Deposit Payment</h2>
                <Subdued>
                    Configure deposit payments during checkout, allowing customers to pay an initial deposit based on your settings, with the remaining balance due before the tour.
                </Subdued>
                <div
                    class="border-t border-base-30 my-6 mx-[calc(50%_-_50vw)] w-screen"
                ></div>
                 <div
                        class="bg-blue-50 border border-blue-500 px-6 py-4 rounded-2xl mb-6"

                    >
                        <div class="space-y-1">
                            <p class="text-sm pl-9 relative text-base-100">
                                <span
                                    class=" inline-block mr-4 align-text-bottom absolute left-0 top-0"
                                >
                                <svg class="h-5 w-5 text-blue-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
  <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a.75.75 0 000 1.5h.253a.25.25 0 01.244.304l-.459 2.066A1.75 1.75 0 0010.747 15H11a.75.75 0 000-1.5h-.253a.25.25 0 01-.244-.304l.459-2.066A1.75 1.75 0 009.253 9H9z" clip-rule="evenodd"></path>
</svg>
                                </span>
                                When you choose Percentage, the deposit is calculated based on the total value, while selecting Fixed Amount calculates the deposit per traveler. You can also override these deposit settings individually for each tour.
                            </p>

                        </div>
                    </div>

                <form class="space-y-6" @submit.prevent="storeDepositPayment">
                    <div class="flex flex-col tablet-md:flex-row gap-4">
                        <div
                            class="basis-[250px] inline-flex items-center gap-1.5"
                        >
                            <label
                                for="currency"
                                class="text-sm font-semibold text-base-100"
                            >
                                Accept Deposit Payment
                            </label>
                        </div>
                        <div class="w-full space-x-4">
                            <switch-toggle
                                v-model="acceptDepositPayment"
                            />
                        </div>
                    </div>

                    <div class="flex flex-col tablet-md:flex-row gap-4" v-if="acceptDepositPayment">
                        <div
                            class="basis-[250px] inline-flex items-center gap-1.5"
                        >
                            <label
                                for="currency"
                                class="text-sm font-semibold text-base-100"
                            >
                                Select Deposit Type
                            </label>
                        </div>
                        <div class="w-full space-x-4">
                            <RadioToggle
                                v-model="depositType"
                                name="customForm"
                                label="Percentage"
                                value="percentage"
                            ></RadioToggle>
                            <RadioToggle
                                v-model="depositType"
                                name="customForm"
                                label="Fixed Amount"
                                value="fixed_amount"
                            ></RadioToggle>

                            <ValidationError
                                :errors="validationErrors.depositType"
                            />
                        </div>
                    </div>

                    <div class="flex flex-col tablet-md:flex-row gap-4" v-if="acceptDepositPayment">
                        <div
                            class="basis-[250px] inline-flex items-center gap-1.5"
                        >
                            <label
                                for="currency"
                                class="text-sm font-semibold text-base-100"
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
                        <div class="w-full">
                            <div class="flex">
                                <span
                                    class="border border-base-30 rounded-l-lg px-3 font-medium py-2"
                                    v-if="depositType !== 'percentage'"
                                    >{{ currency }}</span
                                >
                                <Input
                                    v-model.number="depositValue"
                                    class="max-w-[256px] remove-spin-button"
                                    type="number"
                                    :class="
                                        depositType === 'percentage'
                                            ? 'rounded-r-[0]'
                                            : 'rounded-l-[0]'
                                    "
                                />
                                <span
                                    class="border border-base-30 rounded-r-lg px-3 font-medium py-2"
                                    v-if="depositType === 'percentage'"
                                    >%</span
                                >
                            </div>
                            <ValidationError
                                :errors="validationErrors.depositValue"
                            />
                        </div>
                    </div>
                    <div class="border-t border-base-20 mt-6 mb-8"></div>

                    <Button
                        :loading="submitting"
                        type="submit"
                        classes=" block  inline-flex"
                    >
                        Save
                    </Button>
                </form>
            </section>
        </main>
    </Layout>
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
