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
import { computed, onBeforeUnmount, onMounted, reactive, ref, getCurrentInstance } from "vue";
import { useRouter } from "vue-router";
import SpinnerSvg1 from "@/svgs/SpinnerSvg1.vue";
import { oAuthLogin, switchAgency } from "@/services/auth";
import { useGalleryStore } from "@/store/gallery.store";
import { useAccountStore } from "@/store/account.store";
const { redirectIfAuthenticated } = useAuthHelper();

const { proxy } = getCurrentInstance()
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

const handlePostLogin = async () => {
    await galleryStore.dispatchGetGalleryImages();
    await accountStore.dispatchGetAgencyProfile();

    /**
     * If user has multiple agencies, redirect to my-agencies page
     * else switch to the first agency and redirect to dashboard
     */
    if(authStore.user){
        let ip = localStorage.getItem('user_ip') || '';

        if(!ip) {
            try {
                const response = await fetch('https://api64.ipify.org?format=json');
                const data = await response.json();
                ip = data.ip || '';
                localStorage.setItem('user_ip', ip);
            } catch (error) {
                console.error("Error fetching IP:", error);
            }
        }

        const posthog = (proxy as any)?.$posthog;
        if (posthog) {
            posthog.identify(authStore.user.id, {
                email: authStore.user.email,
                name: authStore.user.name,
                ip: ip
            });
        }
    }
    if (authStore.user.agencies?.length > 1) {
        await router.push({ name: "my-agencies" });
    } else {
        if (authStore.user.agencies.length) {
            const payload = {
                agency_id: authStore.user.agencies[0].id,
            };
            const response = await switchAgency(payload);
        }
        await redirectIfAuthenticated();
    }
};
const loginSubmit = async (): Promise<void> => {
    const isValid = await v$.value.$validate();
    try {
        if (isValid) {
            submitting.value = true;
            btnLabel.value = "Logging in...";
            const response = await authStore.dispatchLogin(credentials);
            if (response.status === 200) {
                handlePostLogin();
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
            if(!authStore.isAgencyConfigured){
                window.dataLayer = window.dataLayer || [];
                window.dataLayer.push({
                    event: "user.registered",
                    useremail: credentials.email,
                });
            }
            handlePostLogin();
        })
        .catch((error) => {});
};

const passwordType = computed(() => {
    return passwordTypePassword.value ? "password" : "text";
});
</script>

<template>
    <AuthContainer>
        <Card title="Log In">
            <div class="space-y-6 mt-4">
                <SocialButton
                    @clicked="authLogin('google')"
                    label="Sign in with Google"
                >
                    <GoogleSvg />
                </SocialButton>

                <XDivider text="OR" class="my-3" fullWidth />
                <div class="mb-4 pw-hide relative">
                    <Input
                        type="email"
                        name="email"
                        class="openInput focus:border-secondary-100"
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
                        class="openInput focus:border-secondary-100"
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
                        class="underline-offset-4 text-base-60 hover:text-secondary-100 font-medium hover:underline"
                    >
                        Forgot your password?
                    </router-link>
                </p>
                <Button
                    @click="loginSubmit"
                    classes="py-[11px] inline-flex items-center gap-2.5 justify-center  w-full px-4   !border-secondary-100 !bg-secondary-100 hover:!border-secondary-100 hover:!bg-white hover:!text-secondary-100"
                    :class="submitting ? 'pointer-events-none' : ''"
                >
                    <span class="inline-flex"
                        ><spinner-svg1 class="" v-if="submitting"
                    /></span>
                    {{ btnLabel }}
                    <span>
                        <svg
                            width="20"
                            height="21"
                            viewBox="0 0 20 21"
                            fill="none"
                            xmlns="http://www.w3.org/2000/svg"
                        >
                            <path
                                d="M12.5 3.14954H13.5C14.9001 3.14954 15.6002 3.14954 16.135 3.42202C16.6054 3.6617 16.9878 4.04415 17.2275 4.51456C17.5 5.04934 17.5 5.74941 17.5 7.14954V14.1495C17.5 15.5497 17.5 16.2497 17.2275 16.7845C16.9878 17.2549 16.6054 17.6374 16.135 17.8771C15.6002 18.1495 14.9001 18.1495 13.5 18.1495H12.5M8.33333 6.48287L12.5 10.6495M12.5 10.6495L8.33333 14.8162M12.5 10.6495L2.5 10.6495"
                                stroke="currentcolor"
                                stroke-width="1.67"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            />
                        </svg>
                    </span>
                </Button>

                <p
                    class="text-base-60 text-sm max-w-[360px] mx-auto font-medium text-center"
                >
                    Don't have an account?
                    <!-- <button

                    classes="underline-offset-4 hover:underline-offset-[6px] !underline hover:text-primary-100"
                >
                    Sign up with Email
                </button> -->
                    <router-link
                        :to="{ name: 'register' }"
                        class="text-secondary-100"
                    >
                        Sign up!
                    </router-link>
                </p>
            </div>
        </Card>
    </AuthContainer>
</template>
