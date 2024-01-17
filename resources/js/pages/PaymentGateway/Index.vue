<script lang="ts" setup>
import Header from '@/components/Header.vue';
import AsideMenu from '@/layouts/aside/AsideMenu.vue';
import Layout from '@/layouts/Layout.vue';
import axios, { AxiosError, AxiosResponse } from 'axios';
import { onMounted, ref } from 'vue';
import { useRouter } from 'vue-router';
import { createToaster } from '@/toast';
import Button from '@/components/Button.vue';

const toast = createToaster();
const paymentGateways = ref<Array<any>>([]);
const router = useRouter();
const loading = ref(true);

onMounted(() => {
  fetchPaymentGateways();
});
const fetchPaymentGateways = (): void => {
  axios
    .get('/api/v1/payment-gateways')
    .then((response: AxiosResponse) => {
      paymentGateways.value = response.data;
      loading.value = false;
    })
    .catch((error: AxiosError) => {
      // @ts-expect-error
      toast.error(error.response.data.message);
    });
};
</script>

<template>
  <Layout>
    <Header />
    <main class="">
      <AsideMenu />
      <section class="pl-[298px]">
        <div class="max-w-[1139px] p-8 bg-white ml-auto 2xl:mx-auto">
          <h1 class="text-3xl">Payment Gateways</h1>
          <div class="border-t border-base-20 mt-6 mb-8"></div>
          <div
            class="grid sm:grid-cols-3 lg:grid-cols-[270px_270px_270px_1fr] gap-5 mt-6"
          >
            <div
              v-for="(paymentGateway, index) in paymentGateways.data"
              :key="index"
              class="border bg-white shadow-4 border-light rounded-xl p-4"
            >
              <figure>
                <img
                  alt=""
                  class="rounded-8"
                  src="https://placehold.co/400"
                />
              </figure>
              <h3 class="text-base-100 text-lg mt-6">
                {{ paymentGateway.name}}
              </h3>
              <p class="mt-1 text-sm">
                {{ paymentGateway.description}}
              </p>
              <div class="relative">
                <router-link v-if="paymentGateway.type !== 'book_now_and_pay_later'" :to="{
                                                                    name: 'payment-gateways-configure',
                                                                    params: {
                                                                        paymentGatewayType: paymentGateway.type,
                                                                    },
}">
                  <Button class="py-[7px] px-6 w-full mt-4">
                    Configure
                  </Button>
                </router-link>
              </div>
            </div>
          </div>
        </div>
      </section>
    </main>
  </Layout>
</template>
