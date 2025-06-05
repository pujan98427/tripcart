import { ref } from "vue";
import { defineStore } from "pinia";
export const useGatewayStore = defineStore("useGatewayStore", () => {
    const gateway = ref({
        name: "",
        payment_label: "",
        type: "",
        input_type: "password",
        description: "",
        is_active: "",
        credential_fields: [],
    });
    const gatewayMethodConsent = ref({
        default_gateway: {},
        gateway_methods: [],
        privacy_consent: "I agree to ",
        terms_condition_page: {},
        privacy_policy_page: {},
    });
    const bookingFee = ref({
        show_booking_fee: false,
        booking_fee_label: "Traveler Fee",
        booking_fee_percentage: 3,
        booking_fee_tooltip: "Card Processing Fee : 3%",
    });

    const gatewayModal = ref({
        isOpen: false,
    });

    function gatewayReset() {
        gateway.value = {
            name: "",
            payment_label: "",
            type: "",
            input_type: "password",
            description: "",
            is_active: "",
            credential_fields: [],
        };
        gatewayModal.value = {
            isOpen: false,
        };
    }

    function paymentConsentMethods(method) {
        const index =
            gatewayMethodConsent.value.gateway_methods.indexOf(method);
        if (index === -1) {
            gatewayMethodConsent.value.gateway_methods.push(method);
        } else {
            gatewayMethodConsent.value.gateway_methods.splice(index, 1);
        }
    }


    function $resetGatewayMethodConsent() {
        gatewayMethodConsent.value = {
            default_gateway: {},
            gateway_methods: [],
            privacy_consent: "I agree to ",
            terms_condition_page: {},
            privacy_policy_page: {},
        };
    }

    return {
        gateway,
        bookingFee,
        gatewayModal,
        gatewayReset,
        gatewayMethodConsent,
        paymentConsentMethods,
        $resetGatewayMethodConsent
    };
});
