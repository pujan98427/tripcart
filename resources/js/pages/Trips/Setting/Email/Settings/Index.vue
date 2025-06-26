<script setup lang="ts">
import Button from "@/components/Button.vue";
import TableLoader from "@/components/TableLoader.vue";
import ButtonOutline from "@/components/ButtonOutline.vue";
import Input from "@/components/Input.vue";
import { ref, computed, onMounted, watch } from "vue";
import VSelect from "vue-select";
import "vue-select/dist/vue-select.css";
import Other from "./Other.vue";
import ValidationError from "@/components/ValidationError.vue";
import { createToaster } from '@/toast';
import { getEmailSetting, saveEmailSetting, testEmailConfig } from "@/services/trip";
import SpinnerSvg1 from "@/svgs/SpinnerSvg1.vue";

const toast = createToaster();
const loading = ref(true);
const selectedIntegrationData = ref<Array<any>>([]);
const selectedIntegration = ref({ label: "Tripcart", identifier: "custom" });
const IntegrationData = ref([
    { label: "Tripcart", identifier: "custom" },
    { label: "Other SMTP", identifier: "other" },
]);
import { useEventBus } from "@/eventBus";
const { emitEvent } = useEventBus();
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

const saveIntegrationData = async () => {
    emailSettingsValidationErrors.value = {
        sender_name : [],
        sender_email : [],
        integration_data : [],
    };
    try{
        emailSettingsValidationErrors.value = {
            sender_name : [],
            sender_email : [],
            integration_data : [],
        };
        const response = await saveEmailSetting({
            integration_type: selectedIntegration.value.identifier ?? 'custom',
            sender_name: emailSettings.value.sender_name,
            sender_email: emailSettings.value.sender_email,
            integration_data: selectedIntegrationData.value
        });
        emitEvent("smtp-setup");
        emailSettingsValidationErrors.value = {
            sender_name : [],
            sender_email : [],
            integration_data : [],
        };
        integrationValidationErrors.value = {};
        toast.success("Saved Successfully");
    }catch (error) {
        emailSettingsValidationErrors.value = error.response.data.errors;
        integrationValidationErrors.value = formatErrorResponse(error.response.data).errors;
        toast.error("Error while saving integration");
    }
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
const fetchEamilSettings = async () => {
    try{
        const response = await getEmailSetting();
        emailSettings.value = response.data.data.user_detail;
        selectedIntegration.value = IntegrationData.value.find((integration) => integration.identifier === response.data.data.user_detail.integration_type);
    }catch (e) {
        toast.error("Error while fetching email settings");
    }finally {
        loading.value = false;
    }
}

const testingConnection = ref(false);
const testConnection = async () => {
    try{
        testingConnection.value = true;
        const response = await testEmailConfig({
            integration_type: selectedIntegration.value.identifier ?? 'custom',
            sender_name: emailSettings.value.sender_name,
            sender_email: emailSettings.value.sender_email,
            integration_data: selectedIntegrationData.value
    });
        toast.success("Test Email Sent Successfully");
    }catch (e) {
        testingConnection.value = false;
        if (e.response.status === 422) {
            toast.error("Invalid Credentials");
        } else {
            toast.error(e.response.data.message);
        }
    }
    testingConnection.value = false;
};
</script>
<template>
    <div class="" v-if="loading">
        <TableLoader />
    </div>
    <div class="mt-6" v-else>
        <div class="flex flex-col tablet-md:flex-row gap-4">
            <div class="basis-[200px] inline-flex items-center gap-1.5">
                <label
                    class="text-sm font-semibold text-base-100"
                    for="email_address"
                >
                    Email SMTP Provider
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
                <p class="text-xs mt-2">
                    We recommend setting up your own SMTP to ensure customers receive emails directly from your address.<b>With </b><a class="text-primary-100" href="https://get.brevo.com/ld39zr1vegy6" target="_blank" rel="noopener noreferrer">Brevo SMTP</a>, you can send up to 300 emails per day for free.
                </p>
                <ValidationError />
            </div>
        </div>

        <div class="border-t border-base-30 my-6"></div>
        <div class="space-y-6">
            <h3 class="text-xl">Sender Details</h3>
            <div class="flex flex-col tablet-md:flex-row gap-4">
                <div class="basis-[200px] inline-flex items-center gap-1.5">
                    <label
                        class="text-sm font-semibold text-base-100"
                        for="email_address"
                    >
                        From Name
                        <span class="text-alert-red">*</span>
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
                        {{ selectedIntegration.identifier == 'custom'?'Reply To':'From Email'  }}
                        <span class="text-alert-red">*</span>
                    </label>
                </div>
                <div class="flex-1">
                    <Input
                        class="w-full"
                        placeholder="user@domain.com"
                        type="email"
                        v-model="emailSettings.sender_email"
                    />

                    <ValidationError :errors="
                            emailSettingsValidationErrors.sender_email ?? []
                        "/>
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
            <div class="flex gap-4">
                <ButtonOutline class="admin py-2.5 px-6 text-sm" v-if="emailSettings && selectedIntegration.identifier=='other'" @click="testConnection">
                    <span class="inline-block mr-1"  v-if="testingConnection"><SpinnerSvg1 /></span> Test Connection
                </ButtonOutline>
                <Button classes="admin py-2.5 px-6 text-sm" type="submit" @click="saveIntegrationData"> Save Settings </Button>

            </div>
        </div>
    </div>
</template>

<style scoped></style>
