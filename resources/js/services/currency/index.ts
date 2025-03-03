import Api from "@/services/Api";

export async function getCurrency() {
    return await Api().get(`/get-currency`);
}

export async function updateAgencyCurrency(payload) {
    return await Api().post(`/update-agency-currency`, payload);
}
