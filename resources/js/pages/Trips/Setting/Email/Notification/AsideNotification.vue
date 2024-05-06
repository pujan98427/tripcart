<script setup lang="ts">
import Button from "@/components/Button.vue";
import AddSvg from "@/svgs/AddSvg.vue";
import { ref } from "vue";
//admin as default selector
const ACSelector = ref<string>("Admin");
const ActiveMailType = ref<string>("");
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
        
        label: "Booking Confirmation",
        identifier: "booking_confirmation",
    },
    {
       
        label: "Payment Pending",
        identifier: "payment_pending",
    },
    {
        
        label: "Payment Failed",
        identifier: "payment_failed",

    },
    {
    
        label: "Booking Canceled",
        identifier: "booking_canceled",
    },
    {
      
        label: "Trip Reschedule",
        identifier: "trip_reschedule",
    },
];
const emits = defineEmits(["mailType", 'mailOwner']);
const fetchMailTemplate = (mailType: string) => {
    ActiveMailType.value = mailType;
    return emits('mailType', mailType)
};

function emitOwner(mailOwner: string) {
   
    return emits('mailOwner', mailOwner);
}
</script>
<template>
    <div class="p-1 rounded-lg flex items-center space-x-[1px]">
        <span class="flex-1 group" v-for="element in ACNavigation">
            <input
                :id="`travel-${element.value}`"
                v-model="ACSelector"
                class="hidden peer"
                name="AcTab"
                type="radio"
                @click="emitOwner(element.value)"
                :value="element.value"
            />
            <label
                class="inline-block gap-2 py-2.5 group-first:rounded-l-lg group-last:rounded-r-lg cursor-pointer text-sm hover:text-primary-100 bg-white transition-all font-semibold duration-300 ease-in-out px-4 w-full text-center"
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
            <span>
                <AddSvg />
            </span>
            Create Notification
        </Button>
        <button
            v-for="(mailType, index) in mailTypes"
            :key="index"
            @click="fetchMailTemplate(mailType.identifier)"
            class="w-[calc(100%_+_16px)] rounded-l-md  text-sm hover:bg-primary-20 px-4 py-3"
            :class="ActiveMailType == mailType.identifier ? 'bg-primary-20' : 'bg-white'"
        >
            {{ mailType.label }}
        </button>
    </div>
</template>

<style scoped></style>
