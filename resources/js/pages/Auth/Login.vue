<script setup lang="ts">
import Button from "@/components/Button.vue";
import ButtonOutlinePrimary from "@/components/ButtonOutlinePrimary.vue";
import Input from "@/components/Input.vue";
import ValidationError from "@/components/ValidationError.vue";
import ValidationErrorVue from "@/components/ValidationErrorVue.vue";
import XDivider from "@/components/XDivider.vue";
import AuthContainer from "@/components/auth/AuthContainer.vue";
import Card from "@/components/auth/Card.vue";
import SocialButton from "@/components/auth/SocialButton.vue";
import useAuthHelper from "@/composables/useAuthHelper";
import loginWindow from "@/helpers/popupWindow";
import { requiredWithCustomMessage } from "@/helpers/validatorHelper";
import { useAuthStore } from "@/store/useAuthStore";
import EyeOffSvg from "@/svgs/EyeOffSvg.vue";
import EyeSvg from "@/svgs/EyeSvg.vue";
import GoogleSvg from "@/svgs/GoogleSvg.vue";
import useVuelidate from "@vuelidate/core";
import { email } from "@vuelidate/validators";
import axios, { AxiosError, AxiosResponse } from "axios";
import { computed, onBeforeUnmount, onMounted, reactive, ref } from "vue";
import { useRouter } from "vue-router";
import SpinnerSvg1 from "@/svgs/SpinnerSvg1.vue";
const { redirectIfAuthenticated } = useAuthHelper();

const authStore = useAuthStore();
const router = useRouter();
let passwordTypePassword = ref(true);
let submitting = ref(false);
let btnLabel = ref("Login");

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
        submitting.value = true;
        btnLabel.value = "Logging in...";
        axios
            .get("/sanctum/csrf-cookie")
            .then((response: AxiosResponse) => {
                axios({
                    method: "post",
                    headers: {
                        "Content-Type": "application/json",
                        Accept: "application/json",
                    },
                    url: "/login",
                    data: credentials,
                    baseURL: "/",
                })
                    .then(async (res: AxiosResponse) => {
                        await authStore.fetchUser();
                        await router.push({ name: "dashboard" });
                        router.go(0);
                    })
                    .catch((err: AxiosError) => {
                        if (err.response?.status === 422) {
                            // @ts-expect-error
                            errorMessage.value = err.response.data.errors;
                        }
                    })
                    .finally(() => {
                        btnLabel.value = "Login";
                        submitting.value = false;
                    });
            })
            .catch((error: AxiosError) => {});
    }
};

onMounted(async () => {
    await redirectIfAuthenticated();
    window.addEventListener("message", apprehendOAuthSignal, false);
});

onBeforeUnmount(() => {
    window.addEventListener("message", apprehendOAuthSignal);
});

let popupWindow: Window | false = false;
const authLogin = (provider) => {
    if (popupWindow) {
        popupWindow.close();
    }
    popupWindow = loginWindow();
    axios
        .get("/sanctum/csrf-cookie")
        .then((response) => {
            axios
                .get(`/oauth/${provider}`)
                .then((response) => {
                    popupWindow.location.href = response.data.url;
                })
                .catch((error) => {});
        })
        .catch((error) => {});
};
const apprehendOAuthSignal = (event) => {
    if (event.origin !== window.origin || !event.data.userEmail) {
        return false;
    }
    authStore
        .getUser()
        .then((user) => {
            redirectIfAuthenticated();
        })
        .catch((error) => {});
};

function gotoCreateAccount() {
    authStore.deAuthenticateUser();
    router.push({ name: "register" });
}

const passwordType = computed(() => {
    return passwordTypePassword.value ? "password" : "text";
});
</script>

<template>
    <AuthContainer>
        <Card
            title="Let's create your Account"
            subTitle="Link with your google account"
        >
            <div class="space-y-6 mt-10">
                <SocialButton
                    @clicked="authLogin('google')"
                    label="Continue with Google"
                >
                    <GoogleSvg />
                </SocialButton>

                <XDivider text="OR" class="my-3" />
                <div class="mb-4 pw-hide relative">
                    <Input
                        type="email"
                        name="email"
                        placeholder="Email Address"
                        v-model="credentials.email"
                        @keydown.enter="loginSubmit"
                    />
                    <ValidationError :errors="errorMessage.email" />
                    <ValidationErrorVue :property="v$.email" />
                </div>
                <div class="mb-4 pw-hide relative">
                    <Input
                        name="password"
                        placeholder="Password"
                        :type="passwordType"
                        v-model="credentials.password"
                        @keydown.enter="loginSubmit"
                    />

                    <span
                        class="pw-icon absolute text-base-50 right-4 bottom-4 cursor-pointer"
                        v-if="!passwordTypePassword"
                        @click="passwordTypePassword = !passwordTypePassword"
                    >
                        <EyeSvg class="stroke-base-50 w-5" />
                    </span>
                    <span
                        class="pw-icon absolute text-base-50 right-4 bottom-3 cursor-pointer"
                        @click="passwordTypePassword = !passwordTypePassword"
                        v-else
                    >
                        <EyeOffSvg class="stroke-base-50 w-5" />
                    </span>
                </div>
                <Button
                    @click="loginSubmit"
                    classes="py-[11px] inline-flex items-center justify-center gap-2 w-full px-4  font-semibold"
                    :class="submitting ? 'pointer-events-none' : ''"
                >
                    <span class="inline-flex"
                        ><spinner-svg1 class="mr-1 mt-0.5" v-if="submitting"
                    /></span>
                    {{ btnLabel }}
                </Button>
                <ButtonOutlinePrimary
                    @click="gotoCreateAccount"
                    classes="py-[11px] w-full px-4 font-semibold"
                >
                    Sign up with Email
                </ButtonOutlinePrimary>
                <p
                    class="text-base-50 text-sm max-w-[360px] mx-auto font-medium text-center"
                >
                    By clicking either button, you agree to our
                    <a
                        class="hover:text-primary-100"
                        href="javascript:;"
                        rel="noopener noreferrer"
                        target="_blank"
                        >Terms</a
                    >
                    ,
                    <a
                        class="hover:text-primary-100"
                        href="javascript:;"
                        rel="noopener noreferrer"
                        target="_blank"
                        >Privacy Policy</a
                    >
                    and
                    <a
                        class="hover:text-primary-100"
                        href="javascript:;"
                        rel="noopener noreferrer"
                        target="_blank"
                        >Security Policy.</a
                    >
                </p>
            </div>
        </Card>
    </AuthContainer>
</template>
