<script setup lang="ts">
import Button from "@/components/Button.vue";
import ButtonOutline from "@/components/ButtonOutline.vue";
import Input from "@/components/Input.vue";
import { ref, computed, onMounted, watch } from "vue";
import VSelect from "vue-select";
import "vue-select/dist/vue-select.css";
import Brevo from "./Brevo.vue";
import SendGrid from "./SendGrid.vue";
import Other from "./Other.vue";
import ValidationError from "@/components/ValidationError.vue";
import axios, { AxiosError, AxiosResponse } from "axios";
import { createToaster } from '@/toast';

const toast = createToaster();
const selectedIntegrationData = ref<Array<any>>([]);
const selectedIntegration = ref({ label: "Trip Cart Managed Email Service", identifier: "custom" });
const IntegrationData = ref([
    { label: "Trip Cart Managed Email Service", identifier: "custom" },
    { label: "Other", identifier: "other" },
]);
const currentSetting = computed(() => {
    switch (selectedIntegration.value?.identifier) {
        case "other":
            return Other;
        default:
            return ;
    }
});

interface EmailSettingsInterface {
    sender_name : string,
    sender_email : string,
}

interface EmailSettingsValidationErrorInterface {
    sender_name : Array<string>,
    sender_email : Array<string>,
    integration_data : Array<string>,
}

const emailSettings = ref<EmailSettingsInterface>({
    sender_name : "",
    sender_email : "", 
});

const emailSettingsValidationErrors = ref<EmailSettingsValidationErrorInterface>({
    sender_name : [],
    sender_email : [],
    integration_data : [],
});
const integrationValidationErrors = ref({});

onMounted(() => {
    fetchEamilSettings();
});

const getIntegrationData = (data) => {
    selectedIntegrationData.value = data;
};

const saveIntegrationData = () => {
    emailSettingsValidationErrors.value = {
        sender_name : [],
        sender_email : [],
        integration_data : [],
    };
    axios
    .post(`/api/v1/email-settings`, {
            integration_type: selectedIntegration.value.identifier ?? 'custom',
            sender_name: emailSettings.value.sender_name,
            sender_email: emailSettings.value.sender_email,
            integration_data: selectedIntegrationData.value
        }
    )
    .then((response: AxiosResponse) => {
        toast.success("Saved Successfully");
    })
    .catch((error: AxiosError) => {
        emailSettingsValidationErrors.value = error.response.data.errors;
        integrationValidationErrors.value = formatErrorResponse(error.response.data).errors;
        toast.error("Error while saving integration");
    })
}
function formatErrorResponse(response) {
  const formattedErrors = {};

  for (const [key, value] of Object.entries(response.errors)) {
    const [parent, child] = key.split('.');

    if (!formattedErrors[parent]) {
      formattedErrors[parent] = {};
    }

    formattedErrors[parent][child] = value[0];
  }

  return {
    message: response.message,
    errors: formattedErrors
  };
}
const fetchEamilSettings = () => {
    axios
    .get('/api/v1/email-settings')
    .then((response: AxiosResponse) => {
        emailSettings.value = response.data.data.user_detail;
        selectedIntegration.value = IntegrationData.value.find((integration) => integration.identifier === response.data.data.user_detail.integration_type);
    })
    .catch((error: AxiosError) => {
        toast.error("Error while fetching email settings");
    })
}

const testConnection =  ()=>{
    axios.post(`/api/v1/email-settings/test-email-config`)
    .then((response: AxiosResponse) => {
        toast.success("Connection Successful");
    }).catch((error: AxiosError) => {
        toast.error("Test Connection Failed");
    })
};
</script>
<template>
    <div class="mt-6">
        <div class="flex flex-col tablet-md:flex-row gap-4">
            <div class="basis-[200px] inline-flex items-center gap-1.5">
                <label
                    class="text-sm font-semibold text-base-100"
                    for="email_address"
                >
                    Choose Email Provider
                </label>
            </div>
            <div class="flex-1">
                <v-select
                    v-model="selectedIntegration"
                    :options="IntegrationData"
                    clearable
                    class="max-w-[376px] w-full mb-1 text-sm"
                    placeholder="Select "
                    selectOnTab
                >
                    <template v-slot:no-options>
                        <span></span>
                    </template>
                </v-select>
                <ValidationError />
            </div>
        </div>
        <div class="border-t border-base-30 my-6"></div>
        <transition
            enter-active-class="transition ease-out duration-100"
            enter-from-class="transform opacity-0 scale-95"
            enter-to-class="transform opacity-100 scale-100"
            leave-active-class="transition ease-in duration-75"
            leave-from-class="transform opacity-100 scale-100"
            leave-to-class="transform opacity-0 scale-95"
            v-if="currentSetting"
        >
            <component :is="currentSetting" @getIntegrationData="getIntegrationData" :errors="integrationValidationErrors"/>
        </transition>

        <div class="border-t border-base-30 my-6" v-if="selectedIntegration.identifier !== 'custom'" ></div>
        <div class="space-y-6">
            <h3 class="text-xl">Sender Details</h3>
            <div class="flex flex-col tablet-md:flex-row gap-4">
                <div class="basis-[200px] inline-flex items-center gap-1.5">
                    <label
                        class="text-sm font-semibold text-base-100"
                        for="email_address"
                    >
                        From Name
                    </label>
                </div>
                <div class="flex-1">
                    <Input
                        class="w-full"
                        placeholder="Name here..."
                        type="text"
                        v-model="emailSettings.sender_name"
                    />

                    <ValidationError :errors="
                            emailSettingsValidationErrors.sender_name ?? []
                        "/>
                </div>
            </div>
            <div class="flex  flex-col tablet-md:flex-row gap-4">
                <div class="basis-[200px] inline-flex items-center gap-1.5">
                    <label
                        class="text-sm font-semibold text-base-100"
                        for="email_address"
                    >
                        From Email
                    </label>
                </div>
                <div class="flex-1">
                    <Input
                        class="w-full"
                        placeholder="user@travelsaas.com"
                        type="email"
                        v-model="emailSettings.sender_email"
                    />

                    <ValidationError :errors="
                            emailSettingsValidationErrors.sender_email ?? []
                        "/>
                </div>
            </div>

            <div class="border-t border-base-30 my-8"></div>
            <div class="flex gap-4">
                <ButtonOutline class="py-2.5 px-6 text-sm" v-if="emailSettings && selectedIntegration.identifier=='other'" @click="testConnection"> Test Connection </ButtonOutline>
                <Button classes="py-2.5 px-6 text-sm" type="submit" @click="saveIntegrationData"> Save Settings </Button>

            </div>
        </div>
    </div>
</template>

<style scoped></style>
