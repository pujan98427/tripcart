<script setup lang="ts">
import Input from "@/components/Input.vue";
import vSelect from "vue-select";
import "vue-select/dist/vue-select.css";
import { useAccountStore } from "@/store/account.store.ts";
import Button from "@/components/Button.vue";


const store = useAccountStore();
</script>

<template>
    <div class="space-y-5">
        <div class="flex flex-col tablet-md:flex-row gap-2 tablet-md:gap-8">
            <div class="max-w-[280px] flex-shrink w-full inline-flex items-center gap-1.5">
                <label class="text-sm font-semibold text-base-100"
                    >Payment Currency</label
                >
            </div>
            <div class="flex-1">
                <v-select
                    :options="store.countries"
                    clearable
                    class="max-w-[320px] text-sm mt-1"
                    label="name"
                    placeholder="Select country"
                    :reduce="(country) => country.id"
                >
                    <template #option="option">
                        <span class="mr-2">{{ option.flag_emoji }}</span
                        ><span>{{ option.name }}</span>
                    </template>
                    <template #selected-option="option">
                        <span class="mr-1 mb-1">{{ option.flag_emoji }}</span
                        ><span>{{ option.name }}</span>
                    </template>
                </v-select>
            </div>
        </div>
        <div class="flex flex-col tablet-md:flex-row gap-2 tablet-md:gap-8">
            <div class="max-w-[280px] flex-shrink w-full inline-flex items-center gap-1.5">
                <label class="text-sm font-semibold text-base-100"
                    >Display Format</label
                >
            </div>
            <div class="flex-1">
                <div class="bg-base-20 rounded flex items-center">
                    <Input
                        v-numericOnly
                        class="!rounded border-r-0 !rounded-r-[0]"
                        type="text"
                    />
                    <label class="flex-shrink-0 text-sm py-2.5 px-9" for=""
                        >USD $1,000</label
                    >
                </div>
                <span class="text-sm text-base-70 mt-1 leading-7">
                    {Currency_Code} i.e: <strong>USD</strong> {Currency_Symbol}
                    i.e: <strong>$</strong> {Amount} i.e: <strong>1000</strong>
                </span>
            </div>
        </div>
        <div class="flex flex-col tablet-md:flex-row gap-2 tablet-md:gap-8">
            <div class="max-w-[280px] flex-shrink w-full inline-flex items-center gap-1.5">
                <label class="text-sm font-semibold text-base-100"
                    >Decimal Separator</label
                >
            </div>
            <div class="flex-1">
                <Input
                    class="max-w-[152px]"
                    type="string"
                />
            </div>
        </div>
        <div class="flex flex-col tablet-md:flex-row gap-2 tablet-md:gap-8">
            <div class="max-w-[280px] flex-shrink w-full inline-flex items-center gap-1.5">
                <label class="text-sm font-semibold text-base-100"
                    >Thousands Separator</label
                >
            </div>
            <div class="flex-1">
                <Input
                    class="max-w-[152px]"
                    type="string"
                />
            </div>
        </div>
    </div>
    <div class="border-t border-base-30 my-6 mx-[calc(50%_-_50vw)] w-screen "></div>
    <Button class="px-6 py-2" type="submit"> Save</Button>
</template>
