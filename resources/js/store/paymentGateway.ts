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

    return {
        gateway,
        gatewayModal,
        gatewayReset
    };
});
