<script setup lang="ts">
import AlertBox from "@/components/AlertBox.vue";
import SwitchToggle from "@/components/SwitchToggle.vue";
import ToolTip from "@/components/ToolTip.vue";
import HelpToolSvg from "@/svgs/HelpToolSvg.vue";
import VSelect from "vue-select";
import Input from "@/components/Input.vue";
import { onMounted, ref } from "vue";
import Button from "@/components/Button.vue";
import RefreshSvg from "@/svgs/RefreshSvg.vue";
import CurrenciesTable from "./CurrenciesTable.vue";
import { useCurrencyStore } from "@/store/currency.store";
import { createToaster } from "@/toast";
import SpinnerSvg1 from "@/svgs/SpinnerSvg1.vue";
import { AgencyCurrency } from "@/services/currency/type";
import { ExchangeRate } from "@/services/currency/type";
import Subdued from "@/components/Subdued.vue";
const props = defineProps<{ agencyCurrency: AgencyCurrency }>();
const agencyCurrency = ref<AgencyCurrency>(props.agencyCurrency);
const oldProviderId = ref(null);
const oldProviderApiKey = ref(null);
const updatingRatesLoading = ref(false);
const toast = createToaster();
const tooltips = ref({
    displayCurrencySwitcher: "Display the currency switcher on the trip page.",
    stickySwitcher:
        "Keep the currency switcher accessible with a button that stays in place as visitors scroll.",
    decimalPlaces:
        "Choose how many decimal places to show in prices (e.g., 999 or 999.99).",
    decimalRound: "Round the currency switcher to the nearest whole number.",
    geolocate:
        "Enable to automatically switch currency based on the visitor's location (e.g., Yen for Japanese visitors, EUR for European visitors).",
    autoUpdateRates:
        "Keep exchange rates accurate with automatic daily updates.",
});

const currencyStore = useCurrencyStore();
const submitting = ref(false);
const saveCurrencySwitcherSetting = async () => {
    submitting.value = true;
    try {
        const response = await currencyStore.dispatchUpdateCurrencySwitcher(
            agencyCurrency.value,
        );
        toast.success(response.message);
        const responseData = await currencyStore.dispatchGetCurrency();
        agencyCurrency.value = responseData.agency_currency;
    } catch (error) {
        console.log(error);
    } finally {
        submitting.value = false;
    }
};

const setAgencyCurrency = async () => {
    const responseData = await currencyStore.dispatchGetCurrency();
    agencyCurrency.value = responseData.agency_currency;
};

const arrangeExchangeRates = (newRates: ExchangeRate[]) => {
    agencyCurrency.value.exchange_rate = newRates;
};


const updateRates = async () => {
    try {
        updatingRatesLoading.value = true;
        const response = await currencyStore.dispatchUpdateRates();
        const responseData = await currencyStore.dispatchGetCurrency();
        agencyCurrency.value = responseData.agency_currency;
        agencyCurrency.value.exchange_rate_base_currency_id = agencyCurrency.value.currency_id;
        toast.success(response.message);
    } catch (error) {
        toast.error(error.response.data.message);
    } finally {
        updatingRatesLoading.value = false;
    }
};

const toggleDisplayCurrencySwitcher = async () => {
    agencyCurrency.value.display_currency_switcher =
        !agencyCurrency.value.display_currency_switcher;
    const response = await currencyStore.dispatchToggleDisplayCurrencySwitcher({
        display_currency_switcher:
            agencyCurrency.value.display_currency_switcher,
    });
    toast.success(response.message);
};

const providerLink = ref("");
const updateProvider = async (providerId) => {
    const provider = await currencyStore.providers.find(
        (provider) => provider.id === providerId,
    );
    providerLink.value = provider.link ?? "";
    if (oldProviderId.value !== agencyCurrency.value.exchange_provider_id) {
        agencyCurrency.value.currency_exchange_provider_api_key = "";
    } else {
        agencyCurrency.value.currency_exchange_provider_api_key =
            oldProviderApiKey.value;
    }
};

onMounted(() => {
    oldProviderId.value = agencyCurrency.value.exchange_provider_id;
    oldProviderApiKey.value =
        agencyCurrency.value.currency_exchange_provider_api_key;

    agencyCurrency.value = currencyStore.agencyCurrency;
    updateProvider(agencyCurrency.value.exchange_provider_id);
});
</script>

