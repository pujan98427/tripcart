<script setup lang="ts">
import AlertBox from "@/components/AlertBox.vue";
import SwitchToggle from "@/components/SwitchToggle.vue";
import ToolTip from "@/components/ToolTip.vue";
import HelpToolSvg from "@/svgs/HelpToolSvg.vue";
import VSelect from "vue-select";
import { currencySwitcher } from "@/store/currencySwitcher";
import { ref } from "vue";

const currencySwitcherStore = currencySwitcher();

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
                            Set a name for the coupon. This is different from
                            the unique coupon code.
                        </ToolTip>
                    </span>
                </label>
            </div>
            <div class="flex-1">
                <switch-toggle v-model="currencySwitcherStore.displayCurrencySwitcher" />
            </div>
        </div>
        <div v-if="currencySwitcherStore.displayCurrencySwitcher">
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
                                    Set a name for the coupon. This is different
                                    from the unique coupon code.
                                </ToolTip>
                            </span>
                        </label>
                    </div>
                    <div class="flex-1">
                        <switch-toggle />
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
                            v-model="providers"
                            :options="providers"
                            label="name"
                            :clearable="false"
                            class="max-w-[512px] text-sm"
                            placeholder="Select"
                            required
                        >
                            <template #no-options>
                                <span></span>
                            </template>
                        </v-select>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div
        class="border-t border-base-30 mt-7 mb-8 mx-[calc(50%_-_50vw)] w-screen"
    ></div>
</template>
