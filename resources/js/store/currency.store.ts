import { defineStore } from "pinia";
import { getCurrency, updateAgencyCurrency } from "@/services/currency";

export const useCurrencyStore = defineStore("useCurrencyStore", {
    state: () => ({
        apple: 'apple',
        currencies: [],
        agencyCurrency: {},
        providers: [],
    }),
    getters: {

    },
    actions: {
        async dispatchGetCurrency() {
            const response = await getCurrency();
            this.currencies = response.data.currencies;
            this.agencyCurrency = response.data.agency_currency;
            this.providers = response.data.providers;
        },

        async dispatchUpdateAgencyCurrency(payload) {
            const response = await updateAgencyCurrency(payload);
            this.agencyCurrency = response.data.agency_currency;
        }
    },
});
