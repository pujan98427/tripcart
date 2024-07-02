<script setup lang="ts">
import { ref } from "vue";
import Button from "@/components/Button.vue";
import ButtonOutlinePrimary from "@/components/ButtonOutlinePrimary.vue";
import Input from "@/components/Input.vue";
import Modal from "@/components/Modal.vue";
import RadioToggle from "@/components/RadioToggle.vue";
import SwitchToggle from "@/components/SwitchToggle.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import DragSvg from "@/svgs/DragSvg.vue";

const fieldModal = ref(false);

function toggleFieldModal() {
    fieldModal.value = !fieldModal.value;
}
function closeFieldModal() {
    fieldModal.value = false;
}
</script>

<template>
    <h2 class="text-3xl">Settings</h2>

    <div class="">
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
                    <div class="basis-[200px] ">
                        <label
                            class="text-sm font-semibold text-base-100"
                            for="email_address"
                        >
                            Email Message</label
                        >
                    </div>
                    <div class="flex-1">
                      
                        <textarea
                                   
                                    class="mt-1.5 w-full h-32 border border-base-30 rounded-lg p-4 min-h-[164px]"
                                    placeholder="%all_fields% ">
                                
                                </textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
