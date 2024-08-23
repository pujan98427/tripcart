<script setup lang="ts">
import Input from "@/components/Input.vue";
import EyeOffSvg from '@/svgs/EyeOffSvg.vue';
import ValidationError from "@/components/ValidationError.vue";
import EyeSvg from '@/svgs/EyeSvg.vue';
import { ref, onMounted } from "vue";
import { createToaster } from '@/toast';
import { getSmtpSetting } from "@/services/trip";

const toast = createToaster();
let passwordTypePassword = ref(true);
interface SmtpInterface{
    host : string,
    port : number,
    username : string,
    password : string,
}

const smtp = ref<SmtpInterface>({
    host: '',
    port: null,
    username: '',
    password: '',
})


const props = defineProps({
    errors:[],
});

const emit = defineEmits(['getIntegrationData']);

const getIntegrationData = () => {
    emit('getIntegrationData', smtp.value);
}

onMounted(() => {
    fetchIntegrationData();
});

const fetchIntegrationData = async () => {
    try{
        const response = await getSmtpSetting();
        smtp.value = response.data.data.integration;
        getIntegrationData();
    }catch (e) {
        toast.error("Error while fetching integration");
    }
}

</script>
<template>
    <div class="mt-6">
        <div class="space-y-6">
            <div class="flex items-center flex-col tablet-md:flex-row gap-4">
                <div class="basis-[200px] inline-flex items-center gap-1.5">
                    <label
                        class="text-sm font-semibold text-base-100"
                        for="email_address"
                    >
                    SMTP Host
                        <span class="text-alert-red">*</span>
                    </label>
                </div>
                <div class="flex-1">
                    <div class="">
                        <Input
                            class="w-full"
                            placeholder=""
                            type="text"
                            v-model="smtp.host"
                            @input="getIntegrationData"
                        />
                    </div>

                    <ValidationError :errors="props.errors.integration_data && props.errors.integration_data.host ?[props.errors.integration_data.host] :null"/>
                </div>
            </div>
            <div class="flex items-center flex-col tablet-md:flex-row gap-4">
                <div class="basis-[200px] inline-flex items-center gap-1.5">
                    <label
                        class="text-sm font-semibold text-base-100"
                        for="email_address"
                    >
                    SMTP Port
                        <span class="text-alert-red">*</span>
                    </label>
                </div>
                <div class="flex-1">
                    <div class="">
                        <Input
                            class="w-full"
                            placeholder=""
                            type="number"
                            v-model="smtp.port"
                            @input="getIntegrationData"
                        />
                    </div>

                    <ValidationError :errors="props.errors.integration_data && props.errors.integration_data.port ?[props.errors.integration_data.port]:null"/>
                </div>
            </div>
            <div class="flex items-center flex-col tablet-md:flex-row gap-4">
                <div class="basis-[200px] inline-flex items-center gap-1.5">
                    <label
                        class="text-sm font-semibold text-base-100"
                        for="email_address"
                    >
                    SMTP Username
                        <span class="text-alert-red">*</span>
                    </label>
                </div>
                <div class="flex-1">
                    <div class="">
                        <Input
                            class="w-full"
                            placeholder=""
                            type="text"
                            v-model="smtp.username"
                            @input="getIntegrationData"
                        />
                    </div>

                    <ValidationError :errors="props.errors.integration_data && props.errors.integration_data.username?[props.errors.integration_data.username]:null"/>
                </div>
            </div>
            <div class="flex items-center flex-col tablet-md:flex-row gap-4">
                <div class="basis-[200px] inline-flex items-center gap-1.5">
                    <label
                        class="text-sm font-semibold text-base-100"
                        for="email_address"
                    >
                    SMTP Password
                        <span class="text-alert-red">*</span>
                    </label>
                </div>
                <div class="flex-1">
                    <div class="relative">
                        <Input
                            class="w-full"
                            placeholder="***********"
                            :type="passwordTypePassword ? 'password' : 'text'"
                            v-model="smtp.password"
                            @input="getIntegrationData"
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

                    <ValidationError :errors="props.errors.integration_data && props.errors.integration_data.password ?[props.errors.integration_data.password]:null"/>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped></style>
