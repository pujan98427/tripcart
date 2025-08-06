<script setup lang="ts">
import { onMounted, computed, ref } from "vue";
import SwitchToggle from "@/components/SwitchToggle.vue";
import AsideNotification from "./AsideNotification.vue";
import ValidationError from "@/components/ValidationError.vue";
import Input from "@/components/Input.vue";
import VSelect from "vue-select";
import TableLoader from "@/components/TableLoader.vue";
import "vue-select/dist/vue-select.css";
import Editor from "@/components/Editor.vue";
import Button from "@/components/Button.vue";
import HorizontalDotSvg from "@/svgs/HorizontalDotSvg.vue";
import DropdownCard from "@/components/DropdownCard.vue";
import EmailOutlineSvg from "@/svgs/EmailOutlineSvg.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import axios, { AxiosError, AxiosResponse } from "axios";
import { createToaster } from '@/toast';
import getSmartTags from "@/helpers/emailSmartTags";
import { useDebounceFn, useClipboard, rand } from "@vueuse/core";
import { Quill, QuillEditor } from "@vueup/vue-quill";
import "@vueup/vue-quill/dist/vue-quill.snow.css";
import { deleteEmailData, getEmailNotifications, saveEmailNotifications, testEmailSend } from "@/services/trip";

interface TriggerOption {
    label: string;
    value: string;
}

const toast = createToaster();

const isLoading = ref(true);
const expandDropdown = ref<boolean>(false);
const counter = ref<number>(1);
const notifications = ref<Array<any>>([]);
const notification = ref<Object>({});
const notificationType = ref<string>('admin');
const currentEmailIndex = ref(0);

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

const fetchMailTemplate = (mailType: Object, index: number) => {
    isLoading.value = true;
    notification.value = mailType;
    currentEmailIndex.value = index;
    isLoading.value = false;
};

const fetchMailOwner= (mailOwner: string) => {
    notificationType.value = mailOwner;
    if (mailOwner === "admin") {
        notification.value = notifications.value.admin_email_notifications[0];
    } else {
        notification.value = notifications.value.customer_email_notifications[0];
    }
};

interface NotificationError {
    name?: Array<string>;
    subject?: Array<string>;
    body?: Array<string>;
    trigger_timing?: Array<string>;
    trigger_duration?: Array<string>;
    trigger_unit?: Array<string>;
}
const notificationErrors = ref<Array<NotificationError>>([]);

const getNotifications = async () => {
    try {
        isLoading.value = true;
        const response = await getEmailNotifications();
        notifications.value = response.data.data;
        fetchMailOwner('customer');
    }catch (error) {
        toast.error("Notification fetch failed");
    }finally {
        isLoading.value = false;
    }

};
onMounted(() => {
    getNotifications();
});

const { copy, copied } = useClipboard();
const { copy: copyForBody, copied: copiedForBody } = useClipboard();

const addSmartTag = (text_to_add) => {
    let input = document.getElementById("notification_subject");
    let start_position = input.selectionStart;
    let end_position = input.selectionEnd;
    input.value = `${input.value.substring(
        0,
        start_position
    )}${text_to_add}${input.value.substring(end_position, input.value.length)}`;
    input.focus();
};

const addSmartTagQuill = (text_to_add) => {
    let div = document.getElementById("editorquill");
    let quill_instance = Quill.find(div);
    var caret = quill_instance.getSelection(true);
    quill_instance.insertText(caret, text_to_add);
};

const addNotification = ()=>{
    notification.value = {
        id:rand(1, 1000),
        type: notificationType.value,
        name: "",
        subject: "",
        body: "<p></p>",
        is_scheduled: false,
        trigger: "",
        trigger_timing: "",
        trigger_duration: "",
        trigger_unit: "",
        is_active: true,
        is_default: false,
        created_at: "",
    };
    if (notificationType.value === "admin") {
        notifications.value.admin_email_notifications.push(notification.value);
        currentEmailIndex.value = (notifications.value.admin_email_notifications.length-1);
    } else {
        notifications.value.customer_email_notifications.push(notification.value);
        currentEmailIndex.value = (notifications.value.customer_email_notifications.length-1);
    }

};
const saveNotification = async ()=>{
    try{
        notificationErrors.value = [];
        const response = await saveEmailNotifications(notification.value);
        notification.value = response.data.data;
        if (notificationType.value === "admin") {
            notifications.value.admin_email_notifications.splice(currentEmailIndex.value,1,notification.value);
        } else {
            notifications.value.customer_email_notifications.splice(currentEmailIndex.value,1,notification.value);
        }
        toast.success("Notification saved successfully");
    }catch (error) {
        notificationErrors.value = error.response.data.errors;
        toast.error("Notification save failed");
    }
};

