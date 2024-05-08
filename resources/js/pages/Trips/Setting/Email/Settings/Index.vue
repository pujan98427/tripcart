<script setup lang="ts">
import Button from "@/components/Button.vue";
import ButtonOutline from "@/components/ButtonOutline.vue";
import Input from "@/components/Input.vue";
import { ref, computed } from "vue";
import VSelect from "vue-select";
import "vue-select/dist/vue-select.css";
import Brevo from "./Brevo.vue";
import SendGrid from "./SendGrid.vue";
import Other from "./Other.vue";

const selectedIntegration = ref([{ label: "Brevo", identifier: "brevo" }]);
const IntegrationData = ref([
    { label: "Brevo", identifier: "brevo" },
    { label: "sendGrid", identifier: "sendgrid" },
    { label: "other", identifier: "other" },
]);
const currentSetting = computed(() => {
    switch (selectedIntegration.value?.identifier) {
        case "brevo":
            return Brevo;
        case "sendgrid":
            return SendGrid;
        case "other":
            return Other;
        default:
            return Brevo;
    }
});
</script>
<template>
    <div class="mt-6">
        <div class="flex flex-col tablet-md:flex-row gap-4">
            <div class="basis-[200px] inline-flex items-center gap-1.5">
                <label
                    class="text-sm font-semibold text-base-100"
                    for="email_address"
                >
                    Trigger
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
        >
            <component :is="currentSetting" />
        </transition>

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
                    </label>
                </div>
                <div class="flex-1">
                    <Input
                        class="w-full"
                        placeholder="Name here..."
                        type="url"
                    />

                    <ValidationError />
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
                        type="url"
                    />

                    <ValidationError />
                </div>
            </div>

            <div class="border-t border-base-30 my-8"></div>
            <div class="flex gap-4">
                <ButtonOutline class="py-2.5 px-6 text-sm"> Test Connection </ButtonOutline>
                <Button classes="py-2.5 px-6 text-sm" type="submit"> Save Settings </Button>

            </div>
        </div>
    </div>
</template>

<style scoped></style>
