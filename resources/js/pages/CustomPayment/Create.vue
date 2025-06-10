<script setup lang="ts">
import Header from "@/components/Header.vue";
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import AlertBox from "@/components/AlertBox.vue";
import Input from "@/components/Input.vue";
import Editor from "@/components/Editor.vue";
import VSelect from "vue-select";
import "vue-select/dist/vue-select.css";
import VueDatePicker from "@vuepic/vue-datepicker";
import "@vuepic/vue-datepicker/dist/main.css";
import SelectField from "@/components/SelectField.vue";
import Button from "@/components/Button.vue";
import PreviewLink from "@/components/PreviewLink.vue";
import { ref, onBeforeMount, onMounted } from "vue";
import { CheckIcon } from "@heroicons/vue/20/solid";
import { customPayment } from "@/store/customPayment";
import ArrowLeftSvg from "@/svgs/ArrowLeftSvg.vue";
import SpinnerSvg1 from "@/svgs/SpinnerSvg1.vue";
import ValidationError from "@/components/ValidationError.vue";
import TableLoader from "@/components/TableLoader.vue";
import EmptyCase from "@/components/EmptyCase.vue";

const customPaymentService = customPayment();
const isCopied = ref(false);
onBeforeMount(async () => {
    customPaymentService.currentTab = "custom-booking";
    await customPaymentService.mapFields();
    if (customPaymentService.isUpdate) {
        window.scrollTo({
            top: document.body.scrollHeight,
            behavior: "smooth",
        });
    }
});

function copyToClipboard() {
    const inputText = document.getElementById("custom_payment_link");
    if (inputText) {
        inputText.select();
        inputText.setSelectionRange(0, inputText.value.length);
        try {
            const successful = document.execCommand("copy");
            if (!successful) {
                console.error("Failed to copy text");
            }
        } catch (err) {
            console.error("Error copying text to clipboard:", err);
        }
        isCopied.value = true;
        setTimeout(() => {
            isCopied.value = false;
        }, 3000);
    } else {
        console.error('Element with ID "custom_payment_link" not found.');
    }
}
</script>

