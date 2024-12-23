<script setup lang="ts">
import { ref, computed, reactive, onMounted } from 'vue';
import Input from '@/components/Input.vue';
import Button from '@/components/Button.vue';
import AuthContainer from '@/components/auth/AuthContainer.vue';
import EyeSvg from '@/svgs/EyeSvg.vue';
import Card from '@/components/auth/Card.vue';
import SpinnerSvg from '@/svgs/SpinnerSvg.vue';
import ValidationError from '@/components/ValidationError.vue';
import ValidationErrorVue from '@/components/ValidationErrorVue.vue';
import { useRouter } from 'vue-router';
import useVuelidate from '@vuelidate/core';
import { email, minLength } from '@vuelidate/validators';
import { requiredWithCustomMessage } from '@/helpers/validatorHelper';
import axios, { AxiosError, AxiosResponse } from 'axios';
import EyeOffSvg from '@/svgs/EyeOffSvg.vue';
import { createToaster } from "@/toast";
import SpinnerSvg1 from "@/svgs/SpinnerSvg1.vue";
import useAuthHelper from "@/composables/useAuthHelper";

const router = useRouter();
const { redirectIfAuthenticated } = useAuthHelper();

let passwordTypePassword = ref(true);
let confirmTypePassword = ref(true);
const loading = ref(false);
const toast = createToaster();

const passwordType = computed(() => {
    return passwordTypePassword.value ? 'password' : 'text';
});
const confirmType = computed(() => {
    return confirmTypePassword.value ? 'password' : 'text';
});

interface credentialInterface {
    first_name: string;
    last_name: string;
    email: string;
    password: string;
    password_confirmation: string;
}

interface errorMessageInterface {
    first_name: [];
    last_name: [];
    email: [];
    password: [];
    password_confirmation: [];
}

