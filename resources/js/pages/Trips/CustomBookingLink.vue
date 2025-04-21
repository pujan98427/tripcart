<script setup lang="ts">
import Input from "@/components/Input.vue";
import Subdued from "@/components/Subdued.vue";
import SwitchToggle from "@/components/SwitchToggle.vue";
import { ref, onMounted, onUnmounted } from 'vue';
import { getCustomBookingLink, updateCustomBookingLink } from '@/services/trip';
import { useRoute } from 'vue-router';
import { useEventBus } from '@/eventBus';
import { useTripStore } from "@/store/useTripStore";
import { storeToRefs } from "pinia";
import { createToaster } from "@/toast";
import TableLoader from "@/components/TableLoader.vue";
import PaymentUpgradeAlert from "@/components/PaymentUpgradeAlert.vue";
import { useAuthStore } from "@/store/useAuthStore";
const toast = createToaster();
const { emitEvent, onEvent, offEvent } = useEventBus();
const route = useRoute();
const tripStore = useTripStore();
const { tripCheckerStack } = storeToRefs(tripStore);

const bookingLinkType = ref<'external_link' | 'custom_html'>('external_link');
const tripCustomBookingLink = ref(false);
const bookingLink = ref('');
const openInNewTab = ref(true);
const htmlCode = ref('');
const loading = ref(true);
const authStore = useAuthStore();
// Fetch existing data
const fetchBookingLink = async () => {
    try {
        const response = await getCustomBookingLink(route.params.slug as string);
        const data = response.data.data;
        tripCustomBookingLink.value = data.enabled;
        bookingLinkType.value = data.type;
        bookingLink.value = data.link || '';
        openInNewTab.value = data.open_in_new_tab ?? true;
        htmlCode.value = data.html_code || '';
    } catch (error) {
        console.error('Error fetching booking link:', error);
        toast.error("Unable to load booking link settings");
    }
    finally {
        loading.value = false;
    }
};

// Save changes
const save = async (payload: any = {}): Promise<void> => {
    try {
        const data = {
            enabled: tripCustomBookingLink.value,
            type: bookingLinkType.value,
            ...(bookingLinkType.value === 'external_link' 
                ? { 
                    link: bookingLink.value,
                    open_in_new_tab: openInNewTab.value 
                  }
                : { 
                    html_code: htmlCode.value 
                  }
            )
        };

        await updateCustomBookingLink(route.params.slug as string, data);
        
        if (payload.is_toster) {
            toast.success("Booking link settings saved successfully");
        }
        
        if (payload.is_emitable) {
            emitEvent('tripSavedEventHandler');
        }
    } catch (error: any) {
        toast.error(error.response?.data?.message || "Unable to save booking link settings");
    } finally {
        tripStore.$resetLoading();
    }
};

onMounted(() => {
    fetchBookingLink();

onEvent('tripChangeEventHandler', (data) => {
        if (data.component === 'CustomBookingLink') {
            save({ ...data, is_toster: false, is_emitable: true });
        }
    });
});

onUnmounted(() => {
    offEvent('tripChangeEventHandler');
    if (!tripCheckerStack.value.is_back) {
        save({ is_toster: false, is_emitable: false });
    }
    tripStore.$resetLoading();
});

