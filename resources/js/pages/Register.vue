<script setup lang="ts">
import AuthContainer from "@/components/auth/AuthContainer.vue";
import SiteBranding from "@/components/SiteBranding.vue";
import Card from "@/components/auth/Card.vue";
import Input from "@/components/Input.vue";
import Button from "@/components/Button.vue";
import ValidationError from "@/components/ValidationError.vue";
import ValidationErrorVue from "@/components/ValidationErrorVue.vue";
import {onMounted, reactive, ref} from "vue";
import axios, {AxiosError, AxiosResponse} from "axios";
import {useAuthStore} from "@/store/useAuthStore";
import {useRouter} from "vue-router";
import useAuthHelper from '@/composables/useAuthHelper';
import {requiredWithCustomMessage} from '@/helpers/validatorHelper';
import useVuelidate from "@vuelidate/core";
import {email, minLength} from "@vuelidate/validators";

const authStore = useAuthStore();
const {redirectIfAuthenticated} = useAuthHelper();
const router = useRouter();

interface credentialInterface {
    name: string;
    email: string;
    password: string;
    password_confirmation: string;
}

interface errorMessageInterface {
    name: Array<string>;
    email: Array<string>;
    password: Array<string>;
}

const credentials = reactive<credentialInterface>({
    name: "",
    email: "",
    password: "",
    password_confirmation: "",
});

const errorMessage = ref<errorMessageInterface>({
    name: [],
    email: [],
    password: [],
});

const rules = {
    name: {required$: requiredWithCustomMessage('name'), minLength: minLength(2),},
    email : {required$: requiredWithCustomMessage('email'), email},
    password: {required$: requiredWithCustomMessage('password')},
    password_confirmation: {required$: requiredWithCustomMessage('password confirmation')},
};

const v$ = useVuelidate(rules, credentials);

const registerSubmit = async (): Promise<void> => {
    const isValid = await v$.value.$validate();

    if (isValid) {
        axios
            .get('/sanctum/csrf-cookie')
            .then((response: AxiosResponse) => {
                axios
                    .post('/register', credentials)
                    .then((res: AxiosResponse) => {
                        router.push({name: 'verify-email'})
                    })
                    .catch((err: AxiosError) => {
                        if (err.response?.status === 422) {
                            errorMessage.value = err.response.data.errors;
                        }
                    })
            })
            .catch((error: AxiosError) => {
                console.log(error)
            });
    }
}

onMounted(() => {
    setTimeout(redirectIfAuthenticated, 500);
});
</script>

<template>
    <AuthContainer>
        <SiteBranding/>
        <Card title="Register">
            <form class="login-form" @submit.prevent="registerSubmit">
                <div class="login-form__item mb-4">
                    <Input type="text" placeholder="Full Name" v-model="credentials.name"/>
                    <ValidationError :errors="errorMessage.name"/>
                    <ValidationErrorVue :property="v$.name"/>
                </div>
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
                <div class="login-form__item mb-6">
                    <Input type="password" placeholder="Confirm Password" v-model="credentials.password_confirmation"/>
                    <ValidationError :errors="errorMessage.password_confirmation"/>
                    <ValidationErrorVue :property="v$.password_confirmation"/>
                </div>
                <div class="login-form__item">
                    <Button
                        buttonType="submit"
                        classes="py-[15px] px-4 font-semibold"
                    >
                        Register
                    </Button>
                </div>
            </form>
            <div class="mt-5">Already have an account?
                <router-link :to="{name: 'login'}">Login</router-link>
            </div>
        </Card>
    </AuthContainer>
</template>
