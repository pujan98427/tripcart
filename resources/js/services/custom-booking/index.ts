import Api from "../Api";

export async function customPaymentLists(payload = {}) {
    return await Api().post(`/custom-payments`, { ...payload });
}
export async function fetchPaymentList(paymentFlag) {
    return await Api().get(`/custom-payments/${paymentFlag}/lists`);
}
export async function deleteCustomPayment(bookingCode) {
    return await Api().delete(`/custom-payments/${bookingCode}`);
}
export async function showCustomPayment(bookingCode) {
    return await Api().get(`/custom-payments/${bookingCode}`);
}
export async function deleteCustomBulkPayment(bookingCodes = []) {
    return await Api().post(`/custom-payments/bulk-delete`, {
        bookingCodes: bookingCodes,
    });
}
export async function customBooking(paymentType, payload) {
    return await Api().post(`/custom-bookings/${paymentType}`, { ...payload });
}
export async function updateCustomBooking(bookingCode, payload) {
    return await Api().post(`/custom-bookings/${bookingCode}`, { ...payload });
}
export async function customBookingLists(filter) {
    return await Api().post("/custom-payments/filters", filter);
}
export async function getBookingBySlug(payment_code) {
    return await Api().get(`/custom-payments/${payment_code}/details`);
}
export async function updateCustomBookingDetails(bookingCode, payload) {
    return await Api().post(`/custom-bookings/update-traveller/${bookingCode}`, payload);
}
export async function deleteCustomBookingBySlug(bookingCode) {
    return await Api().delete(`/custom-bookings/${bookingCode}`);
}
export async function multiDeleteCustomBooking(payload) {
    return await Api().post("/custom-bookings/multi-delete", payload);
}