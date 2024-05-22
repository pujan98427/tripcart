<script setup>
import { ref } from "vue";
import Input from "@/components/Input.vue";
import Button from "@/components/Button.vue";
import EyeOffSvg from "@/svgs/EyeOffSvg.vue";
import EyeSvg from "@/svgs/EyeSvg.vue";
let passwordTypePassword = ref(true);
</script>

<template>
    <div class=" ">
        <h2 class="text-3xl text-base-90">Change Password</h2>

        <p class="text-base-70 text-sm mt-2">
            Please enter your current password to change your password.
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
                        Current Password
                        <span class="text-alert-red">*</span></label
                    >
                </div>
                <div class="flex-1 relative">
                    <Input
                        class="w-full"
                        placeholder="********"
                        :type="passwordTypePassword ? 'password' : 'text'"
                    />
                    <span
                        v-if="!passwordTypePassword"
                        class="pw-icon absolute text-base-50 right-4 bottom-4 cursor-pointer"
                        @click="passwordTypePassword = !passwordTypePassword"
                    >
                        <EyeSvg class="stroke-base-50 w-5" />
                    </span>
                    <span
                        v-else
                        class="pw-icon absolute text-base-50 right-4 bottom-3 cursor-pointer"
                        @click="passwordTypePassword = !passwordTypePassword"
                    >
                        <EyeOffSvg class="stroke-base-50 w-5" />
                    </span>
                </div>
            </div>

            <!-- form field -->
            <div class="flex flex-col md:items-center md:flex-row gap-4">
                <div class="basis-[248px]">
                    <label
                        for="trip"
                        class="text-sm font-semibold text-base-100"
                    >
                        New Password
                        <span class="text-alert-red">*</span></label
                    >
                </div>
                <div class="flex-1 relative">
                    <Input
                        class="w-full"
                        placeholder="********"
                        :type="passwordTypePassword ? 'password' : 'text'"
                    />
                    <span
                        v-if="!passwordTypePassword"
                        class="pw-icon absolute text-base-50 right-4 bottom-4 cursor-pointer"
                        @click="passwordTypePassword = !passwordTypePassword"
                    >
                        <EyeSvg class="stroke-base-50 w-5" />
                    </span>
                    <span
                        v-else
                        class="pw-icon absolute text-base-50 right-4 bottom-3 cursor-pointer"
                        @click="passwordTypePassword = !passwordTypePassword"
                    >
                        <EyeOffSvg class="stroke-base-50 w-5" />
                    </span>
                </div>
            </div>
            <!-- form field -->
            <div class="flex flex-col md:items-center md:flex-row gap-4">
                <div class="basis-[248px]">
                    <label
                        for="trip"
                        class="text-sm font-semibold text-base-100"
                    >
                        Confirm New Password
                        <span class="text-alert-red">*</span></label
                    >
                </div>
                <div class="flex-1 relative">
                    <Input
                        class="w-full"
                        placeholder="********"
                        :type="passwordTypePassword ? 'password' : 'text'"
                    />
                    <span
                        v-if="!passwordTypePassword"
                        class="pw-icon absolute text-base-50 right-4 bottom-4 cursor-pointer"
                        @click="passwordTypePassword = !passwordTypePassword"
                    >
                        <EyeSvg class="stroke-base-50 w-5" />
                    </span>
                    <span
                        v-else
                        class="pw-icon absolute text-base-50 right-4 bottom-3 cursor-pointer"
                        @click="passwordTypePassword = !passwordTypePassword"
                    >
                        <EyeOffSvg class="stroke-base-50 w-5" />
                    </span>
                </div>
            </div>

            <!-- form field -->
            <div class="border-t border-base-30 pb-2"></div>

            <Button type="submit" class="px-6 py-1.5"> Update </Button>
        </form>
    </div>
</template>

<style scoped></style>
