import { computed, ref, watch } from "vue";
import { defineStore } from "pinia";
import { createToaster } from "@/toast";
import { useRoute, useRouter } from "vue-router";
import { fetchBasicTours } from "@/services/trip";
import { customBooking } from "@/services/custom-booking";
import { useAuthStore } from "@/store/useAuthStore";
export const customPayment = defineStore("customPayment", () => {
    const toast = createToaster();
    const route = useRoute();
    const router = useRouter();
    const authStore = useAuthStore();
    const trips = ref([]);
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
    const dateSlot = ref({
        start_at: '',
        end_at: '',
    });
    const loadingStatus = ref({
        tourFetching: false,
        timeWatcher: false,
        booking: false,
    });
    const formField = ref({
        title: '',
        description: '',
        trip: '',
        start_at: '',
        end_at: '',
        time: '',
        max_travelers: '',
        current_travelers: '',
        payment_type: 0,
        price: '',
        lead_traveler: {
            first_name: '',
            last_name: '',
            email: '',
            notes: '',
            is_lead_traveler: true
        }
    });
    const validationErrors = ref({});
    const saveDescription = (description) => {
        formField.value.description = description
    }
    const paymentLink = ref("");
    const currency = computed(() => {
        return authStore?.user?.currency ?? "";
    });

    watch(
        () => timeSlot.value,
        (time, oldValue) => {
            if (!loadingStatus.value.timeWatcher) {
                loadingStatus.value.timeWatcher = true;
                setTimeout(() => {
                    loadingStatus.value.timeWatcher = false;
                    if (time.hour && time.minute && time.presenter) {
                        formField.value.time = convertTo24HourFormat(`${time.hour}:${time.minute} ${time.presenter.toUpperCase()}`);
                    }
                }, 500);
            }
        },
        { deep: true }
    );
    watch(
        () => dateSlot.value,
        (dates, oldValue) => {
            formField.value.start_at = ''
            formField.value.end_at = ''
            if (dates.start_at) {
                formField.value.start_at = new Date(dates.start_at).toISOString().split('T')[0];
            }
            if (dates.end_at) {
                formField.value.end_at = new Date(dates.end_at).toISOString().split('T')[0];
            }
        },
        { deep: true }
    );

    function $reset() {
        timeSlot.value = {
            hour: '',
            minute: '',
            presenter: 'am'
        };
        dateSlot.value = {
            start_at: '',
            end_at: '',
        };
        formField.value = {
            title: '',
            description: '',
            trip: '',
            start_at: '',
            end_at: '',
            time: '',
            max_travelers: '',
            current_travelers: '',
            payment_type: '',
            price: '',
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
        // Split the input into time and period (AM/PM)
        let [time, period] = timeStr.split(" ");
        let [hours, minutes] = time.split(":").map(Number);

        // Convert to 24-hour format
        if (period === "PM" && hours !== 12) {
            hours += 12;
        } else if (period === "AM" && hours === 12) {
            hours = 0;
        }

        // Format hours and minutes as two digits
        hours = hours.toString().padStart(2, '0');
        minutes = minutes.toString().padStart(2, '0');

        // Handle specific case where 12:00AM (midnight) should return an empty string
        return `${hours}:${minutes}`;
    }


    const convertTo12HourFormat = (timeStr = '') => {
        if (timeStr) {
            let [hours, minutes] = timeStr.split(":").map(Number);
            let period = "am";

            // Convert to 12-hour format
            if (hours >= 12) {
                period = "pm";
                if (hours > 12) {
                    hours -= 12;
                }
            } else if (hours === 0) {
                hours = 12;
            }
            // Format hours and minutes as two digits
            return {
                hour: hours.toString().padStart(2, '0'),
                minute: minutes.toString().padStart(2, '0'),
                presenter: period
            }
        } else {
            return {
                hour: '',
                minute: '',
                presenter: 'am'
            }
        }
    };

    const fetchTours = async () => {
        loadingStatus.value.tourFetching = true;
        trips.value = [];
        try {
            const response = await fetchBasicTours();
            if (response.data.status == 'success') {
                trips.value = response.data.data;
            }
        } catch (error) {
            trips.value = [];
        } finally {
            loadingStatus.value.tourFetching = false;
        }
    }

    const createPaymentLink = async () => {
        validationErrors.value = {};
        loadingStatus.value.booking = true;
        try {
            const response = await customBooking(formField.value);
            toast.success(response?.data?.message);
            paymentLink.value = response.data.data.payment_link;
        } catch (error) {
            validationErrors.value = error.response.data.errors;
            toast.error("Kindly ensure all required fields are completed.");
        } finally {
            loadingStatus.value.booking = false;
        }
    }

    return {
        loadingStatus,
        currency,
        trips,
        currentTab,
        infoMessage,
        $reset,
        paymentTabs,
        paymentPreferences,
        timeSlots,
        timeSlot,
        dateSlot,
        formField,
        paymentLink,
        saveDescription,
        validateTime,
        convertTo24HourFormat,
        convertTo12HourFormat,
        fetchTours,
        createPaymentLink,
        validationErrors
    };
});
