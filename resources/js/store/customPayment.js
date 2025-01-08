import { computed, ref, watch } from "vue";
import { defineStore } from "pinia";
import { createToaster } from "@/toast";
import { useRoute, useRouter } from "vue-router";
export const customPayment = defineStore("customPayment", () => {
    const toast = createToaster();
    const route = useRoute();
    const router = useRouter();
    const infoMessage = ref("With Custom Tours, tailor your trip by adjusting dates, activities, or accommodations. Choose between Custom Booking Payment or Invoice Payment for added convenience.");
    const paymentTabs = ref([
        { title: 'Custom Booking', slug: 'custom-booking', is_default: true },
        { title: 'Invoice', slug: 'invoice', is_default: false },
    ]);
    const currentTab = ref('custom-booking');
    const paymentPreferences = ref([
        { title: 'Group Payment', slug: 'group-payment', value: 0, is_default: true },
        { title: 'Individual Payment', slug: 'individual-payment', value: 1, is_default: false },
    ]);
    const timeSlots = ref([
        { title: 'AM', value: 'am', is_default: true },
        { title: 'PM', value: 'pm', is_default: false }
    ]);
    const timeSlot = ref({
        time: '',
        presenter: 'am'
    });
    const formField = ref({
        title: '',
        description: '',
        trip_id: '',
        start_at: '',
        end_at: '',
        time: '',
        max_travelers: '',
        current_travelers: '',
        payment_type: 0,
        price: '',
        payment_flag: null,
        lead_traveler: {
            first_name: '',
            last_name: '',
            email: '',
            notes: '',
            is_lead_traveler: true
        }
    });
    const saveDescription = (description) => {
        formField.value.description = description
    }
    const paymentLink = computed(() => {
        return 'https://example.com';
        // return formField.value.payment_flag;
    });

    watch(() => timeSlot.value, (newValue) => {
        console.log('timeSlot : ', newValue);
    });

    function $reset() {
        timeSlot.value = {
            time: '',
            presenter: 'am'
        };
        formField.value = {
            title: '',
            description: '',
            trip_id: '',
            start_at: '',
            end_at: '',
            time: '',
            max_travelers: '',
            current_travelers: '',
            payment_type: '',
            price: '',
            payment_flag: null,
            lead_traveler: {
                first_name: '',
                last_name: '',
                email: '',
                notes: '',
                is_lead_traveler: true
            }
        };
    }
    return {
        currentTab,
        infoMessage,
        $reset,
        paymentTabs,
        paymentPreferences,
        timeSlots,
        timeSlot,
        formField,
        paymentLink,
        saveDescription
    };
});
