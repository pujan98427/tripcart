<script setup lang="ts">
import { onMounted, ref } from "vue";
import SwitchToggle from "@/components/SwitchToggle.vue";
import AsideNotification from "./AsideNotification.vue";
import ValidationError from "@/components/ValidationError.vue";
import Input from "@/components/Input.vue";
import VSelect from "vue-select";
import "vue-select/dist/vue-select.css";
import Editor from "@/components/Editor.vue";
import Button from "@/components/Button.vue";
import HorizontalDotSvg from "@/svgs/HorizontalDotSvg.vue";
import DropdownCard from "@/components/DropdownCard.vue";
import EmailOutlineSvg from "@/svgs/EmailOutlineSvg.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import axios, { AxiosError, AxiosResponse } from "axios";
import { createToaster } from '@/toast';

const toast = createToaster();

const expandDropdown = ref<boolean>(false);
const counter = ref<number>(1);
const notifications = ref<Array<any>>([]);
function showDropdown() {
    if (expandDropdown.value) {
        expandDropdown.value = false;
        counter.value = 1;
    } else {
        expandDropdown.value = true;
    }
}

function outsideClicked() {
    if (expandDropdown.value) {
        if (counter.value > 1) {
            counter.value = 1;
            expandDropdown.value = false;
        } else {
            counter.value++;
        }
    }
}
const personalizationData = ref([
    { label: "{Full name}", value: "%trip_name%" },
    { label: "{First name}", value: "%trip_name%" },
    { label: "{Last name}", value: "%trip_name%" },
]);
function fetchMailTemplate(mailType: string) {
    console.log(mailType);
}
function fetchMailOwner(mailOwner: string) {
    console.log(mailOwner);
}
const getNotifications = ()=>{
    axios.get('/api/v1/email/notifications')
    .then((response: AxiosResponse) => {
        notifications.value = response.data.data;
    }).catch((error: AxiosError) => {
        toast.error("Notification fetch failed");
    })
};
onMounted(() => {
    getNotifications();
});
</script>
<template>
    <div class="flex gap-5 mt-6">
        <div class="bg-primary-10 max-w-[237px] rounded-t-lg w-full space-y-4 p-4">
            <AsideNotification
                @mailType="fetchMailTemplate"
                @mailOwner="fetchMailOwner"
                :admin_notifications="notifications.admin_email_notifications"
                :customer_notifications="notifications.customer_email_notifications"
            />
        </div>
        <div class="flex-1 space-y-6 pb-24">
            <div class="flex items-center justify-between">
                

                <div class="flex items-center gap-4">
                    <div class="basis-[200px]">
                        <label
                            for="enable_breadcrumb"
                            class="text-sm font-semibold text-base-100"
                        >
                            Enable This Notification</label
                        >
                    </div>
                    <div class="flex-1">
                        <SwitchToggle />
                    </div>
                </div>
                <span class="text-base-100 pl-2 relative">
                    <span
                        :class="expandDropdown ? 'bg-[#EFF1F5]' : ''"
                        class="cursor-pointer hover:bg-[#EFF1F5] inline-block rounded-md px-1"
                        @click="showDropdown"
                    >
                        <HorizontalDotSvg />
                    </span>
                    <transition
                        enter-active-class="transition ease-out duration-100"
                        enter-from-class="transform opacity-0 scale-95"
                        enter-to-class="transform opacity-100 scale-100"
                        leave-active-class="transition ease-in duration-75"
                        leave-from-class="transform opacity-100 scale-100"
                        leave-to-class="transform opacity-0 scale-95"
                    >
                        <DropdownCard
                            v-if="expandDropdown"
                            :left="true"
                            class="min-w-[250px] right-0 z-10"
                            @outside="outsideClicked"
                        >
                            <div class="-my-3">
                                <div class="">
                                    <button
                                        class="px-3 py-2.5 cursor-pointer w-full text-left   flex items-center font-semibold text-sm hover:bg-[#F1F1F1]"
                                        to="#"
                                    >
                                        <span class="inline-block mr-3.5 text-base-50">
                                            <EmailOutlineSvg /></span
                                        ><span>Send Test Email</span>
                                    </button>
                                </div>
                                <div class="border-b border-base-20"></div>

                                <div class="">
                                    <button
                                        class="px-3 py-2.5 cursor-pointer text-alert-red w-full text-left   flex items-center font-semibold text-sm hover:bg-[#F1F1F1]"
                                        to="#"
                                    >
                                        <span class="inline-block mr-3.5">
                                            <DeleteSvg /></span
                                        ><span>Delete Notification</span>
                                    </button>
                                </div>

                            </div>

                            
                        </DropdownCard>
                    </transition>
                </span>
            </div>
            <!-- field -->
            <div class="flex flex-col tablet-md:flex-row gap-4">
                <div class="basis-[200px] inline-flex items-center gap-1.5">
                    <label
                        class="text-sm font-semibold text-base-100"
                        for="email_address"
                    >
                        Name <span class="text-alert-red">*</span></label
                    >
                </div>
                <div class="flex-1">
                    <Input
                        class="w-full"
                        value="Booking Confirmation"
                        type="url"
                    />
                    <ValidationError />
                </div>
            </div>
            <!-- field -->
            <div class="">
                <div class="flex justify-end">
                    <v-select
                        :options="personalizationData"
                        clearable
                        class="no-border max-w-[150px] w-full mb-1 text-sm"
                        placeholder="Personalization"
                        selectOnTab
                    >
                        <template v-slot:no-options>
                            <span></span>
                        </template>
                    </v-select>
                </div>
                <div class="flex flex-col tablet-md:flex-row gap-4">
                    <div class="basis-[200px] inline-flex items-center gap-1.5">
                        <label
                            class="text-sm font-semibold text-base-100"
                            for="email_address"
                        >
                            Subject</label
                        >
                    </div>
                    <div class="flex-1">
                        <Input
                            class="w-full"
                            value="%trip_name% has been booked."
                            type="url"
                        />
                        <ValidationError />
                    </div>
                </div>
            </div>
            <!-- field -->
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
                        :options="personalizationData"
                        clearable
                        class="max-w-[234px] w-full mb-1 text-sm"
                        placeholder="Booking Confirmation"
                        selectOnTab
                    >
                        <template v-slot:no-options>
                            <span></span>
                        </template>
                    </v-select>
                    <ValidationError />
                </div>
            </div>
            <!-- field -->
            <div class="flex items-center gap-4">
                <div class="basis-[200px]">
                    <label
                        for="enable_breadcrumb"
                        class="text-sm font-semibold text-base-100"
                    >
                        Schedule this email</label
                    >
                </div>
                <div class="flex-1">
                    <SwitchToggle />
                </div>
            </div>
            <!-- field -->
            <div class="flex items-end gap-4">
                <div class="flex-1">
                    <label
                        for="enable_breadcrumb"
                        class="text-sm font-semibold text-base-100"
                    >
                        Schedule
                    </label>
                    <v-select
                        :options="personalizationData"
                        clearable
                        class="w-full text-sm"
                        placeholder="Booking Confirmation"
                        selectOnTab
                    >
                        <template v-slot:no-options>
                            <span></span>
                        </template>
                    </v-select>
                </div>
                <div class="flex-1">
                    <label
                        for="enable_breadcrumb"
                        class="text-sm font-semibold text-base-100"
                    >
                        Choose when
                    </label>
                    <v-select
                        :options="personalizationData"
                        clearable
                        class="w-full text-sm"
                        placeholder="Booking Confirmation"
                        selectOnTab
                    >
                        <template v-slot:no-options>
                            <span></span>
                        </template>
                    </v-select>
                </div>
                <div class="flex-1">
                    <v-select
                        :options="personalizationData"
                        clearable
                        class="w-full text-sm"
                        placeholder="Booking Confirmation"
                        selectOnTab
                    >
                        <template v-slot:no-options>
                            <span></span>
                        </template>
                    </v-select>
                </div>
            </div>
            <!-- border -->
            <div class="border-b border-base-30"></div>
            <!-- field -->
            <div class="">
                <div class="flex items-center justify-between">
                    <label
                        for="enable_breadcrumb"
                        class="text-sm font-semibold text-base-100"
                    >
                        Email Content
                    </label>
                    <v-select
                        :options="personalizationData"
                        clearable
                        class="no-border max-w-[150px] w-full text-sm"
                        placeholder="Personalization"
                        selectOnTab
                    >
                        <template v-slot:no-options>
                            <span></span>
                        </template>
                    </v-select>
                </div>
                <div class="border-b border-base-30 mt-4"></div>
                <div class="mt-6">
                    <Editor
                        :note="text"
                        class="min-h-[120px]"
                        @save-note="saveNote"
                    />
                </div>
                <div class="border-b border-base-30 mt-6"></div>
            </div>
            <!-- field -->
            <Button class="py-2 px-6">Save</Button>
        </div>
    </div>
</template>

<style scoped></style>
