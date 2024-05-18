<script setup lang="ts">
import Input from "@/components/Input.vue";
import EyeOffSvg from "@/svgs/EyeOffSvg.vue";
import EyeSvg from "@/svgs/EyeSvg.vue";
import ValidationError from "@/components/ValidationError.vue";
import axios, { AxiosError, AxiosResponse } from "axios";
import { ref, onMounted } from "vue";
import { createToaster } from '@/toast';

const toast = createToaster();
let passwordTypePassword = ref(true);
interface SendGridInterface{
    api_key : string,
}

const sendgrid = ref<SendGridInterface>({
    api_key: '',
})


const props = defineProps({
    errors:[],
});

const emit = defineEmits(['getIntegrationData']);

const getIntegrationData = () => {
    emit('getIntegrationData', sendgrid.value);
}

onMounted(() => {
    fetchIntegrationData();
});

const fetchIntegrationData = () => {
    axios
    .get('/api/v1/email-settings/sendgrid')
    .then((response: AxiosResponse) => {
        sendgrid.value = response.data.data.integration;
    })
    .catch((error: AxiosError) => {
        toast.error("Error while fetching integration");
    })
}
</script>
<template>
    <div class="mt-6">
        <div class="space-y-6">
            <div class="flex items-start flex-col tablet-md:flex-row gap-4">
                <div class="basis-[200px] inline-flex items-center gap-1.5">
                    <label
                        class="text-sm font-semibold text-base-100"
                        for="email_address"
                    >
                    SendGrid API Key
                    </label>
                </div>
                <div class="flex-1">
                    <div class="relative">
                        <Input
                            class="w-full"
                            placeholder="***********"
                            :type="passwordTypePassword ? 'password' : 'text'"
                            v-model="sendgrid.api_key"
                        />
                        <span
                        v-if="!passwordTypePassword"
                                    class="pw-icon absolute text-base-50 right-4 bottom-4 cursor-pointer"
                                    @click="passwordTypePassword = !passwordTypePassword"
                                >
                                    <EyeSvg class="stroke-base-50 w-5" />
                                </span>
                                <span
                                v-else
                                    class="pw-icon absolute text-base-50 right-4 bottom-3 cursor-pointer"
                                    @click="passwordTypePassword = !passwordTypePassword"
                                >
                                    <EyeOffSvg class="stroke-base-50 w-5" />
                                </span>
                    </div>
                    <p class="text-xs text-base-70 mt-1 leading-[1.7]">
                        <a href="" class="text-primary-100">Follow this link</a>
                        to get an API Key for Brave
                    </p>
                    <ValidationError :errors="props.errors?props.errors.api_key:null"/>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped></style>
 