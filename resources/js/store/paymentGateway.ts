import { ref } from "vue";
import { defineStore } from "pinia";
export const useGatewayStore = defineStore("useGatewayStore", () => {
    const gateway = ref({
        name: "",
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

    const gatewayModal = ref({
        isOpen: false,
    });

    function gatewayReset() {
        gateway.value = {
            name: "",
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
        gatewayModal,
        gatewayReset,
        gatewayMethodConsent,
        paymentConsentMethods,
        $resetGatewayMethodConsent
    };
});