const credentials = reactive<credentialInterface>({
    first_name: '',
    last_name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

const errorMessage = ref<errorMessageInterface>({
    first_name: [],
    last_name: [],
    email: [],
    password: [],
    password_confirmation: [],
});

const rules = {
    first_name: {
        required$: requiredWithCustomMessage('first name'),
        minLength: minLength(2),
    },
    last_name: {
        required$: requiredWithCustomMessage('last name'),
        minLength: minLength(2),
    },
    email: { required$: requiredWithCustomMessage('email'), email },
    password: { required$: requiredWithCustomMessage('password') },
    password_confirmation: {
        required$: requiredWithCustomMessage('password confirmation'),
    },
};

const v$ = useVuelidate(rules, credentials);

const registerSubmit = async (): Promise<void> => {
    const isValid = await v$.value.$validate();

    if (isValid) {
        loading.value = true;
        axios
            .get('/sanctum/csrf-cookie')
            .then((response: AxiosResponse) => {
                axios({
                    method:'post',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                    },
                    url:'register',
                    baseURL: '/',
                    data: credentials,
                })
                    .then((res: AxiosResponse) => {
                        window.dataLayer = window.dataLayer || [];
                        window.dataLayer.push({
                            event: "user.registered",
                            useremail: credentials.email,
                        });
                        toast.success('Account created successfully. Please verify your email.');
                        router.push({ name: 'verify-email' });
                    })
                    .catch((err: AxiosError) => {
                        if (err.response?.status === 422) {
                            errorMessage.value = err.response.data.errors;
                        }
                    })
                    .finally(() => {
                        loading.value = false;
                    });
            })
            .catch((error: AxiosError) => {
            });
    }
};

onMounted(async () => {
    await redirectIfAuthenticated();
});
</script>

<template>
    <AuthContainer>
        <Card :is_register="true"
            title="Create Your Free Account  "
            subTitle=" "
        >
            <!-- register form -->
            <form class="mt-4" @submit.prevent="registerSubmit">
                <div class="">
                    <div class="mb-4 md:w-2/4 md:pr-2 md:inline-block">
                        <label
                            class="font-medium text-base-100 text-sm mb-2 inline-block"
                            for=""
                        >First Name</label
                        >
                        <Input
                            type="text"
                              class="openInput focus:border-secondary-100"
                            placeholder="John"
                            v-model="credentials.first_name"
                            autofocus
                        />
                        <ValidationError :errors="errorMessage.first_name" />
                        <ValidationErrorVue :property="v$.first_name" />
                    </div>

                    <div
                        class="mb-4 md:w-2/4 md:pl-2 md:inline-block align-top"
                    >
                        <label
                            class="font-medium text-base-100 text-sm mb-2 inline-block"
                            for=""
                        >Last Name</label
                        >
                        <Input
                            type="text"
                              class="openInput focus:border-secondary-100"
                            placeholder="Doe"
                            v-model="credentials.last_name"
                        />
                        <ValidationError :errors="errorMessage.last_name" />
                        <ValidationErrorVue :property="v$.last_name" />
                    </div>
                </div>

                <div class="mb-4 pw-hide relative">
                    <label
                        class="font-medium text-base-100 text-sm mb-2 inline-block"
                        for=""
                    >Email</label
                    >
                    <Input
                        type="email"
                          class="openInput focus:border-secondary-100"
                        placeholder="johndoe@gmail.com"
                        v-model="credentials.email"
                    />
                    <ValidationError :errors="errorMessage.email" />
                    <ValidationErrorVue :property="v$.email" />
                </div>

                <div class="mb-4 pw-hide relative">
                    <!--toggle: pw-show -->
                    <label
                        class="font-medium text-base-100 text-sm mb-2 inline-block"
                        for=""
                    >Password</label
                    >
                    <div class="relative">
                        <Input
                          class="openInput focus:border-secondary-100"
                            placeholder="*********"
                            :type="passwordType"
                            v-model="credentials.password"
                        />

                        <span
                            class="pw-icon absolute text-base-50 right-4 bottom-4 cursor-pointer"
                            v-if="!passwordTypePassword"
                            @click="
                                passwordTypePassword = !passwordTypePassword
                            "
                        >
                            <EyeSvg class="stroke-base-50 w-5" />
                        </span>
                        <span
                            class="pw-icon absolute text-base-50 right-4 bottom-3 cursor-pointer"
                            @click="
                                passwordTypePassword = !passwordTypePassword
                            "
                            v-else
                        >
                            <EyeOffSvg class="stroke-base-50 w-5" />
                        </span>
                    </div>

                    <ValidationError :errors="errorMessage.password" />
                    <ValidationErrorVue :property="v$.password" />
                </div>

                <div class="mb-6 pw-hide">
                    <!--toggle: pw-show -->
                    <label
                        class="font-medium text-base-100 text-sm mb-2 inline-block"
                        for=""
                    >Confirm Password</label
                    >
                    <div class="relative">
                        <Input
                            :type="confirmType"
                            placeholder="*********"
                            v-model="credentials.password_confirmation"
                              class="openInput focus:border-secondary-100"
                        />
                        <span
                            class="pw-icon absolute text-base-50 right-4 bottom-4 cursor-pointer"
                            v-if="!confirmTypePassword"
                            @click="confirmTypePassword = !confirmTypePassword"
                        >
                            <EyeSvg class="stroke-base-50 w-5" />
                        </span>
                        <span
                            class="pw-icon absolute text-base-50 right-4 bottom-3 cursor-pointer"
                            @click="confirmTypePassword = !confirmTypePassword"
                            v-else
                        >
                            <EyeOffSvg class="stroke-base-50 w-5" />
                        </span>
                    </div>

                    <ValidationError
                        :errors="errorMessage.password_confirmation"
                    />
                    <ValidationErrorVue :property="v$.password_confirmation" />
                </div>

                <div class="">
                    <Button
                        buttonType="submit"
                        classes="py-[11px] inline-flex items-center gap-2.5 justify-center  w-full px-4   !border-secondary-100 !bg-secondary-100 hover:!border-secondary-100 hover:!bg-white hover:!text-secondary-100"
                        grow
                        :disabled="loading"
                    >
                        <span class="inline-block align-middle mr-2 h-5 w-5">
                            <spinner-svg1 v-if="loading" class="mr-1 mt-0.5"/>
                        </span>
                        Create an account
                    </Button>
                </div>
            </form>

            <div class="mt-6">
                <p class="text-base-60 font-medium text-sm">
                    <span
                    >By creating an account, you agree to our
                        <a
                            class="underline-offset-4 text-secondary-100 hover:underline-offset-[6px] underline "
                            href="https://tripcart.com/terms-and-conditions/"
                            target="_blank"
                            rel="noopener noreferrer"
                        >Terms and Conditions</a
                        >
                        and
                        <a
                            class="underline-offset-4 text-secondary-100 hover:underline-offset-[6px] underline "
                            href="https://tripcart.com/privacy-policy/"
                            target="_blank"
                            rel="noopener noreferrer"
                        >Privacy Policy</a
                        >.
                    </span>
                </p>
            </div>
        </Card>
    </AuthContainer>
</template>
