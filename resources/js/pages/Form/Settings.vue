<script setup lang="ts">
import { ref } from "vue";
import Input from "@/components/Input.vue";

const fieldModal = ref(false);

const formSetting = [
    { label: "Email Notifications", current: "email_notifications" },
    { label: "Confirmations", current: "confirmations" },
];
const currentformSetting = ref(formSetting[0].current);

function toggleHandler(index) {
    currentformSetting.value = index;
}


</script>

<template>
    <h2 class="text-3xl">Settings</h2>
    <div class="border-b border-base-30 my-6">
        <nav aria-label="Tabs" class="-mb-px flex space-x-5">
            <button
                v-for="(item, index) in formSetting"
                :key="item.label"
                :class="[
                    currentformSetting === item.current
                        ? 'border-primary-100 text-primary-100'
                        : ' border-base-30 hover:border-primary-100 hover:text-primary-100 text-base-50',
                    'inline-flex items-center border-b text-sm px-3 pb-3 text-This is whatsm font-medium',
                ]"
                @click.prevent="toggleHandler(item.current)"
            >
                {{ item.label }}
            </button>
        </nav>
    </div>
    <!-- "currentformSetting=='email_notifications'" -->

    <transition
        enter-active-class="transition ease-out duration-100"
        enter-from-class="transform opacity-0 scale-95"
        enter-to-class="transform opacity-100 scale-100"
        leave-active-class="transition ease-in duration-75"
        leave-from-class="transform opacity-100 scale-100"
        leave-to-class="transform opacity-0 scale-95"
    >
    <div class="space-y-6" v-if="currentformSetting == 'email_notifications'">
        <div class="border border-base-30 rounded-lg pt-4 px-6 pb-6">
            <h3 class="text-xl">Admin Notification</h3>
            <div class="border-b border-base-30 mt-4 mb-6"></div>
            <div class="flex flex-col tablet-md:flex-row gap-4">
                <div class="basis-[200px] inline-flex items-center gap-1.5">
                    <label
                        class="text-sm font-semibold text-base-100"
                        for="email_address"
                    >
                        To Address</label
                    >
                </div>
                <div class="flex-1">
                    <Input
                        class="w-full"
                        placeholder="Email address"
                        type="email"
                    />
                </div>
            </div>
        </div>
        <div class="border border-base-30 rounded-lg pt-4 px-6 pb-6">
            <h3 class="text-xl">Customer Notification</h3>
            <div class="border-b border-base-30 mt-4 mb-6"></div>
            <div class="space-y-4">
                <div class="flex flex-col tablet-md:flex-row gap-4">
                    <div class="basis-[200px] inline-flex items-center gap-1.5">
                        <label
                            class="text-sm font-semibold text-base-100"
                            for="email_address"
                        >
                            From Name</label
                        >
                    </div>
                    <div class="flex-1">
                        <Input
                            class="w-full"
                            placeholder="company name"
                            type="text"
                        />
                    </div>
                </div>
                <div class="flex flex-col tablet-md:flex-row gap-4">
                    <div class="basis-[200px] inline-flex items-center gap-1.5">
                        <label
                            class="text-sm font-semibold text-base-100"
                            for="email_address"
                        >
                            From Address</label
                        >
                    </div>
                    <div class="flex-1">
                        <Input
                            class="w-full"
                            placeholder="%admin_email% "
                            type="email"
                        />
                    </div>
                </div>
                <div class="flex flex-col tablet-md:flex-row gap-4">
                    <div class="basis-[200px] inline-flex items-center gap-1.5">
                        <label
                            class="text-sm font-semibold text-base-100"
                            for="email_address"
                        >
                            Reply To</label
                        >
                    </div>
                    <div class="flex-1">
                        <Input
                            class="w-full"
                            placeholder="%field_id='%'"
                            type="email"
                        />
                    </div>
                </div>
                <div class="flex flex-col tablet-md:flex-row gap-4">
                    <div class="basis-[200px] inline-flex items-center gap-1.5">
                        <label
                            class="text-sm font-semibold text-base-100"
                            for="email_address"
                        >
                            Email Subject</label
                        >
                    </div>
                    <div class="flex-1">
                        <Input
                            class="w-full"
                            placeholder="General Inquiry Form"
                            type="text"
                        />
                    </div>
                </div>
                <div class="flex flex-col tablet-md:flex-row gap-4">
                    <div class="basis-[200px]">
                        <label
                            class="text-sm font-semibold text-base-100"
                            for="email_address"
                        >
                            Email Message</label
                        >
                    </div>
                    <div class="flex-1">
                        <textarea
                            class="w-full h-32 border border-base-30 rounded-lg p-4 min-h-[164px]"
                            placeholder="%all_fields% "
                        ></textarea>
                        <p class="text-base-60 mt-1.5 text-xs">
                            To display all form fields, use the
                            <strong>%all_fields%</strong> Smart Tag.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </transition>
    <!-- "currentformSetting=='confirmations'" -->
    <transition
        enter-active-class="transition ease-out duration-100"
        enter-from-class="transform opacity-0 scale-95"
        enter-to-class="transform opacity-100 scale-100"
        leave-active-class="transition ease-in duration-75"
        leave-from-class="transform opacity-100 scale-100"
        leave-to-class="transform opacity-0 scale-95"
    >
    <div class="space-y-6" v-if="currentformSetting == 'confirmations'">
        <div class="">
            
                <label
                    class="text-sm font-semibold text-base-100"
                    for="email_address"
                >
                Successful form submission message</label
                >
                <textarea
                    class="w-full mt-1.5 h-32 border border-base-30 rounded-lg p-4 min-h-[140px]"
                    placeholder="Your text here..."
                ></textarea>
              
          
        </div>
    </div>
    </transition>
</template>
