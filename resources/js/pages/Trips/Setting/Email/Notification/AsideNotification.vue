<script setup lang="ts">
import Button from "@/components/Button.vue";
import AddSvg from "@/svgs/AddSvg.vue";
import { ref } from "vue";
//admin as default selector
const ACSelector = ref<string>("customer");
const ActiveMailType = ref<string>("");
interface PropsInterface {
    'id' :number,
    'type' :string,
    'name' :string,
    'subject' :string,
    'body' :string,
    'is_scheduled' :string,
    'trigger' :string,
    'trigger_timing' :string,
    'trigger_duration' :string,
    'trigger_unit' :string,
    'is_active' :string,
    'is_default':string,
    'created_at':string,
}

const props = defineProps({
    admin_notifications:Array<PropsInterface>(),
    customer_notifications:Array<PropsInterface>(),
    current_notification:<PropsInterface>{},
});
// Define the tab navigation options
const ACNavigation = [
    // {
    //     label: "Admin",
    //     value: "admin",
    //     // file: Notification,
    // },
    {
        label: "Customers",
        value: "customer",
        // file: Settings,
    },
];

const emits = defineEmits(["mailType", "mailOwner", "addNotification"]);
const fetchMailTemplate = (mailType: Object,index:number) => {
    ActiveMailType.value = mailType.id;
    return emits("mailType", mailType,index);
};
const addNotification = () => {
    return emits("addNotification");
};

function emitOwner(mailOwner: string) {
    ActiveMailType.value = "";
    return emits("mailOwner", mailOwner);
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
                class="inline-block gap-2 py-2.5 whitespace-nowrap group-first:rounded-l-lg group-last:rounded-r-lg cursor-pointer text-sm hover:text-primary-100 bg-white transition-all font-semibold duration-300 ease-in-out px-4 w-full text-center"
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
            @click="addNotification"
        >
            <span>
                <AddSvg />
            </span>
            Create Notification
        </Button>
        <template v-if="ACSelector=='admin'">
            <button
                v-for="(mailType, index) in props.admin_notifications"
                :key="index"
                @click="fetchMailTemplate(mailType,index)"
                class="w-[calc(100%_+_16px)] flex items-center justify-between rounded-l-md text-left relative text-sm hover:bg-primary-20 px-4 py-3"
                :class="
                    ActiveMailType == mailType.id || current_notification.id == mailType.id
                        ? 'bg-primary-20'
                        : 'bg-white'
                "
            >
                {{ mailType.name }}
                <span class="flex items-center gap-2">
                
                    <span
                    v-if="mailType.identifier == 'trip_reschedule'"
                        class=" inline-block "
                    >
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M9.99996 7.91667V11.25L12.0833 12.5M9.99996 4.16667C6.08794 4.16667 2.91663 7.33798 2.91663 11.25C2.91663 15.162 6.08794 18.3333 9.99996 18.3333C13.912 18.3333 17.0833 15.162 17.0833 11.25C17.0833 7.33798 13.912 4.16667 9.99996 4.16667ZM9.99996 4.16667V1.66667M8.33329 1.66667H11.6666M16.9408 4.66003L15.6908 3.41003L16.3158 4.03503M3.05914 4.66003L4.30914 3.41003L3.68414 4.03503" stroke="#7D89AF" stroke-width="1.67" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>

                    </span>
                    <span
                        class="  w-2 h-2 rounded-full inline-block "
                        :class="mailType.is_active ? 'bg-alert-green ' : 'bg-alert-red'"
                    ></span>

                </span>
            </button>
        </template>
        <template v-else>
            <button
                v-for="(mailType, index) in props.customer_notifications"
                :key="index"
                @click="fetchMailTemplate(mailType,index)"
                class="w-[calc(100%_+_16px)] flex items-center justify-between rounded-l-md text-left relative text-sm hover:bg-primary-20 px-4 py-3"
                :class="
                    ActiveMailType == mailType.id || current_notification.id == mailType.id
                        ? 'bg-primary-20'
                        : 'bg-white'
                "
            >
                {{ mailType.name }}
                <span class="flex items-center gap-2">
                
                    <span
                    v-if="mailType.identifier == 'trip_reschedule'"
                        class=" inline-block "
                    >
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M9.99996 7.91667V11.25L12.0833 12.5M9.99996 4.16667C6.08794 4.16667 2.91663 7.33798 2.91663 11.25C2.91663 15.162 6.08794 18.3333 9.99996 18.3333C13.912 18.3333 17.0833 15.162 17.0833 11.25C17.0833 7.33798 13.912 4.16667 9.99996 4.16667ZM9.99996 4.16667V1.66667M8.33329 1.66667H11.6666M16.9408 4.66003L15.6908 3.41003L16.3158 4.03503M3.05914 4.66003L4.30914 3.41003L3.68414 4.03503" stroke="#7D89AF" stroke-width="1.67" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>

                    </span>
                    <span
                        class="  w-2 h-2 rounded-full inline-block "
                        :class="mailType.is_active ? 'bg-alert-green ' : 'bg-alert-red'"
                    ></span>

                </span>
            </button>
        </template>
    </div>
</template>

<style scoped></style>
