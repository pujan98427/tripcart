<script setup lang="ts">
import Button from "@/components/Button.vue";
import Input from "@/components/Input.vue";
import ValidationError from "@/components/ValidationError.vue";
import ValidationErrorVue from "@/components/ValidationErrorVue.vue";
import AuthContainer from "@/components/auth/AuthContainer.vue";
import Card from "@/components/auth/Card.vue";
import { requiredWithCustomMessage } from "@/helpers/validatorHelper";
import { useAuthStore } from "@/store/useAuthStore";
import useVuelidate from "@vuelidate/core";
import { email } from "@vuelidate/validators";
import { reactive, ref } from "vue";
import { useRouter } from "vue-router";
import SpinnerSvg1 from "@/svgs/SpinnerSvg1.vue";

const authStore = useAuthStore();
const router = useRouter();
let submitting = ref(false);
let btnLabel = ref("Reset My Password");

interface credentialInterface {
    email: string;
}

interface errorMessageInterface {
    email: Array<string>;
}

const credentials = reactive<credentialInterface>({
    email: "",
});

const errorMessage = ref<errorMessageInterface>({
    email: [],
});

const rules = {
    email: { required$: requiredWithCustomMessage("email"), email },
};

const v$ = useVuelidate(rules, credentials);

const submitForm = async (): Promise<void> => {
    const isValid = await v$.value.$validate();
    try {
        if (isValid) {
            submitting.value = true;
            btnLabel.value = "Processing...";
            const response = await authStore.dispatchForgetPassword(credentials);
            if(response.status === 200) {
                localStorage.setItem("userEmailData", JSON.stringify(credentials.email));
                router.push({ name: "password-notification" });
            }
        }
    }catch (error) {
      if(error.response.data.errors){
        errorMessage.value = error.response.data.errors;
      }else{
        errorMessage.value = { email: [error.response.data.message] };
      }
    }finally {
        submitting.value = false;
        btnLabel.value = "Reset My Password";
    }
};
</script>

<template>
    <AuthContainer>
        <Card
            title="Reset your Password"
            subTitle="Enter your user account's verified email address and we will send you a password reset link."
        >
            <div class="space-y-6 mt-10">
                <div class="mb-4 pw-hide relative">
                    <Input
                        type="email"
                        name="email"
                        placeholder="Email Address"
                        v-model="credentials.email"
                        @keydown.enter="submitForm"
                    />
                    <ValidationError :errors="errorMessage.email" />
                    <ValidationErrorVue :property="v$.email" />
                </div>
                <Button
                    @click="submitForm"
                    classes="py-[11px] inline-flex items-center justify-center gap-2 w-full px-4  font-semibold"
                    :class="submitting ? 'pointer-events-none' : ''"
                >
                    <span class="inline-flex"
                    ><spinner-svg1 class="mr-1 mt-0.5" v-if="submitting"
                    /></span>
                    {{ btnLabel }}
                </Button>
                <p
                    class="text-base-50 text-sm max-w-[360px] mx-auto font-medium text-center"
                >
                    Return to 
                    <router-link :to="{ name: 'login' }" class="text-primary-500 font-semibold hover:text-primary-600">
                        Log In
                    </router-link>
                </p>
            </div>
        </Card>
    </AuthContainer>
</template>