<template>
    <div class="space-y-5">
        <div class="max-w-[1139px] mx-auto px-8 pr-16 laptop-md:pr-[80px]">
            <AlertBox class="mb-5">
                Set up multiple currency options so customers can view prices in
                their local currency.
            </AlertBox>
            <div class="flex flex-col tablet-md:flex-row gap-2 tablet-md:gap-8">
                <div
                    class="max-w-[280px] flex-shrink w-full inline-flex items-center gap-1.5"
                >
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
                    <switch-toggle
                        @click.prevent="toggleDisplayCurrencySwitcher"
                        v-model="agencyCurrency.display_currency_switcher"
                    />
                </div>
            </div>
        </div>
        <div v-if="agencyCurrency.display_currency_switcher">
            <div class="px-8 max-w-[1139px] mx-auto pr-16 laptop-md:pr-[80px]">
                <div
                    class="space-y-5 p-6 bg-base-10 border border-base-20 rounded-lg"
                >
                    <div
                        class="flex flex-col tablet-md:flex-row gap-2 tablet-md:gap-8"
                    >
                        <div
                            class="max-w-[280px] flex-shrink w-full inline-flex items-center gap-1.5"
                        >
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
                                v-model="agencyCurrency.sticky_switcher"
                            />
                        </div>
                    </div>
                    <div
                        class="flex flex-col tablet-md:flex-row gap-2 tablet-md:gap-8"
                    >
                        <div
                            class="max-w-[280px] flex-shrink w-full inline-flex items-center gap-1.5"
                        >
                            <label
                                class="flex items-center gap-1 text-sm font-semibold text-base-100"
                            >
                                Choose Provider
                            </label>
                        </div>
                        <div class="flex-1">
                            <v-select
                                v-model="agencyCurrency.exchange_provider_id"
                                :options="currencyStore.providers"
                                label="provider_name"
                                :reduce="(provider) => provider.id"
                                :clearable="false"
                                class="max-w-[320px] text-sm bg-white"
                                placeholder="Select"
                                @update:model-value="updateProvider($event)"
                                required
                            >
                                <template #no-options>
                                    <span></span>
                                </template>
                            </v-select>
                        </div>
                    </div>
                    <div
                        class="flex flex-col tablet-md:flex-row gap-2 tablet-md:gap-8"
                    >
                        <div
                            class="max-w-[280px] flex-shrink w-full inline-flex items-center gap-1.5"
                        >
                            <label
                                class="flex items-center gap-1 text-sm font-semibold text-base-100 self-start mt-3"
                            >
                                API Key
                            </label>
                        </div>
                        <div class="flex-1">
                            <Input
                                v-model="
                                    agencyCurrency.currency_exchange_provider_api_key
                                "
                                placeholder="Enter API Key"
                            />
                            <span
                                v-if="providerLink"
                                class="mt-1 text-sm text-base-70 leading-7"
                                >Get an API key
                                <a
                                    :href="providerLink"
                                    target="_blank"
                                    class="text-primary-100 underline-offset-4 mt-1 underline hover:underline-offset-[6px]"
                                >
                                    from here
                                </a>
                            </span>
                        </div>
                    </div>
                    <div
                        class="flex flex-col tablet-md:flex-row gap-2 tablet-md:gap-8"
                    >
                        <div
                            class="max-w-[280px] flex-shrink w-full inline-flex items-center gap-1.5"
                        >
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
                                v-model="agencyCurrency.decimal"
                                class="max-w-[152px] bg-white"
                                placeholder="Enter Decimal Places"
                            />
                        </div>
                    </div>
                    <div
                        class="flex flex-col tablet-md:flex-row gap-2 tablet-md:gap-8"
                    >
                        <div
                            class="max-w-[280px] flex-shrink w-full inline-flex items-center gap-1.5"
                        >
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
                                v-model="agencyCurrency.decimal_round"
                            />
                        </div>
                    </div>
                    <div
                        class="flex flex-col tablet-md:flex-row gap-2 tablet-md:gap-8"
                    >
                        <div
                            class="max-w-[280px] flex-shrink w-full inline-flex items-center gap-1.5"
                        >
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
                                v-model="agencyCurrency.geolocation"
                            />
                        </div>
                    </div>
                    <div
                        class="flex flex-col tablet-md:flex-row gap-2 tablet-md:gap-8"
                    >
                        <div
                            class="max-w-[280px] flex-shrink w-full inline-flex items-center gap-1.5"
                        >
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
                                v-model="agencyCurrency.auto_update_rate"
                            />
                        </div>
                    </div>
                </div>
            </div>
            <div class="border-t border-base-20 mt-7 mb-8"></div>
            <div class="space-y-5 max-w-[1139px] mx-auto px-8 pr-16 laptop-md:pr-[80px]">
                <AlertBox v-if="(agencyCurrency.exchange_rate_base_currency_id != null) && (agencyCurrency.exchange_rate_base_currency_id != agencyCurrency.currency_id)">Since you have updated the default currency, please click on the "Update Rates" button to refresh the currency conversion values.</AlertBox>

                <div class="flex items-center justify-between flex-wrap gap-4">
                    <h3 class="text-base-100 font-semibold">
                        Manage Currencies
                    </h3>
                    <div>
                        <div
                            class="flex items-center justify-between gap-[60px] rounded-lg border border-primary-100 py-1 pl-4 pr-1"
                        >
                            <span class="text-sm text-base-100 leading-6"
                                ><b>Last Updated:</b>
                                {{ agencyCurrency.last_updated_at }}</span
                            >
                            <Button
                                class="flex items-center gap-2 leading-4"
                                @click="updateRates"
                            >
                                <SpinnerSvg1
                                    class="w-4 h-4"
                                    v-if="updatingRatesLoading"
                                />
                                <RefreshSvg class="w-4 h-4" v-else />
                                Update Rates
                            </Button>
                        </div>
                        <Subdued>
                            To view the latest currencies and their rates, just hit the 'Update Rates' button!
                        </Subdued>
                    </div>
                </div>
                <CurrenciesTable
                    :exchangeRate="agencyCurrency.exchange_rate"
                    @currency-reset="setAgencyCurrency"
                    @update:exchange-rate="arrangeExchangeRates"
                />
            </div>
            <div
                class="mt-7 sticky bottom-0 left-0 z-10 bg-white shadow-[0px_-18px_54px_-30px_#0000001A]"
            >
                <div class="max-w-[1139px] mx-auto px-8 pt-4 pb-4">
                    <Button
                        :loading="submitting"
                        @click.prevent="saveCurrencySwitcherSetting"
                        >Save</Button
                    >
                </div>
            </div>
        </div>
    </div>
</template>
