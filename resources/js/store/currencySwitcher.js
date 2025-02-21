import {ref} from "vue";
import {defineStore} from "pinia";

export const currencySwitcher = defineStore("currencySwitcher", () => {
    const tooltips = ref({
        displayCurrencySwitcher: "Display the currency switcher on the trip page.",
        stickySwitcher: "Make the currency switcher sticky on the trip page.",
        decimalPlaces: "Set the number of decimal places for the currency switcher.",
        decimalRound: "Round the currency switcher to the nearest whole number.",
        geolocate: "Geolocate the user's location to get the currency of the user's location.",
        autoUpdateRates: "Automatically update the rates for the currency switcher.",
    });

    const tabs = [
        {
            label: "General",
            current: "general",
        },
        {
            label: "Currency Switcher",
            current: "switcher",
        },
    ];

    const providers = ref([
        {
            name: "ExchangeRate-API",
            value: "exchangerate-api",
        },
        {
            name: "CurrencyFreaks",
            value: "currency-freaks",
        },
        {
            name: "Exchangerates",
            value: "exchangerates",
        },
        {
            name: "Currency Converter",
            value: "currency-converter",
        },        
        {
            name: "Currency Converter Pro",
            value: "currency-converter-pro",
        },        
    ]);

    const currentTab = ref(tabs[0].current);
    const displayCurrencySwitcher = ref(false);

    function toggleHandler(index) {
        currentTab.value = index;
    }

    const currencySwitcherField = ref({
        stickySwitcher: true,
        provider: "",
        apiKey: "",
        decimalPlaces: 2,
        decimalRound: true,
        geolocate: true,
        autoUpdateRates: true,
    });
    
    return {
        tooltips,
        tabs,
        currentTab,
        toggleHandler,
        displayCurrencySwitcher,
        providers,
        currencySwitcherField,
    };
});