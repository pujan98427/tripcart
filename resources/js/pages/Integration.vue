<script setup>
import Layout from '@/layouts/Layout.vue';
import AsideMenu from '@/layouts/aside/AsideMenu.vue';
import Header from '@/components/Header.vue';
import Button from '@/components/Button.vue';
import { useRouter } from 'vue-router';

const router = useRouter();
function NavigateTo() {
    router.push({
        name: 'integration-detail',
    });
}

</script>

<template>
    <Layout>
        <Header />
        <main class="">
            <AsideMenu />
            <section class="pl-[298px]">
                <div class="max-w-[1139px] p-8 bg-white ml-auto 2xl:mx-auto">
                    <h1 class="text-3xl mb-6">Connect Apps</h1>
                    <div class="border-t border-base-20  "></div>
                    <div class=" flex  items-center py-4">
                        <div class="flex gap-4 flex-1">
                            <figure>
                                <img class="rounded-8" src="/images/stripe.png" alt="" />
                            </figure>
                            <div class="">
                                <h3 class="text-base-100 text-lg ">
                                    Stripe
                                </h3>
                                <p class="mt-0.5 text-sm">
                                    Payment processing and financial solutions for businesses of all sizes.
                                </p>
                            </div>
                        </div>
                        <div class=" flex-[0_0_150px]">
                            <Button class="py-[7px] px-6  " @click="NavigateTo()">
                                Configure
                            </Button>
                        </div>
                    </div>
                    <div class="border-t border-base-30 "></div>
                    <div class=" flex  items-center   py-4">
                        <div class="flex items-center gap-4 flex-1">
                            <figure class="max-w-[42px]">
                                <img class="rounded-8" src="/images/paypal.png" alt="" />
                            </figure>
                            <div class="">
                                <h3 class="text-base-100 text-lg ">
                                    Paypal
                                </h3>
                                <p class="mt-0.5 text-sm">
                                    The faster, safer way to send and receive money or make an online payment.
                                </p>
                            </div>
                        </div>
                        <div class=" flex-[0_0_150px]">
                            <Button class="py-[7px] px-6 " @click="NavigateTo()">
                                Configure
                            </Button>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </Layout>
</template>
