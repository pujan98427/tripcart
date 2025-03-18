<script setup lang="ts">
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import Header from "@/components/Header.vue";
import GeneralSetting from "./components/GeneralSetting.vue";
import SwitcherSetting from "./components/SwitcherSetting.vue";
import { onMounted, ref } from "vue";
import { useCurrencyStore } from "@/store/currency.store.ts";
import { AgencyCurrency } from "@/services/currency/type";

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
                <div class="max-w-[1139px] mx-auto px-8 pt-8">
                    <h2 class="text-3xl text-base-90">Currency Setting</h2>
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
                                        'inline-flex items-center border-b text-sm px-1 pb-2.5 text-This is whatsm font-medium',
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
                    <GeneralSetting
                        v-if="currentTab === 'general'"
                        :agencyCurrency="agencyCurrency"
                    />
                    <SwitcherSetting
                        v-if="currentTab === 'switcher'"
                        :agencyCurrency="agencyCurrency"
                    />
                </div>
            </section>
        </main>
    </Layout>
</template>
