import Api from "@/services/Api";

export async function getCurrency() {
    return await Api().get(`/get-currency`);
}

export async function updateAgencyCurrency(payload) {
    return await Api().post(`/update-agency-currency`, payload);
}

export async function updateCurrencySwitcher(payload) {
    return await Api().post(`/update-currency-switcher`, payload);
}

export async function updateRates(payload) {
    return await Api().post(`/update-rates`, payload);
}

export async function toggleDisplayCurrencySwitcher(payload) {
    return await Api().post(`/toggle-display-currency-switcher`, payload);
}

export async function resetCurrency(payload) {
    return await Api().post(`/reset-currency`, payload);
}
