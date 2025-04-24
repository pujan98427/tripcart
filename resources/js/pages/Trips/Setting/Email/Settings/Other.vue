<script setup lang="ts">
import Input from "@/components/Input.vue";
import EyeOffSvg from '@/svgs/EyeOffSvg.vue';
import ValidationError from "@/components/ValidationError.vue";
import EyeSvg from '@/svgs/EyeSvg.vue';
import { ref, onMounted } from "vue";
import { createToaster } from '@/toast';
import VSelect from "vue-select";
import "vue-select/dist/vue-select.css";
import { getSmtpSetting } from "@/services/trip";

const toast = createToaster();
let passwordTypePassword = ref(true);
interface SmtpInterface{
    host : string,
    port : number,
    username : string,
    password : string,
    encryption : string,
}

const smtp = ref<SmtpInterface>({
    host: '',
    port: null,
    username: '',
    password: '',
    encryption: 'tls',
})


const props = defineProps({
    errors:[],
});

const emit = defineEmits(['getIntegrationData']);

const getIntegrationData = () => {
    emit('getIntegrationData', smtp.value);
}
const encryptionValue = ref({});
onMounted(() => {
    fetchIntegrationData();
});

const fetchIntegrationData = async () => {
    try{
        const response = await getSmtpSetting();
        smtp.value = response.data.data.integration;
        if(smtp.value.encryption=='tls'){
            encryptionValue.value = {label:'TLS', value:'tls'};
        }else if(smtp.value.encryption=='ssl'){
            encryptionValue.value = {label:'SSL', value:'ssl'};
        }else{
            encryptionValue.value = {label:'None', value:'null'};
        }
        getIntegrationData();
    }catch (e) {
        toast.error("Error while fetching integration");
    }
}

const encryptionOptions = [
    { label: 'TLS', value: 'tls' },
    { label: 'SSL', value: 'ssl' },
    { label: 'None', value: 'none' },
];
const setEncryption = () => {
    console.log(encryptionValue.value);
    if(encryptionValue.value.value=='null'){
        smtp.value.encryption = null;
    }else{
        smtp.value.encryption = encryptionValue.value.value;
    }
    console.log(smtp.value);
    getIntegrationData();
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
                        for="encryption"
                    >
                    Encryption
                        <span class="text-alert-red">*</span>
                    </label>
                </div>
                <div class="flex-1">
                    <div class="">
                        <v-select
                            v-model="encryptionValue"
                            @update:model-value="setEncryption"
                            :options="encryptionOptions"
                            clearable
                            class="max-w-[376px] w-full mb-1 text-sm"
                            placeholder="Select Encryption"
                            selectOnTab
                        >
                            <template v-slot:no-options>
                                <span></span>
                            </template>
                        </v-select>
                    </div>

                    <ValidationError :errors="props.errors.integration_data && props.errors.integration_data.encryption ?[props.errors.integration_data.encryption]:null"/>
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
