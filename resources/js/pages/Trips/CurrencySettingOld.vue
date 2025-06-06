<script setup lang="ts">
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import Header from "@/components/Header.vue";
import Button from "@/components/Button.vue";
import { onMounted, ref } from "vue";
import { useAuthStore } from "@/store/useAuthStore";
import VSelect from "vue-select";
import "vue-select/dist/vue-select.css";
import { createToaster } from "@/toast";
import ArticleLoader from "@/components/ArticleLoader.vue";
import {
    getCurrency,
    getSavedCurrencyData,
    storeCurrency,
} from "@/services/trip";
import SpinnerSvg1 from "@/svgs/SpinnerSvg1.vue";

const authStore = useAuthStore();
const toast = createToaster();
const currencies = ref([]);
const savedCurrency = ref([]);
const showSelect = ref(false);
const loading = ref(false);

onMounted(() => {
    getCurrencies();
});

const getSavedCurrency = async () => {
    try {
        const response = await getSavedCurrencyData();
        savedCurrency.value = response.data.data.currency;
        if (savedCurrency.value != null) {
            currencies.value.map((data) => {
                if (data.symbol == savedCurrency.value) {
                    savedCurrency.value = data;
                }
            });
        }
        showSelect.value = true;
    } catch (error) {
        console.log(error);
    }
};

const getCurrencies = async () => {
    try {
        const response = await getCurrency();
        currencies.value = response.data;
        await getSavedCurrency();
    } catch (error) {
        console.log(error.message);
    }
};

const saveCurrency = async () => {
    try {
        loading.value = true;
        const response = await storeCurrency({
            currency: savedCurrency.value ? savedCurrency.value.symbol : null,
        });
        authStore.user.currency = savedCurrency.value.symbol;
        toast.success(response.data.message);
    } catch (error) {
        toast.error(error.response.data.message);
    } finally {
        loading.value = false;
    }
};
</script>

<template>
    <Layout>
        <Header />

        <AsideMenu />
        <main
            class="pl-[282px] bg-white min-h-[calc(100vh_-_80px)] overflow-hidden"
        >
            <section class="max-w-[1139px] p-8 pr-16 laptop-md:pr-20 bg-white mx-auto">
                <h2 class="text-3xl text-base-90">Currency Setting Page</h2>

                <div
                    class="border-t border-base-30 my-6 mx-[calc(50%_-_50vw)] w-screen"
                ></div>

                <div v-if="!showSelect" class="mt-6">
                    <ArticleLoader :editor="true" />
                </div>

                <form v-else @submit.prevent="saveCurrency">
                    <div class="flex flex-col tablet-md:flex-row gap-4">
                        <div
                            class="basis-[200px] inline-flex items-center gap-1.5"
                        >
                            <label
                                for="currency"
                                class="text-sm font-semibold text-base-100"
                            >
                                Select Currency
                            </label>
                        </div>
                        <div class="w-full">
                            <v-select
                                class="w-full text-sm"
                                v-model="savedCurrency"
                                :options="currencies"
                                clearable
                                selectOnTab
                                placeholder="select currency"
                            >
                                <template #selected-option="{ selected }">
                                    <span>{{ savedCurrency.label + " (" + savedCurrency.symbol + ")" }}</span>
                                </template>
                                <template v-slot:no-options>
                                    <span></span>
                                </template>
                            </v-select>
                        </div>
                    </div>

                    <div class="border-t border-base-20 mt-6 mb-8"></div>

                    <Button
                        type="submit"
                        classes="py-[7px] px-6 block  inline-flex"
                    >
                        <spinner-svg1 v-if="loading" class="mr-1 mt-0.5" />Save
                    </Button>
                </form>
            </section>
        </main>
    </Layout>
</template>
