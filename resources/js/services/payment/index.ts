import Api from "../Api";

export async function getPaymentGateways() {
    return await Api().get("/payment-gateways");
}
export async function paymentGatewayMethods() {
    return await Api().get("/payment-gateways/methods");
}
export async function arrangePaymentGatewayMethods(payload = {}) {
    return await Api().post("/payment-gateways/methods/arrangement", { ...payload });
}
export async function gatewayMethodConsentSave(payload = {}) {
    return await Api().post("/payment-gateways/methods/consent", { ...payload });
}

export async function getUserPaymentGateways() {
    return await Api().get("/user-payment-gateways");
}

export async function isGatewayConfigured() {
    return await Api().get("/user-payment-gateway-credentials/is-configured");
}

export async function savePaymentRequest(formData) {
    return await Api().post("/payment-gateways/send-request", formData);
}
export async function updatePaymentGatewayStatus(type, payload) {
    return await Api().post(`/payment-gateways/${type}/update-status`, payload);
}
export async function getPaymentConfiguration(paymentGatewayType) {
    return await Api().get(
        `/user-payment-gateway-credentials/${paymentGatewayType}`,
    );
}

export async function savePaymentConfiguration(paymentGatewayType, formData) {
    return await Api().post(
        `/user-payment-gateway-credentials/${paymentGatewayType}`,
        formData,
    );
}

export async function deletePaymentConfiguration(paymentGatewayType) {
    return await Api().delete(
        `/user-payment-gateway-credentials/${paymentGatewayType.value}`,
    );
}

export async function saveConfirmBooking(formData) {
    return await Api().post("/payments/book", formData);
}

export async function bookingFeeData() {
    return await Api().get("/payment-gateways/booking-fee");
}
export async function saveBookingFee(payload = {}) {
    return await Api().post("/payment-gateways/booking-fee", { ...payload });
}
