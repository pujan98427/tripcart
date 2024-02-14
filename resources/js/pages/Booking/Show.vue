<script setup lang="ts">
import Header from "@/components/Header.vue";
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import { ref } from "vue";
import { useRoute } from "vue-router";

const location = useRoute();

interface Booking {}

const booking = ref<Booking>({});

console.log(location.params.slug);
</script>

<template>
    <Layout>
        <Header />
        <main>
            <AsideMenu />
            <section class="pl-[298px]">
                <div class="max-w-[1200px] p-8 bg-white ml-auto 2xl:mx-auto">
                    <div class="flex justify-between items-center mb-6">
                        <h1 class="text-3xl">
                            Booking #{{ location.params.slug }}
                        </h1>
                    </div>
                </div>
            </section>
        </main>
    </Layout>
</template>
