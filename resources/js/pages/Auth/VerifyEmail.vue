<script setup lang="ts">
import AuthContainer from "@/components/auth/AuthContainer.vue";
import Card from "@/components/auth/Card.vue";
import Button from "@/components/Button.vue";
import { onMounted, ref } from "vue";
import { useRouter } from "vue-router";
import { useAuthStore } from "@/store/useAuthStore";
import axios, { AxiosError, AxiosResponse } from "axios";
import { createToaster } from "@/toast";

const router = useRouter();
const authStore = useAuthStore();
const showResendButton = ref(true);
const toast = createToaster();

onMounted(async () => {
    await authStore.getUser().then(() => {
        if (authStore.isVerified) {
            router.push({ name: "dashboard" });
        }
    });
});

const resendVerificationEmail = () => {
    axios.get("/sanctum/csrf-cookie");
    axios(
        {
            method:"post",
            url:"/email/verification-notification",
            baseURL: "/",
        })
        .then(() => {
            toast.info(
                "An email for verification has been sent to you. Check your email.",
            );
        })
        .catch(() => {
            toast.error("Error while sending verification email.");
        });
};

function resendEmailVerification() {
    showResendButton.value = false;
    resendVerificationEmail();
    setTimeout(() => {
        showResendButton.value = true;
    }, 60000);
}
</script>
<template>
    <AuthContainer>
        <Card title="" sub-title="" class="text-center">
            <div class="">
                <h2 class="text-3xl text-center mb-6">
                    Please confirm your e-mail
                </h2>
                <div class="text-center">
                    <p>
                        Before continuing, we need to verify your email address.
                        Please check your inbox including spam/ junk folder for
                        a confirmation link.
                    </p>
                    <p class="mt-3">
                        <span
                            >If you don’t receive an email within an hour,
                            please reach out</span
                        >
                    </p>
                    <p v-if="showResendButton" class="mt-8">
                        <Button
                            classes="py-3 px-10 font-semibold"
                            @click="resendEmailVerification"
                            >Resend verification link
                        </Button>
                    </p>
                    <p v-else class="mt-8">
                        <Button classes="py-3 px-10 font-semibold" disabled
                            >Resend verification link
                        </Button>
                    </p>
                </div>
            </div>
        </Card>
    </AuthContainer>
</template>
<style scoped>
.container-gradient {
    background-image: linear-gradient(180deg, #f3fafa 50%, #fff 50%);
}
</style>
