<script setup>
import { ref } from "vue";
import Input from "@/components/Input.vue";
import SelectField from "@/components/SelectField.vue";
import Button from "@/components/Button.vue";
import ButtonOutline from "@/components/ButtonOutline.vue";
import UserCheckSvg from "@/svgs/UserCheckSvg.vue";
import SwitchToggle from "@/components/SwitchToggle.vue";
import TripSvg from "@/svgs/TripSvg.vue";
import PinSvg from "@/svgs/PinSvg.vue";
import FileSvg from "@/svgs/FileSvg.vue";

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
        <h2 class="text-3xl text-base-90">Add New User</h2>

        <p class="text-base-70 text-sm mt-2">
            New user account creation and site access.
        </p>
        <div
            class="border-t border-base-30 my-6 w-[calc(100%_+_64px)] -ml-[32px]"
        ></div>
        <form class="space-y-6">
            <div class="flex flex-col md:items-center md:flex-row gap-4">
                <div class="basis-[248px]">
                    <label
                        for="trip"
                        class="text-sm font-semibold text-base-60"
                    >
                        Basic Information</label
                    >
                </div>
                <div
                    class="flex-1 space-y-6 border border-base-30 p-6 shadow-1 rounded-xl"
                >
                    <div class="">
                        <label
                            for="trip"
                            class="text-sm font-medium text-base-100"
                        >
                            Full Name</label
                        >
                        <Input
                            type="text"
                            class="mt-1.5"
                            placeholder="Name here..."
                        />
                    </div>
                    <div class="">
                        <label
                            for="trip"
                            class="text-sm font-medium text-base-100"
                        >
                            Email</label
                        >
                        <Input
                            type="url"
                            class="mt-1.5"
                            placeholder="Email Address..."
                        />
                    </div>
                    <div class="">
                        <label
                            for="trip"
                            class="text-sm font-medium text-base-100"
                        >
                            Designation (Optional)</label
                        >
                        <Input
                            type="text"
                            class="mt-1.5"
                            placeholder="Tour Manager"
                        />
                    </div>
                </div>
            </div>
            <!-- form field -->
            <div class="border-t border-base-30"></div>

            <!-- form field -->

            <div class="flex flex-col md:items-center md:flex-row gap-4">
                <div class="basis-[248px]">
                    <label
                        for="trip"
                        class="text-sm font-semibold text-base-60"
                    >
                        Permissions</label
                    >
                </div>
                <div
                    class="flex-1 space-y-6 border border-base-30 p-6 shadow-1 rounded-xl"
                >
                    <div class="">
                        <div class="flex items-center justify-between">
                            <label
                                for="trip"
                                class="text-sm inline-flex gap-2 font-medium text-base-100"
                            >
                                <span class="text-base-50">
                                    <UserCheckSvg />
                                </span>
                                Allow Admin Access</label
                            >
                            <SwitchToggle />
                        </div>

                        <div
                            class="bg-primary-10 rounded-lg text-sm text-base-80 mt-4 px-4 py-2.5"
                        >
                            Enabling this access will provide your team member
                            full access to your site.
                        </div>
                    </div>
                    <div class="flex items-center justify-between">
                        <label
                            for="trip"
                            class="text-sm inline-flex gap-2 font-medium text-base-100"
                        >
                            <span class="text-base-50">
                                <TripSvg />
                            </span>
                            Manage Tours</label
                        >
                        <SwitchToggle />
                    </div>
                    <div class="border-t border-base-30"></div>
                    <div class="flex items-center justify-between">
                        <label
                            for="trip"
                            class="text-sm inline-flex gap-2 font-medium text-base-100"
                        >
                            <span class="text-base-50">
                                <PinSvg />
                            </span>
                            Manage Posts</label
                        >
                        <SwitchToggle />
                    </div>
                    <div class="border-t border-base-30"></div>
                    <div class="flex items-center justify-between">
                        <label
                            for="trip"
                            class="text-sm inline-flex gap-2 font-medium text-base-100"
                        >
                            <span class="text-base-50">
                                <FileSvg />
                            </span>
                            Manage Pages</label
                        >
                        <SwitchToggle />
                    </div>
                </div>
            </div>

            <!-- form field -->

            <!-- form field -->
            <div class="border-t border-base-30 pb-2"></div>

            <Button type="submit" class="px-6 py-1.5"> Add New User </Button>
        </form>
    </div>
</template>

<style scoped></style>
