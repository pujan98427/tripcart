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

const props = defineProps<{
    agencyCurrency: AgencyCurrency;
}>();
const toast = createToaster();
const currencyStore = useCurrencyStore();
const submitting = ref(false);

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
        await currencyStore.dispatchUpdateAgencyCurrency(props.agencyCurrency);
        validationErrors.value = {
            currency_id: [],
            display_format: [],
            decimal_separator: [],
            thousand_separator: [],
        };
        toast.success("Success");
        await currencyStore.dispatchGetCurrency();
    } catch (error) {
        validationErrors.value = error.response.data.errors;
    } finally {
        submitting.value = false;
    }
};
</script>

<template>
    <div class="space-y-5 max-w-[1139px] mx-auto px-8">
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
                    clearable
                    v-model="props.agencyCurrency.currency_id"
                    class="max-w-[320px] text-sm mt-1"
                    label="name"
                    placeholder="Select Currency"
                    :reduce="(currency) => currency.id"
                >
                    <template #option="option">
                        <span class="mr-2">{{ option.flag }}</span
                        ><span>{{ option.label }}</span>
                    </template>
                    <template #selected-option="option">
                        <span class="mr-1 mb-1">{{ option.flag }}</span
                        ><span>{{ option.label }}</span>
                    </template>
                </v-select>
                <ValidationError :errors="validationErrors.currency_id" />
            </div>
        </div>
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
                        v-model="props.agencyCurrency.display_format"
                        class="!rounded border-r-0 !rounded-r-[0]"
                        type="text"
                    />
                    <label class="flex-shrink-0 text-sm py-2.5 px-9" for=""
                        >USD $1,000</label
                    >
                </div>
                <ValidationError :errors="validationErrors.display_format" />
                <span class="text-sm text-base-70 mt-1 leading-7">
                    {Currency_Code} i.e: <strong>USD</strong> {Currency_Symbol}
                    i.e: <strong>$</strong> {Amount} i.e: <strong>1000</strong>
                </span>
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
                    v-model="props.agencyCurrency.decimal_separator"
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
                    v-model="props.agencyCurrency.thousand_separator"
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
