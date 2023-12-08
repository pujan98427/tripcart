<script setup lang="ts">
import Button from "@/components/Button.vue";
import SiteBranding from "../components/SiteBranding.vue";
import {onMounted, ref} from "vue";
import {useRouter} from "vue-router";
import {useAuthStore} from "@/store/useAuthStore.js";
import axios, {AxiosError, AxiosResponse} from "axios";

const router = useRouter();
const authStore = useAuthStore();
const showResendButton = ref(true);

onMounted(async () => {
    await authStore.fetchUser().then(() => {
        if (authStore.isVerified) {
            router.push({name: "dashboard"});
        }
    });
});

const resendVerificationEmail = (): void => {
    axios
        .get("/sanctum/csrf-cookie")
        .then((data: AxiosResponse) => {
            axios
                .post("/email/verification-notification", {
                    email: authStore.user.email,
                })
                .then((data: AxiosResponse) => {
                    console.log("register was successful");
                })
                .catch((err: AxiosError) => {
                    console.log(err.response)
                });
        })
        .catch((error: AxiosError) => {
            console.log(error.response);
        });
}

function resendEmailVerification() {
    showResendButton.value = false;
    resendVerificationEmail();
    setTimeout(() => {
        showResendButton.value = true;
    }, 60000);
}
</script>
<template>
    <div class="coach-site container-gradient">
        <div class="flex justify-center h-screen py-118">
            <div class="max-w-540 w-full">
                <SiteBranding class="text-center"/>
                <div class="login-area custom-shadow">
                    <div
                        class="login-area__wrapper pt-46 bg-white py-60 px-8 md:px-70 mt-46 mx-4 rounded-2xl"
                    >
                        <h2 class="text-3xl text-center mb-6">
                            Please confirm your e-mail
                        </h2>
                        <div class="text-center">
                            <p>
                                Before continuing, we need to verify your email address. Please
                                check your inbox including spam/ junk folder for a confirmation
                                link.
                            </p>
                            <p class="mt-3">
                                <span>If you don’t receive an email within an hour, please reach out</span>
                            </p>
                            <p class="mt-8" v-if="showResendButton">
                                <Button
                                    classes="py-3 px-10 font-semibold"
                                    @click="resendEmailVerification"
                                >Resend verification link
                                </Button
                                >
                            </p>
                            <p class="mt-8" v-else>
                                <Button classes="py-3 px-10 font-semibold" disabled
                                >Resend verification link
                                </Button
                                >
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
<style scoped>
.container-gradient {
    background-image: linear-gradient(180deg, #f3fafa 50%, #fff 50%);
}
</style>
