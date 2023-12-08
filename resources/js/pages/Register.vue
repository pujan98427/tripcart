<script setup lang="ts">
import AuthContainer from "@/components/auth/AuthContainer.vue";
import SiteBranding from "@/components/SiteBranding.vue";
import Card from "@/components/auth/Card.vue";
import Input from "@/components/Input.vue";
import Button from "@/components/Button.vue";
import {onMounted, ref} from "vue";
import axios, {AxiosError, AxiosResponse} from "axios";
import {useAuthStore} from "@/store/useAuthStore";
import {useRouter} from "vue-router";
import useAuthHelper from '@/composables/useAuthHelper';

const authStore = useAuthStore();
const { redirectIfAuthenticated }  = useAuthHelper();
const router = useRouter();

interface credentialInterface {
    name: string;
    email: string;
    password: string;
    password_confirmation: string;
}

const credentials = ref<credentialInterface>({
    name: "",
    email: "",
    password: "",
    password_confirmation: "",
});

interface errorMessageInterface {
    name: string;
    email: string;
    password: string;
}

const errorMessage = ref<errorMessageInterface>({
    name: "",
    email: "",
    password: "",
});

const registerSubmit = (): Promise<void> => {
    axios
        .get('/sanctum/csrf-cookie')
        .then((response: AxiosResponse) => {
            axios
                .post('/register', credentials.value)
                .then((res: AxiosResponse) => {
                    router.push({name: 'verify-email'})
                    // router.push({name: 'dashboard'})
                    // authStore.fetchUser();
                })
                .catch((err: AxiosError) => {
                    if (err.response?.status === 422) {
                        errorMessage.value.name = err.response.data.errors.name[0];
                        errorMessage.value.email = err.response.data.errors.email[0];
                        errorMessage.value.password = err.response.data.errors.password[0];
                    }
                })
        })
        .catch((error: AxiosError) => {
            console.log(error)
        })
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
                    <div class="mt-4 text-red-500" role="alert" v-if="errorMessage.name">{{ errorMessage.name }}</div>
                </div>
                <div class="login-form__item mb-4">
                    <Input type="email" placeholder="Email address" v-model="credentials.email"/>
                    <div class="mt-4 text-red-500" role="alert" v-if="errorMessage.email">{{ errorMessage.email }}</div>
                </div>
                <div class="login-form__item mb-6">
                    <Input type="password" placeholder="Password" v-model="credentials.password"/>
                    <div class="mt-4 text-red-500" role="alert" v-if="errorMessage.password">{{ errorMessage.password }}</div>
                </div>

                <div class="login-form__item mb-6">
                    <Input type="password" placeholder="Confirm Password" v-model="credentials.password_confirmation"/>
                    <div class="mt-4 text-red-500" role="alert" v-if="errorMessage.password_confirmation">{{ errorMessage.password_confirmation }}</div>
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