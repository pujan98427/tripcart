<script setup lang="ts">
import AuthContainer from "@/components/auth/AuthContainer.vue";
import Card from "@/components/auth/Card.vue";
import Button from "@/components/Button.vue";
import { onMounted, ref } from "vue";
import { createToaster } from "@/toast";
import useAuthHelper from "@/composables/useAuthHelper";
import {
    sendVerificationEmail,
    updateVerificationEmail,
} from "@/services/auth";
import { useAuthStore } from "@/store/useAuthStore";
import Input from "@/components/Input.vue";

const authStore = useAuthStore();
const { redirectIfAuthenticated } = useAuthHelper();
const isResendLoading = ref(false);
const isUpdateLoading = ref(false);
const updateMode = ref(false);
const toast = createToaster();

onMounted(async () => {
    await redirectIfAuthenticated();
    if(!authStore?.user?.email){
        authStore.fetchUser()
    }
});

const resendVerificationEmail = async () => {
    try {
        isResendLoading.value = true;
        const response = await sendVerificationEmail();
        if (response.status === 202) {
            toast.success(
                "An email for verification has been sent to you. Check your email.",
            );
        }
    } catch (error) {
        toast.error("Error while sending verification email.");
    } finally {
        isResendLoading.value = false;
    }
};

const modifyVerificationEmail = async () => {
    try {
        if (updateMode.value) {
            isUpdateLoading.value = true;
            const response = await updateVerificationEmail(
                authStore?.user?.email ?? "",
            );
            if (response?.data?.status == "success") {
                toast.success(
                    response?.data?.message ??
                        "An email for verification has been sent to you. Check your email.",
                );
                updateMode.value = !updateMode.value;
            }
        } else {
            updateMode.value = !updateMode.value;
        }
    } catch (error) {
        toast.error(
            error?.response?.data?.message ??
                "Error while sending verification email.",
        );
    } finally {
        isUpdateLoading.value = false;
    }
};
</script>
<template>
    <AuthContainer>
        <Card title="" sub-title="" class="text-center justify-center">
            <div class="">
                <h2 class="text-3xl text-left mb-6">
                    Please confirm your e-mail
                </h2>
                <div class="text-left">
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
                    <div class="relative mt-8">
                        <Input
                            type="text"
                            placeholder="email"
                            class="w-full"
                            v-model="authStore.user.email"
                            :disabled="!updateMode"
                        />
                        <Button
                            @click="modifyVerificationEmail"
                            :loading="isUpdateLoading"
                            :disabled="isResendLoading || isUpdateLoading"
                            classes=" px-6 flex items-center !py-[11px]  absolute top-2/4 -translate-y-2/4 right-0  rounded-l-[0]  !border-secondary-100 !bg-secondary-100 hover:!border-secondary-100 hover:!bg-white hover:!text-secondary-100"
                        >
                            {{ updateMode ? "Save" : "Update" }}
                        </Button>
                    </div>
                    <p class="mt-6">
                        <button
                            class="underline-offset-4 w-full font-medium hover:underline-offset-[6px] underline text-secondary-100 hover:text-secondary-100/90"
                            :disabled="isResendLoading || isUpdateLoading"
                            @click="resendVerificationEmail"
                        >
                            Resend verification link
                        </button>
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
