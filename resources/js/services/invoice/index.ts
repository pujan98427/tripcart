import Api from "@/services/Api";

export async function fetchInvoices() {
    return await Api().get("/billing/invoices");
}

export async function fetchInvoice(invoiceId) {
    return await Api().get(`/billing/invoices/${invoiceId}`);
}

export async function downloadInvoiceData(id) {
    return await Api().get(`/billing/invoices/${id}/download`, {
        responseType: "blob"
    });
}

export async function getPlan() {
    return await Api().get("/billing");
}

export async function cancelSubscription(payload) {
    return await Api().post("/billing/cancel-subscription", payload);
}

export async function updateSubscriptionPlan(payload) {
    return await Api().post("/billing/update-subscription", payload);
}