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

const { redirectIfAuthenticated }  = useAuthHelper();

const authStore = useAuthStore();
const router = useRouter();

interface credentialInterface {
    email: string;
    password: string;
}

const credentials = ref<credentialInterface>({
    email: "",
    password: "",
});

const errorMessage = ref<credentialInterface>({
    email: "",
    password: "",
});

const loginSubmit = (): Promise<void> => {
    axios
        .get('/sanctum/csrf-cookie')
        .then((response: AxiosResponse) => {
            axios
                .post('/login', credentials.value)
                .then((res: AxiosResponse) => {
                    router.push({name: 'dashboard'})
                    authStore.fetchUser();
                    router.go(0)
                })
                .catch((err: AxiosError) => {
                    if (err.response?.status === 422) {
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
        <Card title="Log in">
            <form class="login-form" @submit.prevent="loginSubmit">
                <div class="login-form__item mb-4">
                    <Input type="email" placeholder="Email address" v-model="credentials.email"/>
                    <div class="mt-4 text-red-500" role="alert" v-if="errorMessage.email">{{ errorMessage.email }}</div>
                </div>
                <div class="login-form__item mb-6">
                    <Input type="password" placeholder="Password" v-model="credentials.password"/>
                    <div class="mt-4 text-red-500" role="alert" v-if="errorMessage.password">{{ errorMessage.password }}</div>
                </div>
                <div class="login-form__item">
                    <Button
                        buttonType="submit"
                        classes="py-[15px] px-4 font-semibold"
                    >
                        Log In
                    </Button>
                </div>

            </form>
            <div class="mt-5">Create a new account? <router-link :to="{name: 'register'}">Register</router-link></div>
        </Card>
    </AuthContainer>
</template>