// Watch for changes and emit events
// const handleInputChange = () => {
//     emitEvent('tripChangeEventHandler', {
//         component: 'CustomBookingLink',
//         is_updated: true
//     });
// };
</script>
<template>
    <div class="relative">
        <h2 class="text-3xl text-base-90">Custom Booking Link</h2>
        <Subdued>
            If you want to use external link for your bookings, you can add the
            link here for this tour.
        </Subdued>
        <div class="border-t border-base-20 my-6"></div>
        <PaymentUpgradeAlert v-if="!authStore.user.plansAndUsages.booking_link"
                   :margin="'mt-40'"
                   :padding="true"
                   :buttonLabel="'Upgrade Now'"
               >
                   Custom booking link feature is not available in your current plan. Upgrade your plan to use this feature.
               </PaymentUpgradeAlert>
        <div class="" v-if="loading">
            <TableLoader />
        </div>
  
        <form v-else @change="handleInputChange" class="mt-6 space-y-6" >
            <div  class="flex flex-col tablet-md:flex-row gap-4 relative">
                <div class="basis-[248px] inline-flex items-center gap-1.5">
                    <label
                        for="booking_link_type"
                        class="text-sm font-semibold text-base-100"
                    >
                    Custom Booking </label
                    >
                </div>
                <div class="flex-1 ">
                    <SwitchToggle v-model="tripCustomBookingLink" />
                </div>
                
            </div>
            <div class="space-y-6 bg-base-10 p-6 mt-6 rounded-lg border border-base-20" v-if="tripCustomBookingLink">
                <div class="flex flex-col tablet-md:flex-row gap-4">
                <div class="basis-[248px] inline-flex items-center gap-1.5">
                    <label
                        for="booking_link_type"
                        class="text-sm font-semibold text-base-100"
                    >
                        Booking Link Type</label
                    >
                </div>
                <div class="flex-1 max-w-[500px]">
                    <fieldset
                        class="mt-4 p-1 rounded flex items-center bg-base-20 space-x-1"
                    >
                        <span class="block flex-1">
                            <input
                            id="external_link"
                            v-model="bookingLinkType"
                            class="hidden peer"
                                type="radio"
                                name="booking_link_type"
                                value="external_link"
                            />
                            <label
                            for="external_link"
                                class="gap-2 py-2 inline-block rounded cursor-pointer text-sm peer-checked:bg-white font-medium peer-checked:font-semibold peer-checked:text-primary-100 peer-checked:shadow-17 hover:shadow-17 hover:bg-white transition-all duration-300 w-full text-center ease-in-out px-4"
                            >
                                External Link
                            </label>
                        </span>
                        <span class="block flex-1">
                            <input
                            id="custom_html"
                            v-model="bookingLinkType"
                            class="hidden peer"
                                type="radio"
                                name="booking_link_type"
                                value="custom_html"
                            />
                            <label
                            for="custom_html"
                                class="gap-2 py-2 inline-block rounded cursor-pointer text-sm font-medium peer-checked:font-semibold peer-checked:text-primary-100 peer-checked:bg-white peer-checked:shadow-17 hover:shadow-17 hover:bg-white transition-all duration-300 w-full text-center ease-in-out px-4"
                            >
                                Custom HTML
                            </label>
                        </span>
                    </fieldset>
                </div>
                </div>
             
                <div v-if="bookingLinkType === 'external_link'" class="flex flex-col tablet-md:flex-row gap-4" >
                <div class="basis-[248px] inline-flex items-center gap-1.5">
                    <label
                        for="booking_link_type"
                        class="text-sm font-semibold text-base-100"
                    >
                    Booking Link</label
                    >
                </div>
                <div class="flex-1 ">
                    <Input type="text" class="w-full"  v-model="bookingLink" placeholder="Enter booking link" />
                </div>
                </div>
                <div v-if="bookingLinkType === 'external_link'" class="flex flex-col tablet-md:flex-row gap-4">
                <div class="basis-[248px] inline-flex items-center gap-1.5">
                    <label
                        for="booking_link_type"
                        class="text-sm font-semibold text-base-100"
                    >
                    Open in new tab</label
                    >
                </div>
                <div class="flex-1 ">
                    <SwitchToggle v-model="openInNewTab" />
                </div>
                </div>
                <div v-if="bookingLinkType === 'custom_html'" class="flex flex-col tablet-md:flex-row gap-4" >
                <div class="basis-[248px] inline-flex  gap-1.5">
                    <label
                        for="booking_link_type"
                        class="text-sm font-semibold text-base-100"
                    >
                    HTML Code</label
                    >
                </div>
                <div class="flex-1 ">
                    <textarea
                        v-model="htmlCode"
                        v-autoResize
                        rows="2"
                        class="mt-1.5 w-full border border-base-30 min-h-[180px] text-sm rounded shadow-1 py-2.5 px-4"
                        placeholder="Enter your bio here..."
                    ></textarea>
                </div>
                </div>
            </div>
        </form>
    </div>
</template>
