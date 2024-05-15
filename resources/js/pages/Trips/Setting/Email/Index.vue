<script setup lang="ts">
import { onMounted, ref } from "vue";
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import Heading from "@/components/Header.vue";
import Notification from "./Notification/Index.vue";
import Settings from "./Settings/Index.vue";
import EmailLog from "./Log/Index.vue";
import { computed } from "vue";
import axios, { AxiosError, AxiosResponse } from "axios";
import { createToaster } from '@/toast';

const toast = createToaster();
const selectedOption = ref<string>("notification");
const notifications = ref<Array<any>>([]);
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
        label: "Email Log",
        value: "emailLog",
        file: EmailLog,
    },
];

// Compute the selected tab based on the selectedOption value
const selectedTab = computed(() => {
    return tabNavigation.find((tab) => tab.value === selectedOption.value)
        ?.file;
});

const getNotifications = ()=>{
    axios.get('/api/v1/notifications')
    .then((response:AxiosResponse) => {
        notifications.value = response.data.data;
    }).catch((error:AxiosError) => {
        toast.error("Notification fetch failed");
    })
};
onMounted(() => {
    getNotifications();
});
</script>
<template>
    <layout>
        <heading />
        <main>
            <aside-menu />
            <section class="pl-[298px]">
                <div class="max-w-[1139px] p-8 bg-white ml-auto 2xl:mx-auto">
                    <h2 class="text-2xl text-base-90">Email Settings</h2>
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
