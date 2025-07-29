import { computed, ref, watch } from "vue";
import { defineStore } from "pinia";
import { createToaster } from "@/toast";
import { useRoute, useRouter } from "vue-router";
import { fetchBasicTours } from "@/services/trip";
import { customBooking, updateCustomBooking, showCustomPayment, fetchPaymentList } from "@/services/custom-booking";
import { useAuthStore } from "@/store/useAuthStore";
export const customPayment = defineStore("customPayment", () => {
    const toast = createToaster();
    const route = useRoute();
    const router = useRouter();
    const authStore = useAuthStore();
    const trips = ref([]);
    const emptyMessage = ref({
        title: "No Custom payment data available",
    });
    const infoMessage = ref("Create custom payment links for bookings by selecting tours, dates, and pricing for individuals or groups. Copy the link and share it with customers to receive payments.");
    const toolTips = ref({
        GroupPayment: "Set the total price for the entire group, paid in full by a single traveler. For e.g.: if the total price is $900 for 3 travelers, a single traveler will pay $900.",
        IndividualPayment: "Set the total price for a single person, paid individually by each traveler. For e.g.: if the number of travelers is 3 and you set the price to $300, each traveler will pay $300."
    });
    const paymentTabs = ref([
        { title: "Custom Booking", slug: "custom-booking", is_default: true },
        { title: "Invoice", slug: "invoice", is_default: false },
    ]);
    const currentTab = ref("custom-booking");
    const paymentPreferences = ref([
        { title: "Group Payment", slug: "group-payment", value: 0, is_default: true },
        { title: "Individual Payment", slug: "individual-payment", value: 1, is_default: false },
    ]);
    const timeSlots = ref([
        { title: "AM", value: "am", is_default: true },
        { title: "PM", value: "pm", is_default: false }
    ]);
    const timeSlot = ref({
        hour: "",
        minute: "",
        presenter: "am"
    });
    const dateSlot = ref({
        start_at: "",
        end_at: "",
    });

    const updateMode = ref({
        booking: false,
        invoice: false
    });
    const loadingStatus = ref({
        mapping: false,
        tourFetching: false,
        timeWatcher: false,
        booking: false,
        paymentFetching: false,
    });
    const customBookingData = ref({});
    const invoiceData = ref({});
    const formField = ref({
        booking_code: "",
        title: "",
        description: "",
        trip: "",
        start_at: "",
        end_at: "",
        time: "",
        max_travelers: "",
        payment_type: 0,
        price: "",
        lead_traveler: {
            first_name: "",
            last_name: "",
            email: "",
            notes: "",
            is_lead_traveler: true
        }
    });
    const validationErrors = ref({});
    const saveDescription = (description) => {
        formField.value.description = description;
    };
    const paymentLink = ref("");
    const bookingCode = ref("");
    const currency = computed(() => {
        return authStore?.user?.currency ?? '';
    });
    const isUpdate = computed(() => {
        return route.name === "custom-payment-update";
    });
    const paymentList = ref([]);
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
        () => currentTab.value,
        (tab, oldValue) => {
            switch (oldValue) {
                case "custom-booking":
                    customBookingData.value = formField.value;
                    break;
                case "invoice":
                    invoiceData.value = formField.value;
                    break;
            }
            setTimeout(() => {
                mapFields();
            }, 100);
        },
        { deep: true }
    );
    watch(
        () => dateSlot.value,
        (dates, oldValue) => {
            formField.value.start_at = "";
            formField.value.end_at = "";
            if (dates.start_at) {
                formField.value.start_at = new Date(dates.start_at).toISOString().split("T")[0];
            }
            if (dates.end_at) {
                formField.value.end_at = new Date(dates.end_at).toISOString().split("T")[0];
            }
        },
        { deep: true }
    );

    const $reset = async () => {
        paymentList.value = [];
        updateMode.value = {
            booking: false,
            invoice: false
        };
        timeSlot.value = {
            hour: "",
            minute: "",
            presenter: "am"
        };
        dateSlot.value = {
            start_at: "",
            end_at: "",
        };
        formField.value = {
            booking_code: "",
            title: "",
            description: "",
            trip: "",
            start_at: "",
            end_at: "",
            time: "",
            max_travelers: "",
            payment_type: 0,
            price: "",
            lead_traveler: {
                first_name: "",
                last_name: "",
                email: "",
                notes: "",
                is_lead_traveler: true
            }
        };
        paymentLink.value = "";
        bookingCode.value = "";
    };

    const validateTime = (flag = "") => {
        const counter = timeSlot.value[flag];
        const normalizedFlag = flag.toLowerCase().trim();

        switch (normalizedFlag) {
            case "hour": {
                let hour, presenter;
                if (counter < 1) {
                    hour = "01";
                    presenter = "am";
                } else if (counter > 12 && counter <= 24) {
                    hour = (counter - 12).toString().padStart(2, "0");
                    presenter = "pm";
                } else {
                    hour = (Math.min(counter, 12)).toString().padStart(2, "0");
                    presenter = counter > 12 ? "pm" : "am";
                }
                timeSlot.value.hour = hour;
                timeSlot.value.presenter = presenter;
                break;
            }
            case "minute": {
                let minute;
                if (counter < 0) {
                    minute = "00";
                } else if (counter > 59) {
                    minute = "59";
                } else {
                    minute = counter.toString().padStart(2, "0");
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
        hours = hours.toString().padStart(2, "0");
        minutes = minutes.toString().padStart(2, "0");

        // Handle specific case where 12:00AM (midnight) should return an empty string
        return `${hours}:${minutes}`;
    };

    const convertTo12HourFormat = (timeStr = "") => {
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
                hour: hours.toString().padStart(2, "0"),
                minute: minutes.toString().padStart(2, "0"),
                presenter: period
            };
        } else {
            return {
                hour: "",
                minute: "",
                presenter: "am"
            };
        }
    };

    const mapFields = async () => {
        await defineFields();
        if (currentTab.value == "custom-booking" && !trips?.value?.length) {
            await fetchTours();
        }
        if (route?.params?.code && isUpdate.value) {
            loadingStatus.value.mapping = true;
            try {
                const response = await showCustomPayment(`${currentTab.value}/${route.params.code}`);
                if (response.data.status == "success" && response?.data?.data?.booking) {
                    formField.value = { ...response.data.data.booking };
                    paymentLink.value = response.data.data.booking.payment_link;
                    if (currentTab.value == "custom-booking") {
                        updateMode.value.booking = true;
                        bookingCode.value = response.data.data.booking.booking_code;
                        dateSlot.value.start_at = response.data.data.booking.start_at ? new Date(response.data.data.booking.start_at) : "";
                        dateSlot.value.end_at = response.data.data.booking.end_at ? new Date(response.data.data.booking.end_at) : "";
                        timeSlot.value = convertTo12HourFormat(response.data.data.booking.time);
                    } else if (currentTab.value == "invoice") {
                        updateMode.value.invoice = true;
                        bookingCode.value = response.data.data.booking.invoice_code;
                    }
                }
            } catch (error) {
                if (currentTab.value == "custom-booking") {
                    updateMode.value.booking = false;
                } else if (currentTab.value == "invoice") {
                    updateMode.value.invoice = false;
                }
            } finally {
                loadingStatus.value.mapping = false;
                await fetchPayments();
            }
        }
    };

    const defineFields = async () => {
        await $reset();
        bookingCode.value = isUpdate.value ? route.params.code : "";
        if (currentTab.value == "custom-booking") {
            formField.value =  {
                booking_code: customBookingData.value?.booking_code || "",
                title: customBookingData.value?.title || "",
                description: customBookingData.value?.description || "",
                trip: customBookingData.value?.trip || "",
                start_at: customBookingData.value?.start_at || "",
                end_at: customBookingData.value?.end_at || "",
                time: customBookingData.value?.time || "",
                max_travelers: customBookingData.value?.max_travelers || "",
                payment_type: customBookingData.value?.payment_type || 0,
                price: customBookingData.value?.price || "",
                lead_traveler: {
                    first_name: customBookingData.value?.lead_traveler?.first_name || "",
                    last_name: customBookingData.value?.lead_traveler?.last_name || "",
                    email: customBookingData.value?.lead_traveler?.email || "",
                    notes: customBookingData.value?.lead_traveler?.notes || "",
                    is_lead_traveler: customBookingData.value?.lead_traveler?.is_lead_traveler || true
                }
            };
            dateSlot.value.start_at = customBookingData.value?.start_at ? new Date(customBookingData.value?.start_at).toISOString().split("T")[0] : "";
            dateSlot.value.end_at = customBookingData.value?.end_at ? new Date(customBookingData.value?.end_at).toISOString().split("T")[0] : "";
            timeSlot.value = convertTo12HourFormat(customBookingData.value?.time);
        } else if (currentTab.value == "invoice") {
            formField.value = {
                booking_code: invoiceData.value?.booking_code || "",
                title: invoiceData.value?.title || "",
                description: invoiceData.value?.description || "",
                price: invoiceData.value?.price || "",
                lead_traveler: {
                    first_name: invoiceData.value?.lead_traveler?.first_name || "",
                    last_name: invoiceData.value?.lead_traveler?.last_name || "",
                    email: invoiceData.value?.lead_traveler?.email || "",
                    notes: invoiceData.value?.lead_traveler?.notes || "",
                    is_lead_traveler: invoiceData.value?.lead_traveler?.is_lead_traveler || true
                }
            };
        }
    };
    const fetchPayments = async () => {
        loadingStatus.value.paymentFetching = true;
        paymentList.value = [];
        try {
            const response = await fetchPaymentList(formField.value.payment_flag);
            paymentList.value = response.data;
        } catch (error) {
            paymentList.value = [];
        } finally {
            loadingStatus.value.paymentFetching = false;
        }
    };

    const fetchTours = async () => {
        loadingStatus.value.tourFetching = true;
        trips.value = [];
        try {
            const response = await fetchBasicTours();
            if (response.data.status == "success") {
                trips.value = response.data.data;
            }
        } catch (error) {
            trips.value = [];
        } finally {
            loadingStatus.value.tourFetching = false;
        }
    };

    const createPaymentLink = async () => {
        if (bookingCode.value) {
            return updatePayment();
        }
        validationErrors.value = {};
        loadingStatus.value.booking = true;
        try {
            const response = await customBooking(currentTab.value, formField.value);
            toast.success(response?.data?.message);
            paymentLink.value = response.data?.data?.payment_link;
            bookingCode.value = response.data?.data?.booking_code;
            router.push({
                name: "custom-payment-update",
                params: {
                    code: bookingCode.value,
                },
            });
            setTimeout(() => {
                window.scrollTo({
                    top: document.body.scrollHeight,
                    behavior: 'smooth'
                });
            }, 10);
        } catch (error) {
            validationErrors.value = error.response.data.errors;
            toast.error("Kindly ensure all required fields are completed.");
        } finally {
            loadingStatus.value.booking = false;
        }
    };

    const updatePayment = async () => {
        validationErrors.value = {};
        loadingStatus.value.booking = true;
        try {
            console.log(formField.value);
            const response = await updateCustomBooking(`${currentTab.value}/${bookingCode.value}`, formField.value);
            toast.success(response?.data?.message);
            paymentLink.value = response.data?.data?.payment_link;
            bookingCode.value = response.data?.data?.booking_code;
        } catch (error) {
            validationErrors.value = error.response.data.errors;
            toast.error("Kindly ensure all required fields are completed.");
        } finally {
            loadingStatus.value.booking = false;
        }
    };

    return {
        paymentList,
        updateMode,
        isUpdate,
        mapFields,
        loadingStatus,
        currency,
        trips,
        currentTab,
        emptyMessage,
        infoMessage,
        toolTips,
        $reset,
        paymentTabs,
        paymentPreferences,
        timeSlots,
        timeSlot,
        dateSlot,
        formField,
        paymentLink,
        bookingCode,
        saveDescription,
        validateTime,
        convertTo24HourFormat,
        convertTo12HourFormat,
        fetchTours,
        createPaymentLink,
        validationErrors
    };
});
