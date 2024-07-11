<script setup lang="ts">
import AuthContainer from "@/components/auth/AuthContainer.vue";
import Card from "@/components/auth/Card.vue";
import Button from "@/components/Button.vue";
import { onBeforeMount, ref } from "vue";
import { createToaster } from "@/toast";
import SuccessSvg from "@/toast/icons/SuccessSvg.vue";
import { forgetpassword } from "@/services/auth";
import { useRouter } from "vue-router";

const showResendButton = ref(true);
const router = useRouter();
const toast = createToaster();
const emailSent = ref(true);

interface credentialInterface {
    email: string;
}
const credentials = ref<credentialInterface>({
    email: "",
});

const resendPasswordResetEmail = async () => {
    try{
        const response = await forgetpassword({...credentials.value});
        if(response.status === 200){
            emailSent.value = true;
            toast.success("An email for password reset has been sent to you. Check your email.");
        }
    }catch (error){
        toast.error(error.response.data.message);
    }
};

function resendPasswordForgotEmail() {
    showResendButton.value = false;
    resendPasswordResetEmail();
    setTimeout(() => {
        showResendButton.value = true;
        emailSent.value = false;
    }, 60000);
}

onBeforeMount(async () => {
    credentials.value.email = JSON.parse(localStorage.getItem("userEmailData") || "");
    if (!credentials.value.email) {
        router.push({ name: "forget-password" });
    }
});
</script>
<template>
    <AuthContainer>
        <Card title="" sub-title="" class="text-center">
            <div class="">
                <div class="text-center">
                    <p
                        class="border border-l-[5px] px-4 py-3.5 border-alert-green text-sm"
                        v-if="emailSent"
                    >
                        <span class="mr-2">
                            <SuccessSvg />
                        </span>
                        <span> Password reset email sent successfully.</span>
                    </p>
                    <p>
                        You will receive an email with password reset link in a few minutes. Make sure to check your spam or junk folder.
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
                            @click="resendPasswordForgotEmail"
                        >Resend Reset Email
                        </Button>
                    </p>
                    <p v-else class="mt-8">
                        <Button classes="py-3 px-10 font-semibold" disabled
                        >Resend Reset Email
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
