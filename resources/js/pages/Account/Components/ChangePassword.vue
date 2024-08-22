<script setup lang="ts">
import { computed, onMounted, ref } from "vue";
import Input from "@/components/Input.vue";
import Button from "@/components/Button.vue";
import EyeOffSvg from "@/svgs/EyeOffSvg.vue";
import EyeSvg from "@/svgs/EyeSvg.vue";
import SpinnerSvg1 from "@/svgs/SpinnerSvg1.vue";
import { createToaster } from "@/toast";
import { PasswordUpdate } from "@/services/account/types";
import { useAccountStore } from "@/store/account.store";
import ValidationError from "@/components/ValidationError.vue";
import { useAuthStore } from "@/store/useAuthStore";

const toast = createToaster();
const store = useAccountStore();
const authStore = useAuthStore();

let revelOldPassword = ref(false);
let revelNewPassword = ref(false);
let revelNewPasswordC = ref(false);
const submitting = ref(false);
const password = ref<PasswordUpdate>(<PasswordUpdate>{});

interface PasswordErrorInterface {
    old_password: Array<string>;
    new_password: Array<string>;
    new_password_confirmation: Array<string>;
    site_password: Array<string>;
}

const validationErrors = ref<PasswordErrorInterface>(
    <PasswordErrorInterface>{},
);

async function changePassword() {
    submitting.value = true;
    try {
        const response = await store.dispatchChangePassword(password.value);
        if (response) {
            toast.success(response.data.message);
            password.value = <PasswordUpdate>{};
            await authStore.fetchUser();
        }
    } catch (error) {
        if (error.response.status === 422) {
            validationErrors.value = error.response.data.errors;
            toast.error(error.response.data.message);
        }
    } finally {
        submitting.value = false;
    }
}

const submittingSitePassword = ref(false);
const sitePassword = ref("");

async function changeSitePassword() {
    submittingSitePassword.value = true;
    try {
        const response = await store.dispatchChangeSitePassword({
            site_password: sitePassword.value,
        });
        if (response) {
            toast.success(response.data.message);
            await authStore.fetchUser();
        }
    } catch (error) {
        if (error.response.status === 422) {
            validationErrors.value = error.response.data.errors;
            toast.error(error.response.data.message);
        }
    } finally {
        submittingSitePassword.value = false;
    }
}

onMounted(() => {
    sitePassword.value = authStore.user?.agency?.site_password;
});
</script>

<template>
    <div class=" ">
        <h2 class="text-3xl text-base-90">
            {{ authStore.user.is_default_password ? "Set New" : "Change" }}
            Password
        </h2>

        <p class="text-base-70 text-sm mt-2">
            {{
                authStore.user.is_default_password
                    ? "Please set password for your account."
                    : "Please enter your current password to change your password."
            }}
        </p>
        <div
            class="border-t border-base-30 mt-6 mb-8 mx-[calc(50%_-_50vw)] w-screen"
        ></div>
        <form class="space-y-6" @submit.prevent="changePassword">
            <div
                class="flex flex-col md:items-center md:flex-row gap-4"
                v-if="!authStore.user.is_default_password"
            >
                <div class="basis-[248px]">
                    <label
                        for="trip"
                        class="text-sm font-semibold text-base-100"
                    >
                        Current Password<span class="text-alert-red">
                            *
                        </span></label
                    >
                </div>
                <div class="flex-1">
                    <div class="relative">
                        <Input
                            v-model="password.old_password"
                            class="w-full"
                            placeholder="********"
                            :type="revelOldPassword ? 'text' : 'password'"
                        />
                        <span
                            class="pw-icon absolute text-base-50 right-4 bottom-3 cursor-pointer"
                            @click="revelOldPassword = !revelOldPassword"
                        >
                            <EyeSvg
                                class="stroke-base-50 w-5"
                                v-if="revelOldPassword"
                            />
                            <EyeOffSvg class="stroke-base-50 w-5" v-else />
                        </span>
                    </div>
                    <!-- <ValidationError
                        v-if="validationErrors.old_password"
                        :errors="validationErrors.old_password"
                    /> -->
                </div>
            </div>

            <!-- form field -->
            <div class="flex flex-col md:items-center md:flex-row gap-4">
                <div class="basis-[248px]">
                    <label
                        for="trip"
                        class="text-sm font-semibold text-base-100"
                    >
                        New Password<span class="text-alert-red"> * </span>
                    </label>
                </div>
                <div class="flex-1">
                    <div class="relative">
                        <Input
                            v-model="password.new_password"
                            class="w-full"
                            placeholder="********"
                            :type="revelNewPassword ? 'text' : 'password'"
                        />
                        <span
                            class="pw-icon absolute text-base-50 right-4 bottom-3 cursor-pointer"
                            @click="revelNewPassword = !revelNewPassword"
                        >
                            <EyeSvg
                                class="stroke-base-50 w-5"
                                v-if="revelNewPassword"
                            />
                            <EyeOffSvg class="stroke-base-50 w-5" v-else />
                        </span>
                    </div>
                    <ValidationError :errors="validationErrors?.new_password" />
                </div>
            </div>
            <!-- form field -->
            <div class="flex flex-col md:items-center md:flex-row gap-4">
                <div class="basis-[248px]">
                    <label
                        for="trip"
                        class="text-sm font-semibold text-base-100"
                    >
                        Confirm New Password<span class="text-alert-red">
                            *
                        </span></label
                    >
                </div>
                <div class="flex-1">
                    <div class="relative">
                        <Input
                            v-model="password.new_password_confirmation"
                            class="w-full"
                            placeholder="********"
                            :type="revelNewPasswordC ? 'text' : 'password'"
                        />
                        <span
                            class="pw-icon absolute text-base-50 right-4 bottom-3 cursor-pointer"
                            @click="revelNewPasswordC = !revelNewPasswordC"
                        >
                            <EyeSvg
                                class="stroke-base-50 w-5"
                                v-if="revelNewPasswordC"
                            />
                            <EyeOffSvg class="stroke-base-50 w-5" v-else />
                        </span>
                    </div>
                    <ValidationError
                        :errors="validationErrors?.new_password_confirmation"
                    />
                </div>
            </div>

            <!-- form field -->
            <div class="border-t border-base-30 pb-2"></div>
            <Button type="submit" class="px-6 py-1.5 flex"
                ><spinner-svg1 v-if="submitting" class="mr-1 mt-0.5" /> Update
            </Button>
        </form>

        <form class="space-y-6 mt-8" @submit.prevent="changeSitePassword">
            <!-- form field -->
            <div class="flex flex-col md:items-center md:flex-row gap-4">
                <div class="basis-[248px]">
                    <label
                        for="trip"
                        class="text-sm font-semibold text-base-100"
                    >
                        Site Password<span class="text-alert-red"> * </span>
                    </label>
                </div>
                <div class="flex-1">
                    <div class="relative">
                        <Input
                            v-model="sitePassword"
                            class="w-full"
                            placeholder=""
                            type="text"
                        />
                    </div>
                    <ValidationError
                        :errors="validationErrors?.site_password"
                    />
                </div>
            </div>
            <div class="border-t border-base-30 pb-2"></div>
            <Button
                type="submit"
                :loading="submittingSitePassword"
                class="px-6 py-1.5 flex"
            >
                Update
            </Button>
        </form>
    </div>
</template>

<style scoped></style>