const sendTestEmail = async () => {
    try {
        await testEmailSend(notification.value.id);
        toast.success("Test email sent successfully");
    }catch (error) {
        toast.error("Test email send failed");
    }
};

const deleteEmail = async () => {
    try {
        await deleteEmailData(notification.value.id);
        if (notificationType.value === "admin") {
            notifications.value.admin_email_notifications.splice(currentEmailIndex.value,1);
            notification.value = notifications.value.admin_email_notifications[0];
        } else {
            notifications.value.customer_email_notifications.splice(currentEmailIndex.value,1);
            notification.value = notifications.value.customer_email_notifications[0];
        }
        toast.success("Notification deleted successfully");

    }catch (error) {
        toast.error("Notification delete failed");
    }
};

const smartTagLists = computed(() => {
    if(notification.value?.slug==='due-payment-reminder'){
        return getSmartTags('due_payment_reminder');
    }    
    const trigger = notification.value?.trigger;
    return getSmartTags(trigger === "account" ? "account" : "default");
});

const triggerOptions = ref<Array<TriggerOption>>([{
    label: 'When a Tour is Booked',
    value: 'when-a-tour-is-booked'
}, {
    label: 'Before the Tour Starts',
    value: 'before-the-tour-starts'
}, {    
    label: 'After the Tour Ends',
    value: 'after-the-tour-ends'
}]);
</script>
<template>
    <div class="mt-8" v-if="isLoading">
        <TableLoader />
    </div>
    <div class="flex gap-5 mt-6" v-else>
        <div class="bg-primary-10 max-w-[240px] rounded-t-lg w-full space-y-4 p-4">
            <AsideNotification
                @mailType="fetchMailTemplate"
                @mailOwner="fetchMailOwner"
                @addNotification="addNotification"
                :current_notification="notification"
                :admin_notifications="notifications.admin_email_notifications"
                :customer_notifications="notifications.customer_email_notifications"
            />
        </div>
        <div class="flex-1 space-y-6 pb-24" v-if="notification">
            <div class="flex items-center justify-between">


                <div class="flex items-center gap-4">
                    <div class="basis-[200px]">
                        <label
                            for="enable_notification"
                            class="text-sm font-semibold text-base-100"
                        >
                            Enable This Notification</label
                        >
                    </div>
                    <div class="flex-1">
                        <SwitchToggle v-model="notification.is_active" id="enable_notification" name="enable_notification"/>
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
                            <div class="-my-[16px] rounded-lg ">
                                <div class="">
                                    <button
                                        class="px-3 py-2.5 cursor-pointer w-full text-left rounded-lg  flex items-center font-semibold text-sm hover:bg-[#F1F1F1]"
                                        @click="sendTestEmail"
                                    >
                                        <span class="inline-block mr-3.5 text-base-50">
                                            <EmailOutlineSvg /></span
                                        ><span>Send Test Email</span>
                                    </button>
                                </div>
                                <div class="border-b border-base-20"></div>

                                <div class="" v-if="! notification.is_default">
                                    <button
                                        class="px-3 py-2.5 cursor-pointer text-alert-red w-full text-left   flex items-center font-semibold text-sm hover:bg-[#F1F1F1]"
                                        @click="deleteEmail"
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
                        type="url"
                        v-model="notification.name"
                    />
                    <ValidationError
                        :errors="
                            notificationErrors.name ?? []
                        "
                    />
                </div>
            </div>
            <!-- field -->
            <div class="">
                <div class="flex justify-end">
                    <span
                        class="text-xs text-base-500"
                        v-if="copied"
                    >Copied</span
                    >
                    <select
                        class="sass-ui !bg-base-20   inline-block py-1.5 mb-2 text-sm rounded-lg  px-4 font-semibold text-base-400  "
                        id="smart_tag_for_subject"
                        @change="
                            addSmartTag(
                                (
                                    $event.target as HTMLSelectElement
                                ).value
                            )
                        "
                    >
                        <!-- use select 2 -->
                        <option value="" selected disabled>
                            Personalization
                        </option>
                        <option
                            :value="tag"
                            v-for="(
                                tag, index
                            ) in smartTagLists"
                            :key="index"
                        >
                            {{ tag }}
                        </option>
                    </select>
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
                            id="notification_subject"
                            class="w-full"
                            type="text"
                            v-model="notification.subject"
                        />
                        <ValidationError :errors="
                            notificationErrors.subject ?? []
                        "/>
                    </div>
                </div>
            </div>
            <!-- field -->
            <!-- <div class="flex items-center gap-4" v-if="! notification.is_default">
                <div class="basis-[200px]">
                    <label
                        for="schedule_email"
                        class="text-sm font-semibold text-base-100"
                    >
                        Schedule this email</label
                    >
                </div>
                <div class="flex-1">
                    <SwitchToggle v-model="notification.is_scheduled" id="schedule_email" name="schedule_email"/>
                </div>
            </div> -->
            <!-- field -->
            <template v-if="!notification.is_default">
                <div class="flex flex-col tablet-md:flex-row gap-4">
                    <div class="basis-[200px] inline-flex items-center gap-1.5">
                        <label
                            for="enable_breadcrumb"
                            class="text-sm font-semibold text-base-100"
                        >
                            Trigger <span class="text-alert-red">*</span>
                        </label>
                    </div>
                    <div class="flex-1">
                        <v-select
                            :options="triggerOptions"
                            clearable
                            v-model="notification.trigger_timing"
                            class="w-full text-sm"
                            placeholder="Trigger"
                            selectOnTab
                            label="label"
                            :reduce="option => option.value"
                        >
                            <template v-slot:no-options>
                                <span></span>
                            </template>
                        </v-select>
                        <ValidationError
                            :errors="
                                notificationErrors.trigger_timing ?? []
                            "
                        />
                    </div>
                </div>
                <div class="flex flex-col tablet-md:flex-row gap-4">
                    <div class="basis-[200px] inline-flex items-center gap-1.5">
                        <label
                            for="enable_breadcrumb"
                            class="text-sm font-semibold text-base-100"
                        >
                            Schedule this email <span class="text-alert-red">*</span>
                        </label>
                    </div>
                    <div class="flex-1 flex gap-4">
                        <div class="flex-1">
                            <v-select
                                :options="[1,2,3,4,5,6,7,8,9,10]"
                                clearable
                                v-model="notification.trigger_duration"
                                class="w-full text-sm"
                                placeholder="Duration"
                                selectOnTab
                            >
                                <template v-slot:no-options>
                                    <span></span>
                                </template>
                            </v-select>
                            <ValidationError
                                :errors="
                                    notificationErrors.trigger_duration ?? []
                                "
                            />
                        </div>
                        <div class="flex-1">
                            <v-select
                                :options="['Minute','Hour','Day','Week','Month']"
                                clearable
                                v-model="notification.trigger_unit"
                                class="w-full text-sm"
                                placeholder="Period"
                                selectOnTab
                            >
                                <template v-slot:no-options>
                                    <span></span>
                                </template>
                            </v-select>
                            <ValidationError
                                :errors="
                                    notificationErrors.trigger_unit ?? []
                                "
                            />
                        </div>
                    </div>
                </div>
            </template>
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
                    <div class="space-x-2">
                        <span
                            class="text-xs"
                            v-if="copiedForBody"
                        >Copied</span
                        >
                        <select
                            class="sass-ui !bg-base-20 min-w-[210px]  inline-block py-1.5  text-sm rounded-lg  px-4 font-semibold text-base-400 "
                            @change="
                                addSmartTagQuill(
                                    (
                                        $event.target as HTMLSelectElement
                                    ).value
                                )
                            "
                        >
                            <!-- use select 2 -->
                            <option value="" selected disabled>
                                Personalization
                            </option>
                            <option
                                :value="tag"
                                v-for="(
                                    tag, index
                                ) in smartTagLists"
                                :key="index"
                            >
                                {{ tag }}
                            </option>
                        </select>
                    </div>
                </div>

                <div class="mt-4">
                    <QuillEditor
                        id="editorquill"
                        theme="snow"
                        toolbar="essential"
                        content-type="html"
                        style="min-height: 400px;font-size:14px !important;     font-family: inherit;"
                        v-model:content="
                            notification.body
                        "
                    />
                </div>
                <ValidationError
                    :errors="
                            notificationErrors.body ?? []
                        "
                />
            </div>
            <!-- field -->
            <Button class="py-2 px-6 mt-6" @click="saveNotification">Save</Button>
        </div>
    </div>
</template>


