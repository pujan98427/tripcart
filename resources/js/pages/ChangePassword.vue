<script setup lang="ts">
import Header from "@/components/Header.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import Layout from "@/layouts/Layout.vue";
import axios, { AxiosError, AxiosResponse } from "axios";
import { ref } from "vue";

interface PasswordChangeInterface {
    old_password: string;
    new_password: string;
    new_password_confirmation: string;
}

const pass = ref<PasswordChangeInterface>({
    old_password: "",
    new_password: "",
    new_password_confirmation: "",
});

interface PasswordErrorInterface {
    old_password: Array<string>;
    new_password: Array<string>;
    new_password_confirmation: Array<string>;
}

const passError = ref<PasswordErrorInterface>({
    old_password: [],
    new_password: [],
    new_password_confirmation: [],
});

function changePassword(): void {
    axios
        .post(`/api/v1/auth/password-change`, pass.value)
        .then((response: AxiosResponse) => {
            window.alert("Password changed");
            pass.value = {
                old_password: "",
                new_password: "",
                new_password_confirmation: "",
            };
        })
        .catch((error: AxiosError) => {
            if (error.response.status === 422) {
                // @ts-expect-error
                passError.value = error.response.data.errors;
            }
        });
}
</script>

<template>
    <Layout>
        <Header />
        <main class="flex h-full relative">
            <AsideMenu />
            <section class="pl-8 flex-1 h-full relative p-8 overflow-hidden">
                <div class="max-w-[1200px] ml-auto mr-auto">
                    <form
                        @submit.prevent="changePassword"
                        class="text-left shadow-3 bg-white p-8 rounded-2xl"
                    >
                        <div
                            class="flex tablet-md:items-center flex-col tablet-md:flex-row gap-4"
                        >
                            <div class="flex-1">
                                <label
                                    for="current_password"
                                    class="text-sm font-semibold text-base-100"
                                    >Old Password</label
                                >
                            </div>
                            <div
                                class="tablet-md:max-w-[420px] xl:max-w-[645px] w-full"
                            >
                                <input
                                    class="rounded-lg py-2.5 px-4 shadow-1 h-11 border border-dark w-full text-sm text-base-100 placeholder-base-100"
                                    type="password"
                                    placeholder="********"
                                    id="current_password"
                                    name="password"
                                    v-model="pass.old_password"
                                />
                                <div
                                    class="space-y-2"
                                    role="alert"
                                    v-if="passError?.old_password?.length"
                                >
                                    <span
                                        class="text-red-500 italic text-sm"
                                        v-for="(
                                            error, index
                                        ) in passError.old_password"
                                        :key="index"
                                    >
                                        {{ error }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="separator my-6 border-t border-light"></div>
                        <div
                            class="flex tablet-md:items-center flex-col tablet-md:flex-row gap-4"
                        >
                            <div class="flex-1">
                                <label
                                    for="new_password"
                                    class="text-sm font-semibold text-base-100"
                                    >New Password</label
                                >
                            </div>
                            <div
                                class="tablet-md:max-w-[420px] xl:max-w-[645px] w-full"
                            >
                                <input
                                    class="rounded-lg py-2.5 px-4 shadow-1 h-11 border border-dark w-full text-sm text-base-100 placeholder-base-100"
                                    type="password"
                                    placeholder="*********"
                                    id="new_password"
                                    name="new password"
                                    v-model="pass.new_password"
                                />
                                <div
                                    class="space-y-2"
                                    role="alert"
                                    v-if="passError?.new_password?.length"
                                >
                                    <span
                                        class="text-red-500 italic text-sm"
                                        v-for="(
                                            error, index
                                        ) in passError.new_password"
                                        :key="index"
                                    >
                                        {{ error }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="separator my-6 border-t border-light"></div>
                        <div
                            class="flex tablet-md:items-center flex-col tablet-md:flex-row gap-4"
                        >
                            <div class="flex-1">
                                <label
                                    for="confirm_password"
                                    class="text-sm font-semibold text-base-100"
                                    >Confirm Password</label
                                >
                            </div>
                            <div
                                class="tablet-md:max-w-[420px] xl:max-w-[645px] w-full"
                            >
                                <input
                                    class="rounded-lg py-2.5 px-4 shadow-1 h-11 border border-dark w-full text-sm text-base-100 placeholder-base-100"
                                    type="password"
                                    placeholder="********"
                                    id="confirm_password"
                                    name="confirm password"
                                    v-model="pass.new_password_confirmation"
                                />
                                <div
                                    class="space-y-2"
                                    role="alert"
                                    v-if="
                                        passError?.new_password_confirmation
                                            ?.length
                                    "
                                >
                                    <span
                                        class="text-red-500 italic text-sm"
                                        v-for="(
                                            error, index
                                        ) in passError.new_password_confirmation"
                                        :key="index"
                                    >
                                        {{ error }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <button
                            type="submit"
                            class="rounded-lg border shadow-1 inline-block align-middle cursor-pointer text-white hover:bg-transparent py-[7px] px-8 mt-8 border-primary-100 bg-primary-100 hover:text-primary-100"
                        >
                            Change Password
                        </button>
                    </form>
                </div>
            </section>
        </main>
    </Layout>
</template>
