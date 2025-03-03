<script setup lang="ts">
import AlertBox from "@/components/AlertBox.vue";
import SwitchToggle from "@/components/SwitchToggle.vue";
import ToolTip from "@/components/ToolTip.vue";
import HelpToolSvg from "@/svgs/HelpToolSvg.vue";
import VSelect from "vue-select";
import Input from "@/components/Input.vue";
import { ref } from "vue";

const tooltips = ref({
    displayCurrencySwitcher: "Display the currency switcher on the trip page.",
    stickySwitcher: "Make the currency switcher sticky on the trip page.",
    decimalPlaces:
        "Set the number of decimal places for the currency switcher.",
    decimalRound: "Round the currency switcher to the nearest whole number.",
    geolocate:
        "Geolocate the user's location to get the currency of the user's location.",
    autoUpdateRates:
        "Automatically update the rates for the currency switcher.",
});
const displayCurrencySwitcher = ref(false);
const currencySwitcherField = ref({
    stickySwitcher: true,
    provider: "",
    apiKey: "",
    decimalPlaces: 2,
    decimalRound: true,
    geolocate: true,
    autoUpdateRates: true,
});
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
</script>

<template>
    <div class="space-y-5">
        <AlertBox class="mb-5">
            Set up multiple currency options so customers can view prices in
            their local currency.
        </AlertBox>
        <div class="flex flex-col tablet-md:flex-row gap-8">
            <div class="basis-[280px] inline-flex items-center gap-1.5">
                <label
                    class="flex items-center gap-1 text-sm font-semibold text-base-100"
                >
                    Display Currency Switcher
                    <span
                        class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                    >
                        <HelpToolSvg />
                        <ToolTip
                            class="!z-[99999]"
                            :centerMode="true"
                            :bottomMode="true"
                        >
                            {{ tooltips.displayCurrencySwitcher }}
                        </ToolTip>
                    </span>
                </label>
            </div>
            <div class="flex-1">
                <switch-toggle v-model="displayCurrencySwitcher" />
            </div>
        </div>
        <div v-if="displayCurrencySwitcher">
            <div
                class="space-y-5 p-6 bg-base-10 border border-base-20 rounded-lg"
            >
                <div class="flex flex-col tablet-md:flex-row gap-8">
                    <div class="basis-[280px] inline-flex items-center gap-1.5">
                        <label
                            class="flex items-center gap-1 text-sm font-semibold text-base-100"
                        >
                            Sticky Switcher
                            <span
                                class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                            >
                                <HelpToolSvg />
                                <ToolTip
                                    class="!z-[99999]"
                                    :centerMode="true"
                                    :bottomMode="true"
                                >
                                    {{ tooltips.stickySwitcher }}
                                </ToolTip>
                            </span>
                        </label>
                    </div>
                    <div class="flex-1">
                        <switch-toggle
                            v-model="currencySwitcherField.stickySwitcher"
                        />
                    </div>
                </div>
                <div class="flex flex-col tablet-md:flex-row gap-8">
                    <div class="basis-[280px] inline-flex items-center gap-1.5">
                        <label
                            class="flex items-center gap-1 text-sm font-semibold text-base-100"
                        >
                            Choose Provider
                        </label>
                    </div>
                    <div class="flex-1">
                        <v-select
                            v-model="currencySwitcherField.provider"
                            :options="providers"
                            label="name"
                            :clearable="false"
                            class="max-w-[320px] text-sm bg-white"
                            placeholder="Select"
                            required
                        >
                            <template #no-options>
                                <span></span>
                            </template>
                        </v-select>
                    </div>
                </div>
                <div class="flex flex-col tablet-md:flex-row gap-8">
                    <div class="basis-[280px] inline-flex items-center gap-1.5">
                        <label
                            class="flex items-center gap-1 text-sm font-semibold text-base-100"
                        >
                            API Key
                        </label>
                    </div>
                    <div class="flex-1">
                        <Input
                            v-model="currencySwitcherField.apiKey"
                            placeholder="Enter API Key"
                        />
                        <span class="mt-1 text-sm text-base-70 leading-7"
                            >Get an API key
                            <a
                                href="#"
                                target="_blank"
                                class="text-primary-100 underline-offset-4 mt-1 underline hover:underline-offset-[6px]"
                            >
                                from here
                            </a>
                        </span>
                    </div>
                </div>
                <div class="flex flex-col tablet-md:flex-row gap-8">
                    <div class="basis-[280px] inline-flex items-center gap-1.5">
                        <label
                            class="flex items-center gap-1 text-sm font-semibold text-base-100"
                        >
                            Decimals
                            <span
                                class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                            >
                                <HelpToolSvg />
                                <ToolTip
                                    class="!z-[99999]"
                                    :centerMode="true"
                                    :bottomMode="true"
                                >
                                    {{ tooltips.decimalPlaces }}
                                </ToolTip>
                            </span>
                        </label>
                    </div>
                    <div class="flex-1">
                        <Input
                            v-model="currencySwitcherField.decimalPlaces"
                            class="max-w-[152px] bg-white"
                            placeholder="Enter Decimal Places"
                        />
                    </div>
                </div>
                <div class="flex flex-col tablet-md:flex-row gap-8">
                    <div class="basis-[280px] inline-flex items-center gap-1.5">
                        <label
                            class="flex items-center gap-1 text-sm font-semibold text-base-100"
                        >
                            Decimal Round
                            <span
                                class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                            >
                                <HelpToolSvg />
                                <ToolTip
                                    class="!z-[99999]"
                                    :centerMode="true"
                                    :bottomMode="true"
                                >
                                    {{ tooltips.decimalRound }}
                                </ToolTip>
                            </span>
                        </label>
                    </div>
                    <div class="flex-1">
                        <switch-toggle
                            v-model="currencySwitcherField.decimalRound"
                        />
                    </div>
                </div>
                <div class="flex flex-col tablet-md:flex-row gap-8">
                    <div class="basis-[280px] inline-flex items-center gap-1.5">
                        <label
                            class="flex items-center gap-1 text-sm font-semibold text-base-100"
                        >
                            Geolocate
                            <span
                                class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                            >
                                <HelpToolSvg />
                                <ToolTip
                                    class="!z-[99999]"
                                    :centerMode="true"
                                    :bottomMode="true"
                                >
                                    {{ tooltips.geolocate }}
                                </ToolTip>
                            </span>
                        </label>
                    </div>
                    <div class="flex-1">
                        <switch-toggle
                            v-model="currencySwitcherField.geolocate"
                        />
                    </div>
                </div>
                <div class="flex flex-col tablet-md:flex-row gap-8">
                    <div class="basis-[280px] inline-flex items-center gap-1.5">
                        <label
                            class="flex items-center gap-1 text-sm font-semibold text-base-100"
                        >
                            Auto Update Rates
                            <span
                                class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                            >
                                <HelpToolSvg />
                                <ToolTip
                                    class="!z-[99999]"
                                    :centerMode="true"
                                    :bottomMode="true"
                                >
                                    {{ tooltips.autoUpdateRates }}
                                </ToolTip>
                            </span>
                        </label>
                    </div>
                    <div class="flex-1">
                        <switch-toggle
                            v-model="currencySwitcherField.autoUpdateRates"
                        />
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div
        class="border-t border-base-30 mt-7 mb-8 mx-[calc(50%_-_50vw)] w-screen"
    ></div>
</template>
