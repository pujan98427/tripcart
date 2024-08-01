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
import { computed, onBeforeUnmount, onMounted, reactive, ref } from "vue";
import { useRouter } from "vue-router";
import SpinnerSvg1 from "@/svgs/SpinnerSvg1.vue";
import { oAuthLogin } from "@/services/auth";
import { useGalleryStore } from "@/store/gallery.store";
import { useAccountStore } from "@/store/account.store";
const { redirectIfAuthenticated } = useAuthHelper();

const authStore = useAuthStore();
const router = useRouter();
let passwordTypePassword = ref(true);
let submitting = ref(false);
let btnLabel = ref("Log In");
const galleryStore = useGalleryStore();
const accountStore = useAccountStore();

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
    try {
        if (isValid) {
            submitting.value = true;
            btnLabel.value = "Logging in...";
            const response = await authStore.dispatchLogin(credentials);
            if (response.status === 200) {
                galleryStore.dispatchGetGalleryImages();
                accountStore.dispatchGetAgencyProfile();
                await redirectIfAuthenticated();
            }
        }
    } catch (error) {
        errorMessage.value = error.response.data.errors;
    } finally {
        submitting.value = false;
        btnLabel.value = "Login";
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
const authLogin = async (provider) => {
    if (popupWindow) {
        popupWindow.close();
    }
    popupWindow = loginWindow();

    try {
        const response = await oAuthLogin(provider);
        popupWindow.location.href = response.data.url;
    } catch (error) {
        console.info(error.message);
    }
};
const apprehendOAuthSignal = async (event) => {
    if (event.origin !== window.origin || !event.data.userEmail) {
        return false;
    }
    authStore
        .fetchUser()
        .then(async (user) => {
            galleryStore.dispatchGetGalleryImages();
            accountStore.dispatchGetAgencyProfile();
            await redirectIfAuthenticated();
        })
        .catch((error) => {});
};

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
                    label="Sign in with Google"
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
                <p class="text-sm mt-2">
                    <router-link
                        :to="{ name: 'forget-password' }"
                        class="underline-offset-4 text-base-50 hover:text-primary-100 font-medium hover:underline"
                    >
                        Forgot your password?
                    </router-link>
                </p>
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

                <p
                    class="text-base-50 text-sm max-w-[360px] mx-auto font-medium text-center"
                >
                    Don't have an account?
                    <!-- <button

                    classes="underline-offset-4 hover:underline-offset-[6px] !underline hover:text-primary-100"
                >
                    Sign up with Email
                </button> -->
                    <router-link
                        :to="{ name: 'register' }"
                        class="text-primary-100"
                    >
                        Sign up!
                    </router-link>
                </p>
            </div>
        </Card>
    </AuthContainer>
</template>
