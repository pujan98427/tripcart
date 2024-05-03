<script setup lang="ts">
import { ref } from "vue";
import SwitchToggle from "@/components/SwitchToggle.vue";
import AsideNotification from "./AsideNotification.vue";
import ValidationError from "@/components/ValidationError.vue";
import Input from "@/components/Input.vue";
import VSelect from "vue-select";
import "vue-select/dist/vue-select.css";
import Editor from '@/components/Editor.vue';
import Button from "@/components/Button.vue";
const personalizationData = ref([
    { label: "{Full name}", value: "%trip_name%" },
    { label: "{First name}", value: "%trip_name%" },
    { label: "{Last name}", value: "%trip_name%" }
    ]);
</script>
<template>
    <div class="flex gap-5 mt-6">
        <div class="bg-primary-10 max-w-[237px] w-full space-y-4 p-4">
            <AsideNotification />
        </div>
        <div class="flex-1 space-y-6">
            <div class="flex items-center gap-4">
                <div class="  basis-[200px]">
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
                    <ValidationError  />
                </div>
            </div>
            <!-- field -->
            <div class="">
                <div class="flex  justify-end">
                  
                    <v-select
                        :options="personalizationData"
                        clearable
                        class="no-border max-w-[150px] w-full mb-1"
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
                        <ValidationError  />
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
                    Trigger </label
                    >
                </div>
                <div class="flex-1">
                    <v-select
                        :options="personalizationData"
                        clearable
                        class=" max-w-[234px] w-full mb-1"
                        placeholder="Booking Confirmation"
                        selectOnTab
                    >
                        <template v-slot:no-options>
                            <span></span>
                        </template>
                        
                    </v-select>
                    <ValidationError  />
                </div>
            </div>
            <!-- field -->
            <div class="flex items-center gap-4">
                <div class="  basis-[200px]">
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
                <div class=" flex-1 ">
                    <label
                        for="enable_breadcrumb"
                        class="text-sm font-semibold text-base-100"
                    >
                    Schedule </label
                    >
                    <v-select
                        :options="personalizationData"
                        clearable
                        class=" w-full "
                        placeholder="Booking Confirmation"
                        selectOnTab
                    >
                        <template v-slot:no-options>
                            <span></span>
                        </template>
                        
                    </v-select>
                </div>
                <div class=" flex-1 ">
                    <label
                        for="enable_breadcrumb"
                        class="text-sm font-semibold text-base-100"
                    >
                    Choose when </label
                    >
                    <v-select
                        :options="personalizationData"
                        clearable
                        class=" w-full "
                        placeholder="Booking Confirmation"
                        selectOnTab
                    >
                        <template v-slot:no-options>
                            <span></span>
                        </template>
                        
                    </v-select>
                </div>
                <div class=" flex-1 ">
                    <v-select
                        :options="personalizationData"
                        clearable
                        class=" w-full "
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
                    Email Content </label
                    >
                    <v-select
                        :options="personalizationData"
                        clearable
                        class="no-border max-w-[150px] w-full "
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
                    <Editor :note="text" class="min-h-[120px]" @save-note="saveNote" />

                </div>
                <div class="border-b border-base-30 mt-6"></div>
            </div>
             <!-- field -->
             <Button class="py-2 px-6">Save</Button>
        </div>
    </div>
</template>

<style scoped></style>
