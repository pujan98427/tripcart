<script setup lang="ts">
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import Header from "@/components/Header.vue";
import GeneralSetting from "./components/GeneralSetting.vue";
import SwitcherSetting from "./components/SwitcherSetting.vue";
import { onMounted, ref } from "vue";
import { useCurrencyStore } from "@/store/currency.store.ts";
import { AgencyCurrency } from "@/services/currency/type";
import FileSvg from "@/svgs/FileSvg.vue";


const currencyStore = useCurrencyStore();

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
function toggleHandler(tab: string) {
    currentTab.value = tab;
}
const agencyCurrency = ref<AgencyCurrency>(<AgencyCurrency>{});
onMounted(async () => {
    await currencyStore.dispatchGetCurrency();
    agencyCurrency.value = currencyStore.agencyCurrency;
});
</script>

<template>
    <Layout>
        <Header />
        <AsideMenu />
        <main class="pl-[282px] bg-white">
            <section class="bg-white">
                <div class="max-w-[1139px] mx-auto p-8 pr-16 laptop-md:pr-[92px] pt-8">
                    <div class="flex items-center justify-between">
                        <h2 class="text-3xl text-base-90 leading-[1.5]">Currency Setting</h2>
                        <div
                            class="inline-flex items-center [&>*:not(:first-child)]:border-l [&>*:not(:first-child)]:border-base-30 [&>*:not(:first-child)]:pl-3 [&>*:not(:first-child)]:ml-3"
                        >
                            <a
                                href="https://docs.tripcart.com/article/currency/"
                                rel="noopener noreferrer nofollow"
                                target="_blank"
                                class="font-medium inline-flex items-center gap-3 text-sm hover:opacity-75"
                            >
                                <span class="text-base-50">
                                    <FileSvg />
                                </span>
                                Documentation
                            </a>
                        </div>
                    </div>
                    <div class="border-t border-base-30 my-2"></div>
                    <div class="mt-6">
                        <div class="border-b border-base-30 mb-6">
                            <nav
                                aria-label="Tabs"
                                class="-mb-px flex space-x-3"
                            >
                                <button
                                    v-for="(item, index) in tabs"
                                    :key="index"
                                    :class="[
                                        currentTab === item.current
                                            ? 'border-primary-100 text-primary-100'
                                            : ' border-base-30 hover:border-primary-100 hover:text-primary-100 text-base-50',
                                        'inline-flex items-center border-b text-sm px-1 pb-2.5 font-medium',
                                    ]"
                                    @click.prevent="toggleHandler(item.current)"
                                >
                                    {{ item.label }}
                                </button>
                            </nav>
                        </div>
                    </div>
                </div>
                <div>
                    <GeneralSetting v-if="currentTab === 'general'" />
                    <SwitcherSetting
                        v-if="currentTab === 'switcher'"
                        :agencyCurrency="agencyCurrency"
                    />
                </div>
            </section>
        </main>
    </Layout>
</template>
