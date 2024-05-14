<script setup lang="ts">
import Input from "@/components/Input.vue";
import EyeOffSvg from '@/svgs/EyeOffSvg.vue';
import EyeSvg from '@/svgs/EyeSvg.vue';
import ValidationError from "@/components/ValidationError.vue";
import axios, { AxiosError, AxiosResponse } from "axios";
import { ref, onMounted } from "vue";
import { createToaster } from '@/toast';
import { useDebounceFn } from "@vueuse/core";

const toast = createToaster();
let passwordTypePassword = ref(true);
const listids = ref([]);
interface BrevoInterface {
    api_key : string,
    list_id : string,
}

interface BrevoValidationErrorInterface {
    api_key : Array<string>,
    list_id : Array<string>,
}

const brevo = ref<BrevoInterface>({
    api_key: '',
    list_id: '',
});

const brevoValidationErrors = ref<BrevoValidationErrorInterface>({
    api_key: [],
    list_id: [],
});

const emit = defineEmits(['getIntegrationData']);

const getIntegrationData = () => {
    emit('getIntegrationData', brevo.value);
}

onMounted(() => {
    fetchIntegrationData();
});

const fetchIntegrationData = () => {
    axios
    .get('/api/v1/email-settings/brevo')
    .then((response: AxiosResponse) => {
        brevo.value = response.data.data.integration;
    })
    .catch((error: AxiosError) => {
        toast.error("Error while fetching integration");
    })
}
const getBrevoListIds = (api_key) =>{
    axios
        .get("/api/v1/email-settings/brevo/brevo-list-ids",{
            params: {
                api_key: api_key
            }
        })
        .then((response:AxiosResponse) => {
            listids.value = response.data;
        })
        .catch((error: AxiosError) => {
            listids.value = [];
        });
}
const debounceFn = useDebounceFn(() => {
    getIntegrationData();
    getBrevoListIds(brevo.value.api_key);
}, 600);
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
                        API Key
                    </label>
                </div>
                <div class="flex-1">
                    <div class="relative">
                        <Input
                            class="w-full"
                            placeholder="xkeysib------"
                            :type="passwordTypePassword ? 'password' : 'text'"
                            v-model="brevo.api_key"
                            @keyup="debounceFn"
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
                    <ValidationError :errors="brevoValidationErrors.api_key"/>
                </div>
            </div>
            <div class="flex items-start flex-col tablet-md:flex-row gap-4">
                <div class="basis-[200px] inline-flex items-center gap-1.5">
                    <label
                        class="text-sm font-semibold text-base-100"
                        for="email_address"
                    >
                        List Id
                    </label>
                </div>
                <div class="flex-1">
                    <div class="">
                        <select @change="getIntegrationData" v-model="brevo.list_id" class="rounded px-4 w-full shadow-1 h-11 border border-base-30 text-sm text-base-100 placeholder-base-40">
                            <option
                                v-for="(
                                data, list_index
                                ) in listids"
                                :value="list_index"
                                :key="list_index"
                            >
                                {{ data }}
                            </option>
                        </select>
                    </div>
                    <p class="text-xs text-base-70 mt-1 leading-[1.7]">
                        Please input the sending domain/subdomain you configured
                        in your Brevo dashboard. More information can be found
                        in our
                        <a href="" class="text-primary-100"
                            >Brevo Documentation</a
                        >
                    </p>
                    <ValidationError :errors="brevoValidationErrors.list_id"/>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped></style>