<template>
    <Layout>
        <Header />
        <main>
            <AsideMenu />
            <section class="pl-[282px] overflow-x-hidden">
                <div class="max-w-[1139px] p-8  pr-16 laptop-md:pr-[92px] mx-auto">
                    <div class="flex items-center">
                        <router-link
                            :to="{ name: 'custom-payment' }"
                            class="hover:text-primary-100 border-r border-base-30 mr-4 pr-4"
                        >
                            <ArrowLeftSvg />
                        </router-link>
                        <h2 class="text-3xl">Custom Payment</h2>
                    </div>
                    <div class="border-b border-base-20 pt-6 mb-6"></div>
                    <form
                        @submit.prevent="customPaymentService.createPaymentLink"
                    >
                        <div
                            class="border-b border-base-20 pb-8 mb-8 space-y-6"
                        >
                            <div class="flex flex-col tablet-md:flex-row gap-4">
                                <div
                                    class="basis-[280px] inline-flex items-center gap-1.5"
                                >
                                    <label
                                        class="text-sm font-semibold text-base-100"
                                    >
                                        Payment Type
                                    </label>
                                </div>
                                <div class="max-w-[320px] w-full">
                                    <fieldset
                                        class="p-1 rounded flex items-center bg-base-20 space-x-1"
                                    >
                                        <span
                                            class="block flex-1"
                                            v-for="(
                                                tab, tabIndex
                                            ) in customPaymentService.paymentTabs"
                                            :key="tabIndex"
                                        >
                                            <input
                                                :id="tab.slug"
                                                name="payment_type"
                                                class="hidden peer"
                                                type="radio"
                                                :value="tab.slug"
                                                v-model="
                                                    customPaymentService.currentTab
                                                "
                                            />
                                            <label
                                                :for="tab.slug"
                                                class="gap-2 py-2 inline-block rounded cursor-pointer text-sm peer-checked:bg-white font-medium peer-checked:font-semibold peer-checked:text-primary-100 peer-checked:shadow-17 hover:shadow-17 hover:bg-white transition-all duration-300 w-full text-center ease-in-out px-4"
                                            >
                                                {{ tab.title }}
                                            </label>
                                        </span>
                                    </fieldset>
                                </div>
                            </div>
                            <AlertBox
                                class="mt-5"
                                v-if="customPaymentService.infoMessage"
                                >{{
                                    customPaymentService.infoMessage
                                }}</AlertBox
                            >
                            <div class="flex flex-col tablet-md:flex-row gap-4">
                                <div
                                    class="basis-[280px] inline-flex items-center gap-1.5"
                                >
                                    <label
                                        class="text-sm font-semibold text-base-100"
                                        for="custom_payment_title"
                                    >
                                        Title
                                    </label>
                                </div>
                                <div class="flex-1">
                                    <Input
                                        v-model="
                                            customPaymentService.formField.title
                                        "
                                        id="custom_payment_title"
                                        class="w-full"
                                        placeholder="Enter title here"
                                        type="text"
                                        required
                                    />
                                    <ValidationError
                                        :errors="
                                            customPaymentService
                                                .validationErrors?.title
                                        "
                                    />
                                </div>
                            </div>
                            <div
                                class="flex items-start flex-col tablet-md:flex-row gap-4"
                            >
                                <div
                                    class="basis-[280px] inline-flex items-center gap-1.5"
                                >
                                    <label
                                        class="text-sm font-semibold text-base-100"
                                    >
                                        Description
                                    </label>
                                </div>
                                <div class="flex-1 custom-payment-editor">
                                    <div
                                        class="border-t border-base-20 mb-2 min-h-[120px]"
                                    >
                                        <Editor
                                            v-if="
                                                !customPaymentService
                                                    .loadingStatus.mapping
                                            "
                                            :note="
                                                customPaymentService.formField
                                                    .description
                                            "
                                            @save-note="
                                                customPaymentService.saveDescription
                                            "
                                            :gallery-image-tool="true"
                                        />
                                        <ValidationError
                                            :errors="
                                                customPaymentService
                                                    .validationErrors
                                                    ?.description
                                            "
                                        />
                                    </div>
                                </div>
                            </div>
                            <div
                                class="flex flex-col tablet-md:flex-row gap-4"
                                v-if="
                                    customPaymentService.currentTab ==
                                    'custom-booking'
                                "
                                :class="{
                                    'pointer-events-none':
                                        customPaymentService.updateMode.booking,
                                }"
                            >
                                <div
                                    class="basis-[280px] inline-flex items-center gap-1.5"
                                >
                                    <label
                                        class="text-sm font-semibold text-base-100"
                                    >
                                        Choose Tour
                                    </label>
                                </div>
                                <div class="flex-1">
                                    <v-select
                                        :options="customPaymentService.trips"
                                        label="name"
                                        v-model="
                                            customPaymentService.formField.trip
                                        "
                                        :clearable="false"
                                        class="max-w-[512px] text-sm"
                                        placeholder="Select Tours"
                                        required
                                    >
                                        <template #no-options>
                                            <span></span>
                                        </template>
                                    </v-select>
                                    <ValidationError
                                        :errors="
                                            customPaymentService
                                                .validationErrors?.trip
                                        "
                                    />
                                </div>
                            </div>
                            <div
                                class="flex flex-col tablet-md:flex-row gap-4"
                                v-if="
                                    customPaymentService.currentTab ==
                                    'custom-booking'
                                "
                                :class="{
                                    'pointer-events-none':
                                        customPaymentService.updateMode.booking,
                                }"
                            >
                                <div
                                    class="basis-[280px] inline-flex items-center gap-1.5"
                                >
                                    <label
                                        class="text-sm font-semibold text-base-100"
                                    >
                                        Start Date
                                    </label>
                                </div>
                                <div class="flex-1">
                                    <vue-date-picker
                                        v-model="
                                            customPaymentService.dateSlot
                                                .start_at
                                        "
                                        :min-date="new Date()"
                                        placeholder="Select Date"
                                        :enable-time-picker="false"
                                        class="w-full max-w-[320px] text-sm"
                                        format="yyyy-MM-dd"
                                    />
                                    <ValidationError
                                        :errors="
                                            customPaymentService
                                                .validationErrors?.start_at
                                        "
                                    />
                                </div>
                            </div>
                            <div
                                class="flex flex-col tablet-md:flex-row gap-4"
                                v-if="
                                    customPaymentService.currentTab ==
                                    'custom-booking'
                                "
                                :class="{
                                    'pointer-events-none':
                                        customPaymentService.updateMode.booking,
                                }"
                            >
                                <div
                                    class="basis-[280px] inline-flex items-center gap-1.5"
                                >
                                    <label
                                        class="text-sm font-semibold text-base-100"
                                    >
                                        End Date
                                    </label>
                                </div>
                                <div class="flex-1">
                                    <vue-date-picker
                                        v-model="
                                            customPaymentService.dateSlot.end_at
                                        "
                                        :min-date="new Date()"
                                        placeholder="Select Date"
                                        :enable-time-picker="false"
                                        class="w-full max-w-[320px] text-sm"
                                        format="yyyy-MM-dd"
                                    />
                                    <ValidationError
                                        :errors="
                                            customPaymentService
                                                .validationErrors?.end_at
                                        "
                                    />
                                </div>
                            </div>
                            <div
                                class="flex flex-col tablet-md:flex-row gap-4"
                                v-if="
                                    customPaymentService.currentTab ==
                                    'custom-booking'
                                "
                                :class="{
                                    'pointer-events-none':
                                        customPaymentService.updateMode.booking,
                                }"
                            >
                                <div
                                    class="basis-[280px] inline-flex items-center gap-1.5"
                                >
                                    <label
                                        class="text-sm font-semibold text-base-100"
                                    >
                                        Time
                                    </label>
                                </div>
                                <div
                                    class="flex items-center min-w-[152px] rounded font-medium border px-1 border-base-30 h-11"
                                >
                                    <div>
                                        <input
                                            v-model="
                                                customPaymentService.timeSlot
                                                    .hour
                                            "
                                            @input="
                                                customPaymentService.validateTime(
                                                    'hour',
                                                )
                                            "
                                            class="rounded-l-lg pl-2 pr-1 w-9 openInput remove-spin-button placeholder-base-100"
                                            type="number"
                                            placeholder="--"
                                        />
                                        <span class="">:</span>
                                        <input
                                            v-model="
                                                customPaymentService.timeSlot
                                                    .minute
                                            "
                                            @input="
                                                customPaymentService.validateTime(
                                                    'minute',
                                                )
                                            "
                                            class="rounded-l-lg pl-2 pr-1 w-9 openInput remove-spin-button placeholder-base-100"
                                            type="number"
                                            placeholder="--"
                                        />
                                    </div>
                                    <SelectField
                                        v-model="
                                            customPaymentService.timeSlot
                                                .presenter
                                        "
                                        :lists="customPaymentService.timeSlots"
                                        valueKey="value"
                                        nameKey="title"
                                        class="w-fit min-w-[64px]"
                                        buttonClass="rounded-sm bg-[#eff1f5] text-base font-medium text-base-100 py-[6px] pl-3 pr-7 h-fit"
                                        listClass="!w-fit"
                                    />
                                    <ValidationError
                                        :errors="
                                            customPaymentService
                                                .validationErrors?.time
                                        "
                                    />
                                </div>
                            </div>
                            <div
                                class="flex flex-col tablet-md:flex-row gap-4"
                                v-if="
                                    customPaymentService.currentTab ==
                                    'custom-booking'
                                "
                                :class="{
                                    'pointer-events-none':
                                        customPaymentService.updateMode.booking,
                                }"
                            >
                                <div
                                    class="basis-[280px] inline-flex items-center gap-1.5"
                                >
                                    <label
                                        class="text-sm font-semibold text-base-100"
                                    >
                                        Number of Travelers
                                    </label>
                                </div>
                                <div class="max-w-[152px]">
                                    <Input
                                        v-model="
                                            customPaymentService.formField
                                                .max_travelers
                                        "
                                        id="number_of_travelers"
                                        class="w-full remove-spin-button"
                                        type="number"
                                        required
                                    />
                                    <ValidationError
                                        :errors="
                                            customPaymentService
                                                .validationErrors?.max_travelers
                                        "
                                    />
                                </div>
                            </div>
                            <div
                                class="flex flex-col tablet-md:flex-row gap-4"
                                v-if="
                                    customPaymentService.currentTab ==
                                    'custom-booking'
                                "
                                :class="{
                                    'pointer-events-none':
                                        customPaymentService.updateMode.booking,
                                }"
                            >
                                <div class="basis-[280px]">
                                    <label
                                        class="text-sm font-semibold text-base-100"
                                    >
                                        Payment Preference
                                    </label>
                                </div>

                                <div class="w-full flex-1">
                                    <div class="max-w-[350px]">
                                        <fieldset
                                            class="p-1 rounded flex items-center bg-base-20 space-x-1"
                                        >
                                            <span
                                                class="block flex-1"
                                                v-for="(
                                                    preference, preferenceIndex
                                                ) in customPaymentService.paymentPreferences"
                                                :key="preferenceIndex"
                                            >
                                                <input
                                                    v-model="
                                                        customPaymentService
                                                            .formField
                                                            .payment_type
                                                    "
                                                    :id="preference.slug"
                                                    name="payment_preference"
                                                    class="hidden peer"
                                                    type="radio"
                                                    :value="preference.value"
                                                />
                                                <label
                                                    :for="preference.slug"
                                                    class="gap-2 py-2 inline-block rounded cursor-pointer text-sm peer-checked:bg-white font-medium peer-checked:font-semibold peer-checked:text-primary-100 peer-checked:shadow-17 hover:shadow-17 hover:bg-white transition-all duration-300 w-full text-center ease-in-out px-4"
                                                >
                                                    {{ preference.title }}
                                                </label>
                                            </span>
                                            <ValidationError
                                                :errors="
                                                    customPaymentService
                                                        .validationErrors
                                                        ?.payment_type
                                                "
                                            />
                                        </fieldset>
                                    </div>

                                    <span
                                        class="mt-2 inline-block text-xs text-base-70"
                                        v-if="
                                            customPaymentService.formField
                                                .payment_type == 0
                                        "
                                    >
                                        {{
                                            customPaymentService.toolTips
                                                .GroupPayment
                                        }}
                                    </span>
                                    <span
                                        class="mt-2 inline-block text-xs text-base-70"
                                        v-else-if="
                                            customPaymentService.formField
                                                .payment_type == 1
                                        "
                                    >
                                        {{
                                            customPaymentService.toolTips
                                                .IndividualPayment
                                        }}
                                    </span>
                                </div>
                            </div>
                            <div
                                class="flex flex-col tablet-md:flex-row gap-4"
                                :class="{
                                    'pointer-events-none':
                                        (customPaymentService.currentTab ==
                                            'custom-booking' &&
                                            customPaymentService.updateMode
                                                .booking) ||
                                        (customPaymentService.currentTab ==
                                            'invoice' &&
                                            customPaymentService.updateMode
                                                .invoice),
                                }"
                            >
                                <div
                                    class="basis-[280px] inline-flex items-center gap-1.5"
                                >
                                    <label
                                        class="text-sm font-semibold text-base-100"
                                        for="custom_payment_price"
                                    >
                                        Price
                                    </label>
                                </div>
                                <div
                                    class="flex items-center gap-1.5 max-w-[152px] pl-1 rounded border border-base-30"
                                >
                                    <span
                                        class="flex items-center text-base-100 whitespace-nowrap py-0.5 px-3 min-h-[36px] rounded-sm bg-base-20 text-[13px] font-medium"
                                        >{{
                                            customPaymentService.currency
                                        }}</span
                                    >
                                    <Input
                                        v-model="
                                            customPaymentService.formField.price
                                        "
                                        id="custom_payment_price"
                                        class="w-full border-transparent"
                                        type="text"
                                        required
                                    />
                                    <ValidationError
                                        :errors="
                                            customPaymentService
                                                .validationErrors?.price
                                        "
                                    />
                                </div>
                            </div>
                        </div>
                        <div
                            class="border-b border-base-20 pb-8 mb-8"
                            :class="{
                                'pointer-events-none':
                                    (customPaymentService.currentTab ==
                                        'custom-booking' &&
                                        customPaymentService.updateMode
                                            .booking) ||
                                    (customPaymentService.currentTab ==
                                        'invoice' &&
                                        customPaymentService.updateMode
                                            .invoice),
                            }"
                        >
                            <h2
                                class="text-xl font-semibold text-base-100 mb-4"
                            >
                                Lead Traveler Details
                            </h2>
                            <div class="space-y-6">
                                <div
                                    class="flex flex-col tablet-md:flex-row gap-4"
                                >
                                    <div
                                        class="basis-[280px] inline-flex items-start gap-1.5"
                                    >
                                        <label
                                            class="text-sm font-semibold text-base-100"
                                        >
                                            Full Name
                                        </label>
                                    </div>
                                    <div class="flex-1">
                                        <div
                                            class="flex items-center flex-col tablet-md:flex-row gap-6"
                                        >
                                            <div>
                                                <label
                                                    for="traveler_first_name"
                                                    class="text-base-80 text-xs font-medium inline-block mb-1.5"
                                                    >First Name</label
                                                >
                                                <Input
                                                    v-model="
                                                        customPaymentService
                                                            .formField
                                                            .lead_traveler
                                                            .first_name
                                                    "
                                                    id="traveler_first_name"
                                                    class="w-full"
                                                    placeholder="Enter first name"
                                                    type="text"
                                                />
                                                <ValidationError
                                                    :errors="
                                                        customPaymentService
                                                            .validationErrors[
                                                            'lead_traveler.first_name'
                                                        ]
                                                    "
                                                />
                                            </div>
                                            <div>
                                                <label
                                                    for="traveler_last_name"
                                                    class="text-base-80 text-xs font-medium inline-block mb-1.5"
                                                    >Last Name</label
                                                >
                                                <Input
                                                    v-model="
                                                        customPaymentService
                                                            .formField
                                                            .lead_traveler
                                                            .last_name
                                                    "
                                                    id="traveler_last_name"
                                                    class="w-full"
                                                    placeholder="Enter last name"
                                                    type="text"
                                                />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div
                                    class="flex flex-col tablet-md:flex-row gap-4"
                                >
                                    <div
                                        class="basis-[280px] inline-flex items-center gap-1.5"
                                    >
                                        <label
                                            class="text-sm font-semibold text-base-100"
                                            for="traveler_email_address"
                                        >
                                            Email Address
                                        </label>
                                    </div>
                                    <div class="flex-1">
                                        <Input
                                            v-model="
                                                customPaymentService.formField
                                                    .lead_traveler.email
                                            "
                                            id="traveler_email_address"
                                            class="w-full"
                                            placeholder="Email address..."
                                            type="text"
                                        />
                                        <ValidationError
                                            :errors="
                                                customPaymentService
                                                    .validationErrors[
                                                    'lead_traveler.email'
                                                ]
                                            "
                                        />
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div
                            v-if="customPaymentService.paymentLink"
                            class="pb-8 mb-8 relative border-l-4 p-6 rounded border-primary-100 bg-primary-100/5 mt-5"
                        >
                            <div class="flex flex-col tablet-md:flex-row gap-4">
                                <div
                                    class="basis-[280px] inline-flex items-center gap-1.5"
                                >
                                    <label
                                        class="text-sm font-semibold text-base-100"
                                        for="payment_link"
                                    >
                                        Payment Link
                                    </label>
                                </div>
                                <div class="flex-1">
                                    <div class="relative">
                                        <Input
                                            id="custom_payment_link"
                                            class="w-full"
                                            type="text"
                                            readonly
                                            :value="
                                                customPaymentService.paymentLink
                                            "
                                        />
                                        <div
                                            class="flex absolute top-1/2 transform -translate-y-1/2 right-[14px]"
                                        >
                                            <PreviewLink
                                                :url="
                                                    customPaymentService.paymentLink
                                                "
                                                class=""
                                            />
                                        </div>
                                    </div>
                                    <button
                                        type="button"
                                        class="relative text-sm font-medium text-primary-100 mt-2 underline decoration-solid underline-offset-4 hover:underline-offset-[6px]"
                                        @click="copyToClipboard"
                                    >
                                        <CheckIcon
                                            class="w-4 h-4 inline-block absolute top-1/2 transform -translate-y-1/2 left-0"
                                            v-if="isCopied"
                                        />
                                        <span
                                            class="ml-0 transition-[margin]"
                                            :class="{ 'ml-6': isCopied }"
                                        >
                                            {{
                                                isCopied
                                                    ? "Copied to clipboard"
                                                    : "Click to Copy"
                                            }}
                                        </span>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <Button
                            button-type="submit"
                            class="flex py-3 px-6"
                            :disabled="
                                customPaymentService.loadingStatus.booking
                            "
                        >
                            <spinner-svg1
                                class="mr-1 mt-0.5"
                                v-if="
                                    customPaymentService.loadingStatus.booking
                                "
                            />
                            {{
                                customPaymentService.bookingCode
                                    ? "Update"
                                    : "Create Payment Link"
                            }}
                        </Button>
                    </form>
                    <!-- <EmptyCase v-if="!customPaymentService?.paymentList?.length" :title="customPaymentService.emptyMessage.title"> </EmptyCase> -->
                    <div
                        v-if="customPaymentService?.paymentList?.data?.length"
                        class="mt-8 border border-base-20 rounded-lg small-v-scroll overflow-x-auto overflow-y-hidden"
                    >
                        <table class="w-full rounded-lg">
                            <thead class="w-full">
                                <tr
                                    class="rounded-t-2xl bg-base-10 border-b border-base-20"
                                >
                                    <th
                                        class="px-6 py-3 text-base-70 text-left font-medium text-sm"
                                    >
                                        <span
                                            class="align-middle inline-flex items-center gap-1"
                                        >
                                            S.N
                                        </span>
                                    </th>
                                    <th
                                        class="px-6 py-3 border-b whitespace-nowrap text-left text-base-70 font-medium text-sm"
                                    >
                                        Name
                                    </th>

                                    <th
                                        class="px-6 py-3 border-b whitespace-nowrap text-left text-base-70 font-medium text-sm"
                                    >
                                        Email
                                    </th>
                                    <th
                                        class="px-6 py-3 text-base-70 font-medium text-sm"
                                    >
                                        Amount
                                    </th>

                                    <th
                                        class="px-6 py-3 text-base-70 font-medium text-sm"
                                    >
                                        Payment Date
                                    </th>
                                    <th
                                        class="px-6 py-3 text-base-70 font-medium text-sm"
                                    >
                                        Status
                                    </th>
                                    <th
                                        class="px-6 py-3 text-base-70 font-medium text-sm"
                                    ></th>
                                </tr>
                            </thead>
                            <tbody class="w-full">
                                <template
                                    v-for="(item, index) in customPaymentService
                                        .paymentList.data"
                                    :key="index"
                                >
                                    <tr v-for="(traveler, travelerIndex) in item.traveler_details" :key="travelerIndex"
                                        class="rounded-2xl border-b border-base-20 last:border-b-0"
                                    >
                                        <td
                                            class="px-6 py-4 relative font-medium text-sm text-primary-100 text-left align-middle"
                                        >
                                            {{ index + travelerIndex + 1 }}
                                        </td>
                                        <td
                                            class="px-6 py-4 whitespace-nowrap text-sm"
                                        >
                                            <router-link
                                                class="align-middle hover:text-primary-100 inline-block overflow-hidden"
                                                :to="{
                                                    name: 'custom-booking-show',
                                                    params: {
                                                        code: item.payment_code,
                                                    },
                                                }"
                                            >
                                                {{ traveler.name }}
                                            </router-link>
                                        </td>
                                        <td
                                            class="px-6 py-4 whitespace-nowrap text-sm"
                                        >
                                            {{ traveler.email }}
                                        </td>
                                        <td
                                            class="px-6 py-4 text-sm text-center whitespace-nowrap"
                                        >
                                            {{ item.currency }}{{ item.amount }}
                                        </td>

                                        <td
                                            class="px-6 py-4 text-sm text-center whitespace-nowrap"
                                        >
                                            {{ item.payment_date }}
                                        </td>
                                        <td
                                            class="px-6 py-4 text-center text-sm"
                                        >
                                            <span
                                                class="inline-block text-sm font-medium px-3 py-0.5 rounded-2xl capitalize whitespace-nowrap"
                                                :class="{
                                                    'text-alert-green bg-[#E6F5EE]':
                                                        item.status.toLowerCase() ===
                                                        'completed',
                                                    'text-alert-red bg-alert-red/10':
                                                        item.status.toLowerCase() ===
                                                        'pending',
                                                    'text-alert-yellow bg-alert-yellow/10':
                                                        item.status.toLowerCase() ===
                                                        'started',
                                                }"
                                            >
                                                {{ item.status }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="space-x-4">
                                                <router-link
                                                    class="align-middle hover:text-primary-100 inline-block overflow-hidden"
                                                    :to="{
                                                        name: 'custom-booking-show',
                                                        params: {
                                                            code: item.payment_code,
                                                        },
                                                    }"
                                                >
                                                    <PreviewLink />
                                                </router-link>
                                            </span>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        </main>
    </Layout>
</template>

<style>
.custom-payment-editor .codex-editor__redactor {
    padding-bottom: 30px !important;
}
</style>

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
