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
import { ref } from "vue";
import { CheckIcon } from "@heroicons/vue/20/solid";

const isCopied = ref(false);

function copyToClipboard() {
    const inputText = document.getElementById("custom_payment_link");

    inputText.select();
    inputText.setSelectionRange(0, 99999);
    navigator.clipboard.writeText(inputText.value);
    isCopied.value = true;
    setTimeout(() => {
        isCopied.value = false;
    }, 3000);
}
</script>

<template>
    <Layout>
        <Header />
        <main>
            <AsideMenu />
            <section class="pl-[282px] overflow-x-hidden">
                <div class="border-b border-base-20">
                    <div class="max-w-[1200px] p-8 bg-white mx-auto">
                        <h1 class="text-3xl">Custom Payment</h1>
                    </div>
                </div>
                <div class="max-w-[1200px] py-6 px-8 bg-white mx-auto">
                    <form>
                        <div class="border-b border-base-20 pb-8 mb-8">
                            <div class="flex flex-col tablet-md:flex-row gap-4">
                                <div
                                    class="basis-[200px] inline-flex items-center gap-1.5"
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
                                        <span class="block flex-1">
                                            <input
                                                id="payment_type_custom"
                                                name="payment_type"
                                                class="hidden peer"
                                                type="radio"
                                                value="custom"
                                            />
                                            <label
                                                for="payment_type_custom"
                                                class="gap-2 py-2 inline-block rounded cursor-pointer text-sm peer-checked:bg-white font-medium peer-checked:font-semibold peer-checked:text-primary-100 peer-checked:shadow-17 hover:shadow-17 hover:bg-white transition-all duration-300 w-full text-center ease-in-out px-4"
                                            >
                                                Custom Booking
                                            </label>
                                        </span>
                                        <span class="block flex-1">
                                            <input
                                                id="payment_type_invoice"
                                                name="payment_type"
                                                class="hidden peer"
                                                type="radio"
                                                value="invoice"
                                            />
                                            <label
                                                for="payment_type_invoice"
                                                class="gap-2 py-2 inline-block rounded cursor-pointer text-sm font-medium peer-checked:font-semibold peer-checked:text-primary-100 peer-checked:bg-white peer-checked:shadow-17 hover:shadow-17 hover:bg-white transition-all duration-300 w-full text-center ease-in-out px-4"
                                            >
                                                Invoice
                                            </label>
                                        </span>
                                    </fieldset>
                                </div>
                            </div>
                            <AlertBox class="mt-5">
                                With Custom Tours, tailor your trip by adjusting
                                dates, activities, or accommodations. Choose
                                between Custom Booking Payment or Invoice
                                Payment for added convenience.
                            </AlertBox>
                            <div
                                class="flex flex-col tablet-md:flex-row gap-4 mt-5"
                            >
                                <div
                                    class="basis-[200px] inline-flex items-center gap-1.5"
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
                                        id="custom_payment_title"
                                        class="w-full"
                                        placeholder="Enter title here"
                                        type="string"
                                    />
                                </div>
                            </div>
                            <div
                                class="flex items-start flex-col tablet-md:flex-row gap-4 mt-5"
                            >
                                <div
                                    class="basis-[200px] inline-flex items-center gap-1.5"
                                >
                                    <label
                                        class="text-sm font-semibold text-base-100"
                                    >
                                        Description
                                    </label>
                                </div>
                                <div class="flex-1 custom-payment-editor">
                                    <Editor
                                        :gallery-image-tool="true"
                                        :autofocus="true"
                                    />
                                </div>
                            </div>
                            <div
                                class="flex flex-col tablet-md:flex-row gap-4 mt-5"
                            >
                                <div
                                    class="basis-[200px] inline-flex items-center gap-1.5"
                                >
                                    <label
                                        class="text-sm font-semibold text-base-100"
                                    >
                                        Choose Tour
                                    </label>
                                </div>
                                <div class="flex-1">
                                    <v-select
                                        :clearable="false"
                                        class="max-w-[512px] text-sm"
                                        placeholder="Select Tours"
                                    >
                                        <template #no-options>
                                            <span></span>
                                        </template>
                                    </v-select>
                                </div>
                            </div>
                            <div
                                class="flex flex-col tablet-md:flex-row gap-4 mt-5"
                            >
                                <div
                                    class="basis-[200px] inline-flex items-center gap-1.5"
                                >
                                    <label
                                        class="text-sm font-semibold text-base-100"
                                    >
                                        Start Date
                                    </label>
                                </div>
                                <div class="flex-1">
                                    <vue-date-picker
                                        :min-date="new Date()"
                                        placeholder="Select Date"
                                        :enable-time-picker="false"
                                        class="w-full max-w-[320px] text-sm"
                                        format="yyyy-MM-dd"
                                    />
                                </div>
                            </div>
                            <div
                                class="flex flex-col tablet-md:flex-row gap-4 mt-5"
                            >
                                <div
                                    class="basis-[200px] inline-flex items-center gap-1.5"
                                >
                                    <label
                                        class="text-sm font-semibold text-base-100"
                                    >
                                        End Date
                                    </label>
                                </div>
                                <div class="flex-1">
                                    <vue-date-picker
                                        :min-date="new Date()"
                                        placeholder="Select Date"
                                        :enable-time-picker="false"
                                        class="w-full max-w-[320px] text-sm"
                                        format="yyyy-MM-dd"
                                    />
                                </div>
                            </div>
                            <div
                                class="flex flex-col tablet-md:flex-row gap-4 mt-5"
                            >
                                <div
                                    class="basis-[200px] inline-flex items-center gap-1.5"
                                >
                                    <label
                                        class="text-sm font-semibold text-base-100"
                                        for="custom_payment_time"
                                    >
                                        Time
                                    </label>
                                </div>
                                <div class="flex items-center gap-1.5">
                                    <div class="max-w-[152px] relative">
                                        <Input
                                            id="custom_payment_time"
                                            class="w-full pr-[90px]"
                                            placeholder="00:00"
                                            type="text"
                                        />
                                        <div
                                            class="absolute top-1/2 transform -translate-y-1/2 right-1 max-w-[70px] w-full"
                                        >
                                            <SelectField
                                                :lists="[
                                                    {
                                                        value: 'am',
                                                        label: 'AM',
                                                    },
                                                    {
                                                        value: 'pm',
                                                        label: 'PM',
                                                    },
                                                ]"
                                                valueKey="value"
                                                nameKey="label"
                                                class="time w-full custom-payment-time-listbox"
                                            />
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div
                                class="flex flex-col tablet-md:flex-row gap-4 mt-5"
                            >
                                <div
                                    class="basis-[200px] inline-flex items-center gap-1.5"
                                >
                                    <label
                                        class="text-sm font-semibold text-base-100"
                                    >
                                        Number of Travelers
                                    </label>
                                </div>
                                <div class="max-w-[152px]">
                                    <Input
                                        id="number_of_travelers"
                                        class="w-full"
                                        type="number"
                                    />
                                </div>
                            </div>
                            <div
                                class="flex flex-col tablet-md:flex-row gap-4 mt-5"
                            >
                                <div
                                    class="basis-[200px] inline-flex items-center gap-1.5"
                                >
                                    <label
                                        class="text-sm font-semibold text-base-100"
                                    >
                                        Payment Preference
                                    </label>
                                </div>
                                <div class="max-w-[350px] w-full">
                                    <fieldset
                                        class="p-1 rounded flex items-center bg-base-20 space-x-1"
                                    >
                                        <span class="block flex-1">
                                            <input
                                                id="payment_preference_group"
                                                name="payment_preference"
                                                class="hidden peer"
                                                type="radio"
                                                value="group"
                                            />
                                            <label
                                                for="payment_preference_group"
                                                class="gap-2 py-2 inline-block rounded cursor-pointer text-sm peer-checked:bg-white font-medium peer-checked:font-semibold peer-checked:text-primary-100 peer-checked:shadow-17 hover:shadow-17 hover:bg-white transition-all duration-300 w-full text-center ease-in-out px-4"
                                            >
                                                Group Payment
                                            </label>
                                        </span>
                                        <span class="block flex-1">
                                            <input
                                                id="payment_preference_individual"
                                                name="payment_preference"
                                                class="hidden peer"
                                                type="radio"
                                                value="individual"
                                            />
                                            <label
                                                for="payment_preference_individual"
                                                class="gap-2 py-2 inline-block rounded cursor-pointer text-sm font-medium peer-checked:font-semibold peer-checked:text-primary-100 peer-checked:bg-white peer-checked:shadow-17 hover:shadow-17 hover:bg-white transition-all duration-300 w-full text-center ease-in-out px-4"
                                            >
                                                Individual Payment
                                            </label>
                                        </span>
                                    </fieldset>
                                </div>
                            </div>
                            <div
                                class="flex flex-col tablet-md:flex-row gap-4 mt-5"
                            >
                                <div
                                    class="basis-[200px] inline-flex items-center gap-1.5"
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
                                        >USD $</span
                                    >
                                    <Input
                                        id="custom_payment_price"
                                        class="w-full border-transparent"
                                        type="text"
                                    />
                                </div>
                            </div>
                        </div>
                        <div class="border-b border-base-20 pb-8 mb-8">
                            <h2
                                class="text-xl font-semibold text-base-100 mb-4"
                            >
                                Lead Traveller Details
                            </h2>
                            <div class="flex flex-col tablet-md:flex-row gap-4">
                                <div
                                    class="basis-[200px] inline-flex items-start gap-1.5"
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
                                                for="traveller_first_name"
                                                class="text-base-80 text-xs mb-1.5"
                                                >First Name</label
                                            >
                                            <Input
                                                id="traveller_first_name"
                                                class="w-full"
                                                placeholder="Enter first name"
                                                type="string"
                                            />
                                        </div>
                                        <div>
                                            <label
                                                for="traveller_last_name"
                                                class="text-base-80 text-xs mb-1.5"
                                                >Last Name</label
                                            >
                                            <Input
                                                id="traveller_last_name"
                                                class="w-full"
                                                placeholder="Enter last name"
                                                type="string"
                                            />
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div
                                class="flex flex-col tablet-md:flex-row gap-4 mt-5"
                            >
                                <div
                                    class="basis-[200px] inline-flex items-center gap-1.5"
                                >
                                    <label
                                        class="text-sm font-semibold text-base-100"
                                        for="traveller_email_address"
                                    >
                                        Email Address
                                    </label>
                                </div>
                                <div class="flex-1">
                                    <Input
                                        id="traveller_email_address"
                                        class="w-full"
                                        placeholder="Email address..."
                                        type="string"
                                    />
                                </div>
                            </div>
                        </div>
                        <Button button-type="submit" class="py-3 px-6">
                            Create Payment Link
                        </Button>
                    </form>
                    <div
                        class="relative border-l-4 p-6 rounded border-primary-100 bg-primary-100/5 mt-5"
                    >
                        <div class="flex flex-col tablet-md:flex-row gap-4">
                            <div
                                class="basis-[200px] inline-flex items-center gap-1.5"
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
                                        type="string"
                                        readonly
                                        value="https://www.example.com"
                                    />
                                    <div
                                        class="flex absolute top-1/2 transform -translate-y-1/2 right-[14px]"
                                    >
                                        <PreviewLink :url="`#`" class="" />
                                    </div>
                                </div>
                                <button
                                    class="relative text-sm font-medium text-primary-100 mt-2 underline decoration-solid underline-offset-4 hover:underline-offset-[6px]"
                                    @click="copyToClipboard"
                                >
                                    <CheckIcon
                                        class="w-4 h-4 inline-block absolute top-1/2 transform -translate-y-1/2 left-0"
                                        v-if="isCopied"
                                    />
                                    <span class="ml-0 transition-[margin]" :class="{'ml-6':isCopied}"> Click to Copy </span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </Layout>
</template>

<style>
.custom-payment-editor .codex-editor__redactor {
    padding-bottom: 100px !important;
}
.custom-payment-time-listbox button {
    padding: 2px 28px 2px 12px;
    background-color: #eff1f5;
    height: 36px;
    border-color: transparent;
    font-size: 13px;
    font-weight: 500;
}
.custom-payment-time-listbox ul {
    width: fit-content;
}
</style>
