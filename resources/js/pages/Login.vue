<script setup lang="ts">
import AuthContainer from "@/components/auth/AuthContainer.vue";
import SiteBranding from "@/components/SiteBranding.vue";
import Card from "@/components/auth/Card.vue";
import Input from "@/components/Input.vue";
import Button from "@/components/Button.vue";
import ValidationError from "@/components/ValidationError.vue";
import ValidationErrorVue from "@/components/ValidationErrorVue.vue";
import { onBeforeUnmount, onMounted, reactive, ref } from "vue";
import axios, { AxiosError, AxiosResponse } from "axios";
import { useAuthStore } from "@/store/useAuthStore";
import useAuthHelper from "@/composables/useAuthHelper";
import { requiredWithCustomMessage } from "@/helpers/validatorHelper";
import { email } from "@vuelidate/validators";
import useVuelidate from "@vuelidate/core";
import SocialButton from "@/components/auth/SocialButton.vue";
import GoogleSvg from "@/svgs/GoogleSvg.vue";
import XDivider from "@/components/XDivider.vue";
import loginWindow from "@/helpers/popupWindow";
const { redirectIfAuthenticated } = useAuthHelper();
import { useRouter } from "vue-router";

const authStore = useAuthStore();
const router = useRouter();

interface credentialInterface {
    email: string;
    password: string;
}

interface errorMessageInterface {
    email: Array<string>;
    password: Array<string>;
}

const credentials = reactive<credentialInterface>({
    email: "",
    password: "",
});

const errorMessage = ref<errorMessageInterface>({
    email: [],
    password: [],
});

const rules = {
    email: { required$: requiredWithCustomMessage("email"), email },
    password: { required$: requiredWithCustomMessage("password") },
};

const v$ = useVuelidate(rules, credentials);

const loginSubmit = async (): Promise<void> => {
    const isValid = await v$.value.$validate();

    if (isValid) {
        axios
            .get("/sanctum/csrf-cookie")
            .then((response: AxiosResponse) => {
                axios
                    .post("/login", credentials)
                    .then((res: AxiosResponse) => {
                        router.push({ name: "dashboard" });
                        authStore.fetchUser();
                        router.go(0);
                    })
                    .catch((err: AxiosError) => {
                        if (err.response?.status === 422) {
                            errorMessage.value = err.response.data.errors;
                        }
                    });
            })
            .catch((error: AxiosError) => {
                console.log(error);
            });
    }
};

onMounted(() => {
    setTimeout(redirectIfAuthenticated, 500);
    window.addEventListener("message", apprehendOAuthSignal, false);
});
onBeforeUnmount(() => {
    window.addEventListener("message", apprehendOAuthSignal);
});
let popupWindow = false;
const authLogin = (provider) => {
    if (popupWindow) {
        popupWindow.close();
    }
    popupWindow = loginWindow();
    axios
        .get("/sanctum/csrf-cookie")
        .then((response) => {
            axios
                .get(`/api/v1/oauth/${provider}`)
                .then((response) => {
                    popupWindow.location.href = response.data.url;
                })
                .catch((error) => {
                    console.log(error.response);
                });
        })
        .catch((error) => {
            console.log(error.response);
        });
};
const apprehendOAuthSignal = (event) => {
    if (event.origin !== window.origin || !event.data.userEmail) {
        return false;
    }
    authStore
        .getUser()
        .then((user) => {
            router.push({ name: "agency-details" });
        })
        .catch((error) => {
            console.log(error);
        });
};


function gotoCreateAccount(){
    router.push({ name: "register" });
}
</script>

<template>
    <AuthContainer>
        <Card
            title="Let's create your Account"
            subTitle="Link with your google account"
        >
            <div class="space-y-6 mt-6">
                <SocialButton
                    @clicked="authLogin('google')"
                    label="Sign up with Google"
                >
                    <GoogleSvg />
                </SocialButton>

                <XDivider text="OR" />
                <Button
                    @click="gotoCreateAccount"
                    classes="py-[15px] w-full px-4 font-semibold"
                >
                    Sign up with Email
                </Button>
                <p
                    class="text-[#9A9FA5] text-sm max-w-[360px] mx-auto text-center"
                >
                    By clicking either button, you agree to our
                    <a href="Terms"></a> , <a href="">Privacy Policy</a> and
                    <a href="">Security Policy.</a>
                </p>
            </div>

            <!-- <form class="login-form" @submit.prevent="loginSubmit">
                <div class="login-form__item mb-4">
                    <Input type="email" placeholder="Email address" v-model="credentials.email"/>
                    <ValidationError :errors="errorMessage.email"/>
                    <ValidationErrorVue :property="v$.email"/>
                </div>
                <div class="login-form__item mb-6">
                    <Input type="password" placeholder="Password" v-model="credentials.password"/>
                    <ValidationError :errors="errorMessage.password"/>
                    <ValidationErrorVue :property="v$.password"/>
                </div>
                <div class="login-form__item">
                    <Button 
                        buttonType="submit"
                        classes="py-[15px] px-4 font-semibold"
                    >
                        Log In
                    </Button>
                </div>
                <SocialButton @clicked="authLogin('google')">Gooooogle</SocialButton>
            </form>
            <div class="mt-5">Create a new account?
                <router-link :to="{name: 'register'}">Register</router-link>
            </div> -->
        </Card>
    </AuthContainer>
    <!-- <LoginAgency /> -->
</template>
