<script setup lang="ts">
import AuthContainer from "@/components/auth/AuthContainer.vue";
import Card from "@/components/auth/Card.vue";
import Button from "@/components/Button.vue";
import { onMounted, ref } from "vue";
import { createToaster } from "@/toast";
import useAuthHelper from "@/composables/useAuthHelper";
import { sendVerificationEmail, updateVerificationEmail } from "@/services/auth";
import { useAuthStore } from "@/store/useAuthStore";

const authStore = useAuthStore();
const { redirectIfAuthenticated } = useAuthHelper();
const isResendLoading = ref(false);
const isUpdateLoading = ref(false);
const updateMode = ref(false);
const toast = createToaster();

onMounted(async () => {
    await redirectIfAuthenticated();
});


const resendVerificationEmail = async () => {
    try{
        isResendLoading.value = true;
        const response = await sendVerificationEmail();
        if(response.status === 202){
            toast.success("An email for verification has been sent to you. Check your email.");
        }
    }catch (error){
        toast.error("Error while sending verification email.");
    }finally{
        isResendLoading.value = false;
    }
};

const modifyVerificationEmail = async () => {
    try{
        if(updateMode.value){
            isUpdateLoading.value = true
            const response = await updateVerificationEmail(authStore?.user?.email??'');
            if(response?.data?.status=="success"){
                toast.success(response?.data?.message??"An email for verification has been sent to you. Check your email.");
            }
        }else{
            updateMode.value =! updateMode.value;
        }        
    }catch (error){
        toast.error(error?.response?.data?.message??"Error while sending verification email.");
    }finally{
        isUpdateLoading.value = false;
    }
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
                    <p class="mt-8">
                        <input type="email" class="mb-8" v-model="authStore.user.email" :disabled="!updateMode">
                        <Button @click="modifyVerificationEmail">{{ updateMode?'Save':'Update' }}</Button>
                        <Button
                            classes="py-[11px] inline-flex items-center gap-2.5 justify-center  w-full px-4   !border-secondary-100 !bg-secondary-100 hover:!border-secondary-100 hover:!bg-white hover:!text-secondary-100"
                            :disabled="isResendLoading"
                            @click="resendVerificationEmail"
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
