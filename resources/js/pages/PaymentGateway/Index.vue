<script lang="ts" setup>
import Header from '@/components/Header.vue';
import AsideMenu from '@/layouts/aside/AsideMenu.vue';
import Layout from '@/layouts/Layout.vue';
import axios, { AxiosError, AxiosResponse } from 'axios';
import { onMounted, ref } from 'vue';
import { useRouter } from 'vue-router';
import { createToaster } from '@/toast';
import Button from '@/components/Button.vue';
import Modal from '@/components/Modal.vue';
import Input from '@/components/Input.vue';
import Editor from '@/components/Editor.vue';
import SearchField from '@/components/SearchField.vue';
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

const navigation = ref([
    { label: 'Payment', href: '#', current: true },
    { label: 'Reviews', href: '#', current: false },
    { label: 'Email', href: '#', current: false },
]);
function toggleHandler(index) {
    navigation.value.forEach((item) => {
        item.current = false;
    });
    navigation.value[index].current = true;
}
const requestPaymentGateway = ref(false);
function closeModal() {
    document.body.classList.remove('overflow-hidden');
    requestPaymentGateway.value = false;
}
</script>

<template>
    <Layout>
        <Header />
        <main class="">
            <AsideMenu />
            <section class="pl-[298px]">

                <div class="max-w-[1139px] p-8 bg-white ml-auto 2xl:mx-auto">
                    <div class="flex justify-between items-center  mb-6">
                        <h1 class="text-3xl">Connect Apps</h1>
                        <SearchField class="max-w-[320px]"/>
                    </div>
                    <div class="border-b border-gray-200">
                        <nav class="-mb-px flex space-x-5" aria-label="Tabs">
                            <button v-for="(item, index) in navigation" :key="item.label"
                                :class="[item.current ? 'border-primary-100 text-primary-100' : ' border-base-30 hover:border-primary-100 hover:text-primary-100 text-base-50', 'inline-flex items-center border-b  px-3 py-3 text-sm font-medium']"
                                @click="toggleHandler(index)" :aria-current="item.current ? 'page' : undefined">{{
                                    item.label }}
                            </button>
                        </nav>
                    </div>
                    <template v-for="(item, index) in navigation" :key="item.label">
                        <div class="" v-for="(paymentGateway, index) in paymentGateways.data" :key="index"
                            v-if="item.current">
                            <div class=" flex  items-center py-4">
                                <div class="flex gap-4 flex-1">
                                    <figure>
                                        <img class="rounded-8" :src="`/images/${paymentGateway.name}.png`" alt="" />
                                    </figure>
                                    <div class="">
                                        <h3 class="text-base-100 text-lg ">
                                            {{ paymentGateway.name }}
                                        </h3>
                                        <p class="mt-0.5 text-sm">
                                            {{ paymentGateway.description }}
                                        </p>
                                    </div>
                                </div>
                                <div class=" flex-[0_0_150px]">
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
                            <div class="border-t border-base-30 " v-if="index !== paymentGateways.data.length - 1"></div>
                        </div>
                    </template>
                    <div class="py-14 bg-primary-10 mt-8 px-4 rounded-2xl">
                        <div class="max-w-[768px] mx-auto text-center">
                            <h3 class="text-xl font-semibold">Can’t find the payment gateway you are looking for?</h3>
                            <p class="text-base-90 mt-2">Upgrade your payment experience now! Contact our support team today
                                to initiate the integration process and elevate your payment capabilities!</p>
                            <Button class="py-[7px] px-6  mt-8" @click="requestPaymentGateway = true">Request Payment Gateway</Button>

                        </div>
                    </div>

                </div>
            </section>
            <Modal title="Request Payment Gateway Integration " @closeModal="closeModal" v-if="requestPaymentGateway">
                <div class="border-b border-base-30 my-6"></div>
                <form class="space-y-6">
                        <!-- field -->
                        <div class="flex flex-col tablet-md:flex-row gap-4">
                            <div class="basis-[248px] inline-flex items-center gap-1.5">
                                <label for="email_address" class="text-sm font-semibold text-base-100">
                                    App’s Name</label>
                            </div>
                            <div class="flex-1">
                                <Input type="text" placeholder="Payment gateway name" class="w-full"
                                     />
                            </div>
                        </div>
                        <!-- field -->
                        <div class="flex flex-col tablet-md:flex-row gap-4">
                            <div class="basis-[248px] inline-flex items-center gap-1.5">
                                <label for="email_address" class="text-sm font-semibold text-base-100">
                                    App’s Website</label>
                            </div>
                            <div class="flex-1">
                                <Input type="text" placeholder="Payment gateway website" class="w-full"
                                     />
                            </div>
                        </div>
                        <div class="border-b border-base-30 "></div>
                        <!-- field -->
                        <div class="flex flex-col tablet-md:flex-row gap-4">
                            <div class="basis-[248px] inline-flex items-center gap-1.5">
                                <label for="email_address" class="text-sm font-semibold text-base-100">
                                    App’s Website</label>
                            </div>
                            <div class="flex-1">
                                <Input type="text" placeholder="Payment gateway name" class="w-full"
                                     />
                            </div>
                        </div>

                        <!-- field -->
                        <div class="">
                            <div class=" inline-flex items-center gap-1.5">
                                <label for="email_address" class="text-sm font-semibold text-base-100">
                                    Message
                                </label>
                            </div>
                            <div class="mt-4 min-h-[115px]">
                                <Editor  />
                            </div>
                        </div>
                        <div class="border-b border-base-30 "></div>
                        <div class="flex gap-4">
                            <Button type="submit" class="px-6 py-2"> Send</Button>
                        </div>
                   
                </form>
            </Modal>
        </main>
    </Layout>
</template>
