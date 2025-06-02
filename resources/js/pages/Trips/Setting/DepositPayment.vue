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
import AlertCircleSvg from "@/svgs/AlertCircleSvg.vue";
import AlertBox from "@/components/AlertBox.vue";
import { useAuthStore } from "@/store/useAuthStore";
import PaymentUpgradeAlert from "@/components/PaymentUpgradeAlert.vue";
import HelpToolSvg from "@/svgs/HelpToolSvg.vue";
import ToolTip from "@/components/ToolTip.vue";

const toast = createToaster();
const depositType = ref("percentage");
const depositValue = ref("");
const duePaymentReminder = ref("7");
const checkoutMessage = ref(
    "Please ensure the remaining payment is made by {payment_due_date} to confirm your booking.",
);
const acceptDepositPayment = ref(false);
const depositForLateBookings = ref(false);
const submitting = ref(false);
const store = useAccountStore();
const authStore = useAuthStore();

const storeDepositPayment = async () => {
    try {
        submitting.value = true;
        const formData = {
            acceptDepositPayment: acceptDepositPayment.value,
            depositType: depositType.value,
            depositValue: depositValue.value,
            duePaymentReminder: duePaymentReminder.value,
            checkoutMessage: checkoutMessage.value,
            depositForLateBookings: depositForLateBookings.value,
            discountOnFullPayment: discountOnFullPayment.value,
            discountOnFullPaymentValue: discountOnFullPaymentValue.value,
            discountOnFullPaymentDescription:
                discountOnFullPaymentDescription.value,
        };
        const response = await saveDepositPayment(formData);
        if (response.status === 200) {
            toast.success(response.data.message);
            setOldDepositData(
                acceptDepositPayment.value,
                depositType.value,
                depositValue.value,
                duePaymentReminder.value,
                checkoutMessage.value,
                depositForLateBookings.value,
            );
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
    duePaymentReminder: "",
    checkoutMessage: "",
    depositForLateBookings: false,
});

//discount on full payment fields
const discountOnFullPayment = ref(false);
const discountOnFullPaymentValue = ref(null);
const discountOnFullPaymentDescription = ref("");

onMounted(async () => {
    await store.dispatchGetAgencyProfile();
    if (
        store.companyProfile.deposit_type &&
        store.companyProfile.deposit_value
    ) {
        acceptDepositPayment.value =
            store.companyProfile.accept_deposit_payment;
        depositType.value = store.companyProfile.deposit_type;
        depositValue.value = store.companyProfile.deposit_value;
        duePaymentReminder.value =
            store.companyProfile.due_payment_reminder || "7";
        checkoutMessage.value =
            store.companyProfile.checkout_message ||
            "Please ensure the remaining payment is made by {payment_due_date} to confirm your booking.";
        depositForLateBookings.value =
            store.companyProfile.deposit_for_late_bookings;
        setOldDepositData(
            store.companyProfile.accept_deposit_payment,
            store.companyProfile.deposit_type,
            store.companyProfile.deposit_value,
            store.companyProfile.due_payment_reminder,
            store.companyProfile.checkout_message ||
                "Please ensure the remaining payment is made by {payment_due_date} to confirm your booking.",
            store.companyProfile.deposit_for_late_bookings,
        );
    }
    currency.value = store.companyProfile.currency;

    // discount on full payment
    discountOnFullPayment.value =
        store.companyProfile.discount_on_full_payment || false;
    discountOnFullPaymentValue.value =
        store.companyProfile.discount_on_full_payment_value || "";
    discountOnFullPaymentDescription.value =
        store.companyProfile.discount_on_full_payment_description || "";
});

const setOldDepositData = (
    acceptDepositPayment,
    type,
    value,
    duePaymentReminder,
    checkoutMessage,
    depositForLateBookings,
) => {
    oldDepositData.value = {
        acceptDepositPayment: acceptDepositPayment,
        type: type,
        value: value,
        duePaymentReminder: duePaymentReminder || "7",
        checkoutMessage:
            checkoutMessage ||
            "Please ensure the remaining payment is made by {payment_due_date} to confirm your booking.",
        depositForLateBookings: depositForLateBookings,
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
    duePaymentReminder: [],
    checkoutMessage: [],
    depositForLateBookings: [],
    discountOnFullPaymentValue: [],
});

interface validationErrorsType {
    depositType?: string[];
    depositValue?: string[];
    duePaymentReminder?: string[];
    checkoutMessage?: string[];
    depositForLateBookings?: string[];
    discountOnFullPaymentValue?: string[];
}
</script>
<template>
    <Layout>
        <Header />
        <AsideMenu />
        <main
            class="pl-[282px] bg-white min-h-[calc(100vh_-_80px)] overflow-hidden"
        >
            <section class="relative">
                <div class="max-w-[1200px] w-full mx-auto p-8">
                    <h2 class="text-3xl text-base-90">Deposit Payment</h2>
                    <Subdued>
                        Configure deposit payments during checkout. Customers
                        can pay part of the total upfront based on your
                        settings, with the remaining balance due before the tour
                        starts.
                    </Subdued>

                    <PaymentUpgradeAlert
                        v-if="!authStore.user.plansAndUsages.deposit_payment"
                        :buttonLabel="'Upgrade Now'"
                    >
                        Deposit Payment feature is not available in your current
                        plan. Upgrade your plan to use this
                        feature.</PaymentUpgradeAlert
                    >
                    <div
                        class="border-t border-base-30 my-6 mx-[calc(50%_-_50vw)] w-screen"
                    ></div>

                    <AlertBox class="mb-6">
                        Select <b>Percentage</b> to calculate the deposit as a
                        percentage of the total booking cost. Choose
                        <b>Fixed Amount</b> to apply a set deposit per traveler.
                        <br />
                        For example, if the total booking cost is $1,000 for 2
                        travelers:
                        <ul class="list-disc list-inside pl-3">
                            <li>
                                <b>Percentage (20%)</b> will apply a $200
                                deposit.
                            </li>
                            <li>
                                <b>Fixed Amount ($200)</b> will apply a $400
                                deposit ($200 per traveler).
                            </li>
                        </ul>
                    </AlertBox>

                    <form
                        class="space-y-6"
                        @submit.prevent="storeDepositPayment"
                    >
                        <div class="flex flex-col tablet-md:flex-row gap-4">
                            <div class="min-w-[339px]">
                                <label
                                    for="currency"
                                    class="text-sm font-semibold text-base-100"
                                >
                                    Accept Deposit Payment
                                </label>
                            </div>
                            <div class="flex-1">
                                <switch-toggle v-model="acceptDepositPayment" />
                            </div>
                        </div>

                        <div v-if="acceptDepositPayment">
                            <div
                                class="space-y-5 p-6 bg-base-10 border border-base-20 rounded-lg"
                            >
                                <div
                                    class="flex flex-col tablet-md:flex-row gap-4"
                                >
                                    <div
                                        class="basis-[313px] w-full inline-flex items-center gap-1.5"
                                    >
                                        <label
                                            for="currency"
                                            class="text-sm font-semibold text-base-100"
                                        >
                                            Select Deposit Type
                                        </label>
                                    </div>
                                    <div
                                        class="flex-1 flex items-center space-x-4"
                                    >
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
                                            :errors="
                                                validationErrors.depositType
                                            "
                                        />
                                    </div>
                                </div>
                                <div
                                    class="flex flex-col tablet-md:flex-row gap-4"
                                >
                                    <div
                                        class="basis-[313px] w-full inline-flex items-center gap-1.5"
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
                                    <div class="flex-1 max-w-[190px]">
                                        <div
                                            class="flex items-center gap-1.5 bg-white px-1 rounded border border-base-30"
                                        >
                                            <span
                                                class="flex items-center text-base-100 whitespace-nowrap py-[10px] px-3 rounded-sm bg-base-20 text-[13px] font-medium"
                                                v-if="
                                                    depositType !== 'percentage'
                                                "
                                                >{{ currency }}</span
                                            >
                                            <Input
                                                v-model.number="depositValue"
                                                :placeholder="
                                                    depositType === 'percentage'
                                                        ? '20'
                                                        : '200'
                                                "
                                                class="w-full border-transparent"
                                                type="text"
                                            />
                                            <span
                                                class="flex items-center text-base-100 whitespace-nowrap py-[10px] px-3 rounded-sm bg-base-20 text-[10px] font-medium"
                                                v-if="
                                                    depositType === 'percentage'
                                                "
                                                >%</span
                                            >
                                        </div>
                                        <ValidationError
                                            :errors="
                                                validationErrors.depositValue
                                            "
                                        />
                                    </div>
                                </div>
                                <div
                                    class="border-t border-base-20 mt-6 mb-8"
                                ></div>
                                <div
                                    class="flex flex-col tablet-md:flex-row gap-4"
                                >
                                    <div
                                        class="basis-[313px] w-full inline-flex items-center gap-1.5"
                                    >
                                        <label
                                            for="currency"
                                            class="flex items-center gap-1 text-sm font-semibold text-base-100"
                                        >
                                            Final Payment Due In

                                            <span
                                                class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                                            >
                                                <HelpToolSvg />
                                                <ToolTip
                                                    class="!z-[99999]"
                                                    :centerMode="true"
                                                    :bottomMode="true"
                                                >
                                                Set how many days before the tour start date the remaining payment must be completed.
                                                </ToolTip>
                                            </span>
                                        </label>
                                    </div>
                                    <div class="flex-1">
                                        <div class="flex max-w-[155px]">
                                            <div
                                                class="bg-base-20 rounded w-full"
                                            >
                                                <Input
                                                    v-model.number="
                                                        duePaymentReminder
                                                    "
                                                    class="remove-spin-button max-w-[80px] !rounded border-r-0 !rounded-r-[0]"
                                                    type="number"
                                                />
                                                <label
                                                    class="text-sm py-2.5 px-3.5"
                                                    for=""
                                                    >Day(s)</label
                                                >
                                            </div>
                                        </div>
                                        <ValidationError
                                            :errors="
                                                validationErrors.duePaymentReminder
                                            "
                                        />
                                    </div>
                                </div>
                                <div
                                    class="flex flex-col tablet-md:flex-row gap-4"
                                >
                                    <div
                                        class="basis-[313px] w-full inline-flex items-center gap-1.5"
                                    >
                                        <label
                                            for="currency"
                                            class="text-sm font-semibold relative text-base-100"
                                        >
                                            Deposit Message at Checkout
                                            <span
                                                class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                                            >
                                                <HelpToolSvg />
                                                <ToolTip
                                                    class="!z-[99999]"
                                                    :centerMode="true"
                                                    :bottomMode="true"
                                                >
                                                    This message is shown at
                                                    checkout to let customers
                                                    know when the remaining
                                                    payment is due. Use
                                                    {payment_due_date} to
                                                    automatically display the
                                                    due date. The message will
                                                    be hidden if "Allow Deposit
                                                    for Last-Minute Bookings" is
                                                    enabled, as the booking
                                                    falls within the final
                                                    payment period and requires
                                                    full payment upfront.
                                                </ToolTip>
                                            </span>
                                        </label>
                                    </div>
                                    <div class="flex-1">
                                        <Input
                                            v-model.text="checkoutMessage"
                                            class="remove-spin-button rounded-r-[0]"
                                            type="text"
                                        />
                                        <ValidationError
                                            :errors="
                                                validationErrors.checkoutMessage
                                            "
                                        />
                                    </div>
                                </div>
                                <div
                                    class="flex flex-col tablet-md:flex-row gap-4"
                                >
                                    <div
                                        class="basis-[313px] w-full inline-flex items-center gap-1.5"
                                    >
                                        <label
                                            for="currency"
                                            class="flex items-center gap-1 text-sm font-semibold text-base-100"
                                        >
                                            Allow Deposit for Last-Minute
                                            Bookings

                                            <span
                                                class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                                            >
                                                <HelpToolSvg />
                                                <ToolTip
                                                    class="!z-[99999]"
                                                    :centerMode="true"
                                                    :bottomMode="true"
                                                >
                                                    Enable this option to allow
                                                    deposit payments for
                                                    last-minute bookings made
                                                    within the "Final Payment
                                                    Due In" period. If disabled,
                                                    customers will be required
                                                    to pay the full amount at
                                                    checkout.
                                                </ToolTip>
                                            </span>
                                        </label>
                                    </div>
                                    <div
                                        class="flex flex-1 items-center w-full space-x-4"
                                    >
                                        <switch-toggle
                                            v-model="depositForLateBookings"
                                        />
                                    </div>
                                </div>
                            </div>
                        </div>

                        <template v-if="acceptDepositPayment">
                            <div
                                class="border-t border-base-20 mt-6 mb-8"
                            ></div>
                            <div class="flex flex-col tablet-md:flex-row gap-4">
                                <div class="min-w-[339px]">
                                    <label
                                        class="flex items-center gap-1 text-sm font-semibold text-base-100"
                                        for="package_type"
                                        >Discount on Full Payment
                                        <span
                                            class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                                        >
                                            <HelpToolSvg />
                                            <ToolTip
                                                class="!z-[99999]"
                                                :centerMode="true"
                                                :bottomMode="true"
                                            >
                                                Offer travelers a discount when
                                                they pay the full trip amount
                                                while booking. Enable to set a
                                                discount percentage.
                                            </ToolTip>
                                        </span>
                                    </label>
                                </div>
                                <div class="flex-1">
                                    <SwitchToggle
                                        v-model="discountOnFullPayment"
                                    />
                                </div>
                            </div>
                            <div
                                class="space-y-5 p-6 bg-base-10 border border-base-20 rounded-lg"
                                v-if="discountOnFullPayment"
                            >
                                <div
                                    class="flex flex-col tablet-md:flex-row gap:4 md:gap-8"
                                >
                                    <div
                                        class="basis-[280px] inline-flex items-center gap-1.5"
                                    >
                                        <label
                                            for="currency"
                                            class="flex items-center gap-1 text-sm font-semibold text-base-100"
                                        >
                                            Discount
                                            <span
                                                class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                                            >
                                                <HelpToolSvg />
                                                <ToolTip
                                                    class="!z-[99999]"
                                                    :centerMode="true"
                                                    :bottomMode="true"
                                                >
                                                    Enter the full payment
                                                    discount percentage
                                                    travelers will receive.
                                                </ToolTip>
                                            </span>
                                        </label>
                                    </div>
                                    <div class="flex-1">
                                        <div
                                            class="flex items-center bg-white gap-1.5 max-w-[320px] px-1 rounded border border-base-30"
                                        >
                                            <span
                                                v-if="
                                                    depositType !==
                                                        'percentage' &&
                                                    currency.length > 0
                                                "
                                                class="flex items-center text-base-100 whitespace-nowrap py-0.5 px-3 min-h-[36px] rounded-sm bg-base-20 text-[13px] font-medium"
                                                >{{ currency }}</span
                                            >
                                            <Input
                                                id="full_payment_discount"
                                                class="w-full border-transparent h-[42px] remove-spin-button"
                                                type="number"
                                                v-model="
                                                    discountOnFullPaymentValue
                                                "
                                            />
                                            <span
                                                class="flex items-center text-base-100 whitespace-nowrap py-0.5 px-3 min-h-[36px] rounded-sm bg-base-20 text-[13px] font-medium"
                                                >%</span
                                            >
                                        </div>
                                        <ValidationError
                                            :errors="
                                                validationErrors.discountOnFullPaymentValue
                                            "
                                        />
                                    </div>
                                </div>
                                <div
                                    class="flex flex-col tablet-md:flex-row gap:4 md:gap-8"
                                >
                                    <div
                                        class="basis-[280px] inline-flex items-center gap-1.5"
                                    >
                                        <label
                                            for="currency"
                                            class="flex items-center gap-1 text-sm font-medium text-base-100"
                                        >
                                            Description
                                            <span
                                                class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                                            >
                                                <HelpToolSvg />
                                                <ToolTip
                                                    class="!z-[99999]"
                                                    :centerMode="true"
                                                    :bottomMode="true"
                                                >
                                                    Provide additional details
                                                    about the discount, such as
                                                    eligibility, terms, or
                                                    restrictions.
                                                </ToolTip>
                                            </span>
                                        </label>
                                    </div>
                                    <div class="flex-1">
                                        <div
                                            class="flex items-center bg-white gap-1.5 px-1 rounded border border-base-30"
                                        >
                                            <Input
                                                id="full_payment_discount"
                                                class="w-full border-transparent h-[42px] remove-spin-button"
                                                type="text"
                                                v-model="
                                                    discountOnFullPaymentDescription
                                                "
                                            />
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </template>
                        <div class="border-t border-base-20 mt-6 mb-8"></div>

                        <Button
                            :loading="submitting"
                            type="submit"
                            classes=" block  inline-flex"
                        >
                            Save
                        </Button>
                    </form>
                </div>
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
