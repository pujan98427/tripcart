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
                <div class="max-w-[1200px] pt-6 px-8 bg-white mx-auto">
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
                                    >
                                        Number of Travelers
                                    </label>
                                </div>
                                <div class="max-w-[152px]">
                                    <Input
                                        id="number_of_travelers"
                                        class="w-full"
                                        type="string"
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
                        </div>
                    </form>
                </div>
            </section>
        </main>
    </Layout>
</template>

<style>
.custom-payment-editor .codex-editor__redactor {
    padding-bottom: 100px !important;
}
</style>
