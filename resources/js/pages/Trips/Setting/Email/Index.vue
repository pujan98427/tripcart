<script setup lang="ts">
import { onMounted, ref,computed } from "vue";
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import Heading from "@/components/Header.vue";
import Notification from "./Notification/Index.vue";
import Settings from "./Settings/Index.vue";
// import EmailLog from "./Log/TravelInsuranceSetting.vue";
import EmailHeaderFooter from "./HeaderFooter/Index.vue";
import EmailLog from "./EmailLog/Index.vue";
import { checkSmtpConfig } from "@/services/trip";
import { useEventBus } from "@/eventBus";
const { onEvent } = useEventBus();

const selectedOption = ref<string>("notification");
// Define the tab navigation options
const tabNavigation = [
    {
        label: "Notifications",
        value: "notification",
        file: Notification,
    },
    {
        label: "Settings",
        value: "settings",
        file: Settings,
    },
    {
        label: "Email Header/Footer",
        value: "emailHeaderFooter",
        file: EmailHeaderFooter,
    },
    {
        label: "Email Logs",
        value: "emailLogs",
        file: EmailLog,
    },
];

// Compute the selected tab based on the selectedOption value
const selectedTab = computed(() => {
    return tabNavigation.find((tab) => tab.value === selectedOption.value)
        ?.file;
});

const showSMTPWarning = ref(false);

const checkSMTPConfig = async () => {
    try {
        const response = await checkSmtpConfig();
        if (response.data.data.integration) {
            showSMTPWarning.value = false;
        }
    } catch (error) {
        showSMTPWarning.value = true;
    }
};

onMounted(() => {
    checkSMTPConfig();
    onEvent("smtp-setup", () => {
        checkSMTPConfig();
    });
});
</script>
<template>
    <layout>
        <heading />
        <main>
            <aside-menu />
            <section class="pl-[282px]">
                <div class="max-w-[1139px] p-8 pr-16 laptop-md:pr-20 bg-white mx-auto">
                    <h2 class="text-3xl text-base-90">Email Settings</h2>
                    <div
                        v-if="showSMTPWarning"
                        class="bg-[#FFF5EB] border border-[#E3B98E] px-6 py-4 rounded-lg mt-6"
                    >
                        <div class="space-y-1">
                            <div class="text-sm pl-9 relative text-base-100">
                                <span
                                    class="inline-block mr-4 align-text-bottom absolute left-0 top-0"
                                >
                                    <svg
                                        width="22"
                                        height="19"
                                        viewBox="0 0 22 19"
                                        fill="none"
                                        xmlns="http://www.w3.org/2000/svg"
                                    >
                                        <path
                                            d="M0 19L11 0L22 19H0ZM11 16C11.2833 16 11.5208 15.9042 11.7125 15.7125C11.9042 15.5208 12 15.2833 12 15C12 14.7167 11.9042 14.4792 11.7125 14.2875C11.5208 14.0958 11.2833 14 11 14C10.7167 14 10.4792 14.0958 10.2875 14.2875C10.0958 14.4792 10 14.7167 10 15C10 15.2833 10.0958 15.5208 10.2875 15.7125C10.4792 15.9042 10.7167 16 11 16ZM10 13H12V8H10V13Z"
                                            fill="#F2983E"
                                        />
                                    </svg>
                                </span>
                                <h2>Send Emails from Your Own Domain – Set Up SMTP!</h2>
                                <p class="mt-1">
                                    Configure your SMTP in Tripcart to ensure emails are sent from your own domain, improving deliverability and trust. This prevents emails from landing in spam and helps your customers recognize your messages.
                                    <a
                                        href="https://docs.tripcart.com/article/configure-smtp-for-your-website/#3-toc-title"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="text-primary-100 font-semibold underline-offset-4 mt-1 underline hover:underline-offset-[6px]"
                                    >
                                    Read Documentation
                                    </a>
                                </p>
                            </div>
                        </div>
                    </div>
                    <div
                        class="flex gap-5 bg-white mt-6 border-b border-base-30"
                    >
                        <span class="" v-for="element in tabNavigation">
                            <input
                                :id="`travel-${element.value}`"
                                v-model="selectedOption"
                                class="hidden peer"
                                name="emailTab"
                                type="radio"
                                :value="element.value"
                            />
                            <label
                                class="block py-3.5 cursor-pointer text-sm font-semibold border-b-2 peer-checked:border-primary-100 hover:border-primary-100 peer-checked:text-primary-100 hover:text-primary-500 hover:text-border-500 transition-all duration-300 w-full text-center ease-in-out px-1"
                                :class="
                                    selectedOption == element.value
                                        ? 'text-primary-100 border-primary-100'
                                        : 'text-base-50 border-white'
                                "
                                :for="`travel-${element.value}`"
                            >
                                {{ element.label }}
                            </label>
                        </span>
                    </div>
                    <transition
                        enter-active-class="transition ease-out duration-100"
                        enter-from-class="transform opacity-0 scale-95"
                        enter-to-class="transform opacity-100 scale-100"
                        leave-active-class="transition ease-in duration-75"
                        leave-from-class="transform opacity-100 scale-100"
                        leave-to-class="transform opacity-0 scale-95"
                    >
                        <component :is="selectedTab"> </component>
                    </transition>
                </div>
            </section>
        </main>
    </layout>
</template>

<style scoped></style>
