import {ref} from "vue";
import {defineStore} from "pinia";

export const currencySwitcher = defineStore("currencySwitcher", () => {
    const tooltips = ref({
        displayCurrencySwitcher: "Display the currency switcher on the trip page.",
        stickySwitcher: "Make the currency switcher sticky on the trip page.",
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

    const currentTab = ref(tabs[0].current);
    const displayCurrencySwitcher = ref(false);

    function toggleHandler(index) {
        currentTab.value = index;
    }
    
    return {
        tooltips,
        tabs,
        currentTab,
        toggleHandler,
        displayCurrencySwitcher,
    };
});