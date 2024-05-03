<script setup lang="ts">
import Button from "@/components/Button.vue";
import AddSvg from "@/svgs/AddSvg.vue";
import { ref } from "vue";
//admin as default selector
const ACSelector = ref<string>("Admin");
// Define the tab navigation options
const ACNavigation = [
    {
        label: "Admin",
        value: "admin",
        // file: Notification,
    },
    {
        label: "Customers",
        value: "customers",
        // file: Settings,
    },
];
const mailTypes = [
    {
        id:1,
        label: "Booking Confirmation",
        
    },
    {
        id:2,
        label: "Payment Pending",
        
    },
    {
        id:3,
        label: "Payment Failed",
        
    },
    {
        id:4,
        label: "Booking Canceled",
        
    },
    {
        id:5,
        label: "Trip Reschedule",
        
    },
  
];
</script>
<template>
    <div class="p-1 rounded-lg flex items-center space-x-[1px]">
        <span class="flex-1" v-for="element in ACNavigation">
            <input
                :id="`travel-${element.value}`"
                v-model="ACSelector"
                class="hidden peer"
                name="AcTab"
                type="radio"
                :value="element.value"
            />
            <label
                class="inline-block gap-2 py-2 [&>*:not(:last-child)]:rounded-l-lg last-child:rounded-r-lg cursor-pointer text-sm hover:text-primary-100 bg-white transition-all font-semibold duration-300 ease-in-out px-4 w-full text-center"
                :class="
                    ACSelector == element.value
                        ? 'text-primary-100 '
                        : 'text-base-100'
                "
                :for="`travel-${element.value}`"
            >
                {{ element.label }}
            </label>
        </span>
        
    </div>
    <div class="space-y-4">
            <Button
                class="flex items-center justify-center text-sm font-semibold gap-2 py-[11px] px-4 w-full"
               
            >
                <span><AddSvg /></span>
                Create Notification
            </Button>
            <button v-for="(mailType,index) in mailTypes" :key="index" class="w-[calc(100%_+_16px)] rounded-l-md bg-white text-sm hover:bg-primary-20 px-4 py-3">
                {{mailType.label}}
            </button>
        </div>
</template>

<style scoped></style>
