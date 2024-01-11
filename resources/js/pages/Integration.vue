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
                    <h1 class="text-3xl">Integration</h1>
                    <div class="border-t border-base-20 mt-6 mb-8"></div>
                    <div
                        class="grid sm:grid-cols-3 lg:grid-cols-[270px_270px_270px_1fr] gap-5 mt-6"
                    >
                        <div
                            class="border bg-white shadow-4 border-light rounded-xl p-4"
                        >
                            <figure>
                                <img
                                    class="rounded-8"
                                    src="https://placehold.co/400"
                                    alt=""
                                />
                            </figure>
                            <h3 class="text-base-100 text-lg mt-6">
                                Stripe
                            </h3>
                            <p class="mt-1 text-sm">
                                Simplify email campaigns with marketing tools
                                and automation.
                            </p>
                            <div class="relative">
                                <Button class="py-[7px] px-6 w-full mt-4" @click="NavigateTo()">
                                        Configure
                                    </Button>
                              
                                
                            </div>
                        </div>
                        <div
                            class="border bg-white shadow-4 border-light rounded-xl p-4"
                        >
                            <figure>
                                <img
                                    class="rounded-8"
                                    src="https://placehold.co/400"
                                    alt=""
                                />
                            </figure>
                            <h3 class="text-base-100 text-lg mt-6">Paypal</h3>
                            <p class="mt-1 text-sm">
                                Automate workflows by connecting your favourite
                                apps seamlessly.
                            </p>
                            <div class="relative">
                                
                                    <Button class="py-[7px] px-6 w-full mt-4" @click="NavigateTo()">
                                        Configure
                                    </Button>
                                  
                                
                            </div>
                        </div>
                    
                    </div>
                </div>
            </section>
        </main>
    </Layout>
</template>
