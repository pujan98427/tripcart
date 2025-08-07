<script setup lang="ts">
import Input from "@/components/Input.vue";
import Subdued from "@/components/Subdued.vue";
import SwitchToggle from "@/components/SwitchToggle.vue";
import RadioButtonGroup from "@/components/RadioButtonGroup.vue";
import { ref, onMounted, onUnmounted, watch } from 'vue';
import { getCustomBookingLink, updateCustomBookingLink } from '@/services/trip';
import { useRoute } from 'vue-router';
import { useEventBus } from '@/eventBus';
import { withDataLoading, safeTripSave } from "@/utils/tripDataLoader";
import TripLoader from "@/components/TripLoader.vue";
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

// Define options for radio button group
const bookingLinkTypeOptions = [
    { id: 'external_link', value: 'external_link', label: 'External Link' },
    { id: 'custom_html', value: 'custom_html', label: 'Custom HTML' }
];

// Fetch existing data
const fetchBookingLink = async () => {
    try {
        await withDataLoading(async () => {
            const response = await getCustomBookingLink(route.params.slug as string);
            if (response.data?.data) {
                console.log('main response.data?.data', response.data?.data);
                tripCustomBookingLink.value = response.data?.data?.enabled ?? false;
                console.log('main tripCustomBookingLink.value', tripCustomBookingLink.value);
                // if(tripCustomBookingLink.value){
                    bookingLinkType.value = response.data?.data?.type ?? 'external_link';
                    bookingLink.value = response.data?.data?.link || '';
                    openInNewTab.value = response.data?.data?.open_in_new_tab ?? true;
                    htmlCode.value = response.data?.data?.html_code || '';
                // }
            }
        }, tripStore);
    } catch (error) {
            console.error("Error fetching booking link:", error);
    } finally {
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
        if(tripCustomBookingLink.value){
            toast.error(error.response?.data?.message || "Unable to save booking link settings");
        }
    }
};

onMounted(() => {
    fetchBookingLink();
    onEvent('tripChangeEventHandler', async (data) => {
        if (data.component === 'CustomBookingLink') {
            await safeTripSave(save, tripStore, "CustomBookingLink", { ...data, is_emitable: true });
        }
    });
});

onUnmounted(async () => {
    offEvent('tripChangeEventHandler');
    if (!tripCheckerStack.value.is_back) {
        await safeTripSave(save, tripStore, "CustomBookingLink", { is_toster: false, is_emitable: false });
    }
});

// Watch for changes and emit events
// const handleInputChange = () => {
//     emitEvent('tripChangeEventHandler', {
//         component: 'CustomBookingLink',
//         is_updated: true
//     });
// };

watch(
    tripCustomBookingLink,
    () => {
        emitEvent("trip-detail-event-handler",{type:"custom-booking-link", tripCustomBookingLink: tripCustomBookingLink.value});
    },
    { deep: true },
);
</script>
<template>
    <!-- Trip Loader Component -->
    <TripLoader
        :data-loading="tripCheckerStack.data_loading"
        :draft-loading="tripCheckerStack.draft_loading"
        :save-loading="tripCheckerStack.save_loading"
        :show-overlay="true"
        :show-inline="true"
    />
    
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
  
        <form v-else  class="mt-6 space-y-6" >
            <div  class="flex flex-col sm:flex-row gap-4 relative">
                <div class="sm:basis-[248px] inline-flex items-center gap-1.5">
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
                <div class="tablet-md:basis-[248px] inline-flex items-center gap-1.5">
                    <label
                        for="booking_link_type"
                        class="text-sm font-semibold text-base-100"
                    >
                        Booking Link Type</label
                    >
                </div>
                <div class="flex-1 max-w-[500px]">
                    <RadioButtonGroup 
                        v-model="bookingLinkType" 
                        :options="bookingLinkTypeOptions" 
                        name="booking_link_type"
                    />
                </div>
                </div>
             
                <div v-if="bookingLinkType === 'external_link'" class="flex flex-col tablet-md:flex-row gap-4" >
                <div class="tablet-md:basis-[248px] inline-flex items-center gap-1.5">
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
