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
        hour: '',
        minute: '',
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
            hour: '',
            minute: '',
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

    const validateTime = (flag = '') => {
        const counter = timeSlot.value[flag];
        const normalizedFlag = flag.toLowerCase().trim();

        switch (normalizedFlag) {
            case 'hour': {
                let hour, presenter;
                if (counter < 1) {
                    hour = "01";
                    presenter = 'am';
                } else if (counter > 12 && counter <= 24) {
                    hour = (counter - 12).toString().padStart(2, '0');
                    presenter = 'pm';
                } else {
                    hour = (Math.min(counter, 12)).toString().padStart(2, '0');
                    presenter = counter > 12 ? 'pm' : 'am';
                }
                timeSlot.value.hour = hour;
                timeSlot.value.presenter = presenter;
                break;
            }
            case 'minute': {
                let minute;
                if (counter < 0) {
                    minute = "00";
                } else if (counter > 59) {
                    minute = "59";
                } else {
                    minute = counter.toString().padStart(2, '0');
                }
                timeSlot.value.minute = minute;
                break;
            }
            default:
                // No action for unsupported flags
                break;
        }
    };


    const convertTo24HourFormat = (timeStr) => {

    }


    const convertTo12HourFormat = (timeStr = '') => {

    };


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
        saveDescription,
        validateTime,
        convertTo24HourFormat,
        convertTo12HourFormat
    };
});
