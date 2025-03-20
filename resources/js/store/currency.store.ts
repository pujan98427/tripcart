import { defineStore } from "pinia";
import { getCurrency, updateAgencyCurrency, updateCurrencySwitcher, updateRates, toggleDisplayCurrencySwitcher, resetCurrency } from "@/services/currency";
import { AgencyCurrency } from "@/services/currency/type";
import { ref } from "vue";
export const useCurrencyStore = defineStore("useCurrencyStore", {
    state: () => ({
        currencies: [],
        agencyCurrency: {
            id: 0,
            agency_id: 0,
            currency_id: 0,
            exchange_provider_id: 0,
            currency_exchange_provider_api_key: '',
            exchange_rate: [
                {
                    currency_id: null,
                    flag: null,
                    exchange_rate: null,
                    position: null,
                    decimal_separator: null,
                    thousand_separator: null,
                },
            ],
            base_currency: '',
            display_format: '',
            decimal_separator: '',
            thousand_separator: '',
            display_currency_switcher: false,
            sticky_switcher: false,
            decimal: 0,
            decimal_round: false,
            geolocation: false,
            auto_update_rate: false,
            last_updated_at: '',
        } as AgencyCurrency,
        providers: [],
    }),
    getters: {

    },
    actions: {
        async dispatchGetCurrency() {
            const response = await getCurrency();
            this.currencies = response.data.currencies;
            this.agencyCurrency = { ...this.agencyCurrency, ...response.data.agency_currency };
            this.providers = [...response.data.providers];
            return response.data;
        },

        async dispatchUpdateAgencyCurrency(payload) {
            const response = await updateAgencyCurrency(payload);
            this.agencyCurrency = response.data.agency_currency;
            return true;
        },

        async dispatchUpdateCurrencySwitcher(payload) {
            const response = await updateCurrencySwitcher(payload);
            this.currencySwitcher = response.data.currency_switcher;
            return response.data;
        },

        async addExchangeRate() {
            this.agencyCurrency.exchange_rate.push({
                currency_id: null,
                exchange_rate: null,
            });
        },

        async removeExchangeRate(index: number) {
            this.agencyCurrency.exchange_rate.splice(index, 1);
        },

        async dispatchUpdateRates() {
            const response = await updateRates(this.agencyCurrency);
            this.agencyCurrency = response.data.agency_currency;
            return response.data;
        },

        async dispatchToggleDisplayCurrencySwitcher(payload) {
            const response = await toggleDisplayCurrencySwitcher(payload);
            this.agencyCurrency = response.data.agency_currency;
            return response.data;
        },

        async dispatchResetCurrency(payload) {
            const response = await resetCurrency(payload);
            this.agencyCurrency = response.data.agency_currency;
            return response.data;
        },
    },
});
