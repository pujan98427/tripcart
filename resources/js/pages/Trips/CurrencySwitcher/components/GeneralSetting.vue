<script setup lang="ts">
import Input from "@/components/Input.vue";
import vSelect from "vue-select";
import "vue-select/dist/vue-select.css";
import { useAccountStore } from "@/store/account.store.ts";
import Button from "@/components/Button.vue";
import { useCurrencyStore } from "@/store/currency.store";
import { onMounted, ref } from "vue";
import ValidationError from "@/components/ValidationError.vue";
import { createToaster } from "@/toast";
import { AgencyCurrency } from "@/services/currency/type";
import { useAuthStore } from "@/store/useAuthStore.ts";

const agencyCurrency = ref<AgencyCurrency>({} as AgencyCurrency);
const toast = createToaster();
const currencyStore = useCurrencyStore();
const submitting = ref(false);
const authStore = useAuthStore();


interface ValidationErrorsInterface {
    currency_id: Array<string>;
    display_format: Array<string>;
    decimal_separator: Array<string>;
    thousand_separator: Array<string>;
}

const validationErrors = ref<ValidationErrorsInterface>({
    currency_id: [],
    display_format: [],
    decimal_separator: [],
    thousand_separator: [],
});

const saveCurrencySetting = async () => {
    try {
        submitting.value = true;
        await currencyStore.dispatchUpdateAgencyCurrency(agencyCurrency.value);
        validationErrors.value = {
            currency_id: [],
            display_format: [],
            decimal_separator: [],
            thousand_separator: [],
        };        
        agencyCurrency.value = currencyStore.agencyCurrency;
        // update the user's currency in store
        const currencyData = await currencyStore.dispatchGetCurrency();
        agencyCurrency.value = currencyStore.agencyCurrency;
        const formattedCurrency = currencyData.agency_currency.display_format
            .replace('{currency_code}', currencyData.agency_currency.currency.code)
            .replace('{currency_symbol}', currencyData.agency_currency.currency.symbol)
            .replace('{amount}', '');
        authStore.user.currency = `${formattedCurrency}`;
        toast.success("Success");
    } catch (error) {
        validationErrors.value = error.response.data.errors;
    } finally {
        submitting.value = false;
    }
};

const getDisplayFormat = () => {
    const displayFormat = agencyCurrency.value.display_format;
    if (displayFormat) {
        const amount = "1000"
            .replace(
                /(\d)(?=(\d{3})+(?!\d))/g,
                `$1${agencyCurrency.value.thousand_separator}`,
            )
            .replace(".", agencyCurrency.value.decimal_separator);
        const selectedCurrency = currencyStore.currencies.find(
            (currency) => currency.id === agencyCurrency.value.currency_id,
        );
        const currencyCode = selectedCurrency?.code || "USD";
        const currencySymbol = selectedCurrency?.symbol || "$";
        const formattedDisplay = displayFormat
            .replace("{currency_code}", currencyCode)
            .replace("{currency_symbol}", currencySymbol)
            .replace("{amount}", amount);
        return formattedDisplay;
    }
    return "USD $1,000";
};

onMounted(async () => {
    await currencyStore.dispatchGetCurrency();
    agencyCurrency.value = currencyStore.agencyCurrency;
});
</script>

<template>
    <div class="space-y-5 max-w-[1139px] mx-auto pl-8 pr-16 laptop-md:pr-[80px]">
        <div class="flex flex-col tablet-md:flex-row gap-2 tablet-md:gap-8">
            <div
                class="max-w-[280px] flex-shrink w-full inline-flex items-center gap-1.5"
            >
                <label class="text-sm font-semibold text-base-100"
                    >Payment Currency</label
                >
            </div>
            <div class="flex-1">
                <v-select
                    :options="currencyStore.currencies"
                    v-model="agencyCurrency.currency_id"
                    class="max-w-[320px] text-sm mt-1"
                    label="label"
                    placeholder="Select Currency"
                    :reduce="(currency) => currency.id"
                >
                    <template #option="option">
                        <div :class="`mr-2 fflag fflag-${option.country_code} ff-round ff-md`" :title="`${option.label} (${option.country_code})`" :style="{ backgroundImage: `url('/images/flagSprite42.png')` }"></div>
                        <span>{{ option.label }}</span>
                    </template>
                    <template #selected-option="option">
                        <div :class="`mr-1 fflag fflag-${option.country_code} ff-round ff-md`" :title="`${option.label} (${option.country_code})`" :style="{ backgroundImage: `url('/images/flagSprite42.png')` }"></div>
                        <span>{{ option.label }}</span>
                    </template>
                </v-select>
                <ValidationError :errors="validationErrors.currency_id" />
            </div>
        </div>
        <div class="">
            <div class="flex flex-col tablet-md:flex-row gap-2 tablet-md:gap-8">
                <div
                    class="max-w-[280px] flex-shrink w-full inline-flex items-center gap-1.5"
                >
                    <label class="text-sm font-semibold text-base-100"
                        >Display Format</label
                    >
                </div>
                <div class="flex-1">
                    <div class="bg-base-20 rounded flex items-center">
                        <Input
                            v-model="agencyCurrency.display_format"
                            class="!rounded border-r-0 !rounded-r-[0]"
                            type="text"
                        />
                        <label class="flex-shrink-0 text-sm py-2.5 px-9" for="">{{
                            getDisplayFormat()
                        }}</label>
                    </div>

                </div>
            </div>
            <div class="flex flex-col tablet-md:flex-row  tablet-md:gap-8">
                <div class="max-w-[280px] flex-shrink w-full inline-flex items-center gap-1.5">

                </div>
                <div class="flex-1">
                    <ValidationError :errors="validationErrors.display_format" />
                <span class="text-sm text-base-70 mt-1 leading-7">
                    {currency_code} i.e: <strong>USD</strong> {currency_symbol}
                    i.e: <strong>$</strong> {amount} i.e: <strong>1000</strong>
                </span>
                </div>
            </div>

        </div>
        <div class="flex flex-col tablet-md:flex-row gap-2 tablet-md:gap-8">
            <div
                class="max-w-[280px] flex-shrink w-full inline-flex items-center gap-1.5"
            >
                <label class="text-sm font-semibold text-base-100"
                    >Decimal Separator</label
                >
            </div>
            <div class="flex-1">
                <Input
                    class="max-w-[152px]"
                    type="text"
                    v-model="agencyCurrency.decimal_separator"
                />
                <ValidationError :errors="validationErrors.decimal_separator" />
            </div>
        </div>
        <div class="flex flex-col tablet-md:flex-row gap-2 tablet-md:gap-8">
            <div
                class="max-w-[280px] flex-shrink w-full inline-flex items-center gap-1.5"
            >
                <label class="text-sm font-semibold text-base-100"
                    >Thousands Separator</label
                >
            </div>
            <div class="flex-1">
                <Input
                    class="max-w-[152px]"
                    type="text"
                    v-model="agencyCurrency.thousand_separator"
                />
                <ValidationError
                    :errors="validationErrors.thousand_separator"
                />
            </div>
        </div>
    </div>
    <div class="border-t border-base-30 my-6"></div>
    <div class="max-w-[1139px] mx-auto px-8">
        <Button
            class="px-6 py-2"
            type="submit"
            :loading="submitting"
            @click.prevent="saveCurrencySetting"
        >
            Save</Button
        >
    </div>
</template>
