<script setup>
import { ref } from "vue";
import Input from "@/components/Input.vue";
import SelectField from "@/components/SelectField.vue";
import Button from "@/components/Button.vue";
import ButtonOutline from "@/components/ButtonOutline.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";

const countryCode = ref([
    {
        code: "+977 ",
        slug: "nepal",
    },
    {
        code: " +91",
        slug: "India",
    },
]);
const countryList = ref([
    {
        name: "Nepal ",
        slug: "nepal",
    },
    {
        name: " India",
        slug: "India",
    },
    {
        name: " India",
        slug: "India",
    },
]);
</script>

<template>
    <div class=" ">
        <h2 class="text-3xl text-base-90">Company Profile</h2>

        <p class="text-base-70 text-sm mt-2">
            Settings and options for your company.
        </p>
        <div
            class="border-t border-base-30 my-6 w-[calc(100%_+_64px)] -ml-[32px]"
        ></div>
        <form class="space-y-6">
            <div class="flex flex-col md:items-center md:flex-row gap-4">
                <div class="basis-[248px]">
                    <label
                        for="trip"
                        class="text-sm font-semibold text-base-100"
                    >
                        Business Name</label
                    >
                </div>
                <div class="flex-1">
                    <Input
                        type="text"
                        class=""
                        placeholder="Company name here..."
                    />
                </div>
            </div>

            <!-- form field -->
            <div class="flex md:items-center flex-col md:flex-row gap-4">
                <div class="basis-[248px]">
                    <label
                        for="trip"
                        class="text-sm font-semibold text-base-100"
                    >
                        Phone Number</label
                    >
                </div>
                <div class="flex-1 5">
                    <div class="flex max-w-[419px] w-full">
                        <SelectField
                            :lists="countryCode"
                            valueKey="slug"
                            nameKey="code"
                            v-model="countryCode.code"
                            class="max-w-[108px] w-full rounded-r-0"
                        />
                        <Input
                            type="number"
                            class="-ml-2.5 relative !rounded-l-[0]"
                            placeholder="Phone number"
                        />
                    </div>
                </div>
            </div>
            <!-- form field -->
            <div class="flex flex-col md:flex-row gap-4">
                <div class="basis-[248px]">
                    <label
                        for="trip"
                        class="text-sm font-semibold text-base-100"
                    >
                        Address</label
                    >
                </div>
                <div class="flex-1 space-y-4">
                    <div class="flex gap-6">
                        <div class="flex-1">
                            <label
                                for="trip"
                                class="text-sm font-medium text-base-90"
                            >
                                Address 1</label
                            >
                            <Input
                                type="text"
                                class="mt-1.5"
                                placeholder="Enter address"
                            />
                        </div>
                        <div class="flex-1">
                            <label
                                for="trip"
                                class="text-sm font-medium text-base-90"
                            >
                                Address 2</label
                            >
                            <Input
                                type="url"
                                class="mt-1.5"
                                placeholder="Enter address"
                            />
                        </div>
                    </div>
                    <div class="flex gap-6">
                        <div class="flex-1">
                            <label
                                for="trip"
                                class="text-sm font-medium text-base-90"
                            >
                                City</label
                            >
                            <Input
                                type="text"
                                class="mt-1.5"
                                placeholder="Enter address"
                            />
                        </div>
                        <div class="flex-1">
                            <label
                                for="trip"
                                class="text-sm font-medium text-base-90"
                            >
                                State</label
                            >
                            <Input
                                type="url"
                                class="mt-1.5"
                                placeholder="Enter address"
                            />
                        </div>
                    </div>
                    <div class="flex gap-6">
                        <div class="flex-1">
                            <label
                                for="trip"
                                class="text-sm font-medium text-base-90"
                            >
                                Country</label
                            >
                            <SelectField
                                :lists="countryList"
                                valueKey="slug"
                                nameKey="name"
                                v-model="countryList.name"
                                class=""
                            />
                        </div>
                        <div class="flex-1 gap-6">
                            <label
                                for="trip"
                                class="text-sm font-medium text-base-90"
                            >
                                Zip Code</label
                            >
                            <Input
                                type="url"
                                class="mt-1.5"
                                placeholder="Enter address"
                            />
                        </div>
                    </div>
                </div>
            </div>
            <!-- form field -->
            <div class="border-t border-base-30 pb-2"></div>

            <Button type="submit" class="px-6 py-1.5"> Update </Button>
        </form>
    </div>
</template>

<style scoped></style>
