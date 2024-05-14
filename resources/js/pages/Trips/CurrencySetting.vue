<script setup lang="ts">

import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import Header from "@/components/Header.vue";
import Layout from "@/layouts/Layout.vue";
import Button from "@/components/Button.vue";
import axios, { AxiosError, AxiosResponse } from "axios";
import { onMounted, ref } from "vue";
import { useAuthStore } from "@/store/useAuthStore.js";
import VSelect from 'vue-select';
import 'vue-select/dist/vue-select.css';
import { createToaster } from '@/toast';
import TableLoader from '@/components/TableLoader.vue';

const authStore = useAuthStore();
const toast = createToaster();
const currencies = ref([]);
const savedCurrency = ref([]);
const showSelect = ref(false);

onMounted(() => {
        getCurrencies();
})

const getSavedCurrency = () => {
    axios
        .get('/api/v1/saved-currency')
        .then((response: AxiosResponse) => {
            savedCurrency.value = response.data.data.currency;
            if(savedCurrency.value != null){
                currencies.value.map((data) => {
                    if(data.symbol == savedCurrency.value){
                        savedCurrency.value = data;
                    }
                })
            }
            showSelect.value = true;
        })
}

const getCurrencies = () => {
    axios
        .get('/api/v1/currencies')
        .then((response: AxiosResponse) => {
            currencies.value = response.data;
            getSavedCurrency();
        })
        .catch((error: AxiosError) => {
        })
}

const saveCurrency = () => {
    axios
        .post('/api/v1/currency', { currency: savedCurrency.value ? savedCurrency.value.symbol : null })
        .then((response: AxiosResponse) => {
            authStore.user.currency = savedCurrency.value.symbol;
            toast.success(response.data.message);
        })
        .catch((error: AxiosError) => {
            toast.error(error.response.data.message);
        })
}

</script>

<template>
    <Layout>
        <Header />
        <main class="">
            <AsideMenu />
            <section class="pl-[298px]  ">
                <div class="max-w-[1139px] p-8 bg-white ml-auto 2xl:mx-auto">
                    <h2 class="text-3xl text-base-90" > Currency Setting Page </h2>

                    <div class="border-t border-base-20 my-6"></div>

                    <div class="mt-8" v-if="!showSelect">
                        <TableLoader />
                    </div>

                    <form @submit.prevent="saveCurrency" v-if="showSelect">
                        <div class="flex flex-col tablet-md:flex-row gap-4">
                            <div class="basis-[200px] inline-flex items-center gap-1.5">
                                <label for="currency" class="text-sm font-semibold text-base-100">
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
                                    <template v-slot:no-options>
                                    <span></span>
                                    </template>
                                </v-select>
                            </div>
                        </div>

                        <div class="border-t border-base-20 my-6"></div>

                        <Button type="submit" classes="py-[7px] px-6 block mt-6">
                            Save
                        </Button>
                    </form>
                </div>
            </section>
        </main>
    </Layout>
</template>
