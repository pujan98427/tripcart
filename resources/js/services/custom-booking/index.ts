import Api from "../Api";

export async function customPaymentLists(payload = {}) {
    return await Api().post(`/custom-payments`, { ...payload });
}
export async function deleteCustomPayment(bookingCode) {
    return await Api().delete(`/custom-payments/${bookingCode}`);
}
export async function deleteCustomBulkPayment(bookingCodes = []) {
    return await Api().post(`/custom-payments/bulk-delete`, {
        bookingCodes: bookingCodes,
    });
}
export async function customBooking(payload) {
    return await Api().post(`/custom-bookings`, { ...payload });
}
