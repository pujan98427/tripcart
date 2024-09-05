<script setup lang="ts">
import Header from "@/components/Header.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
</script>
<template>
    <Layout>
        <Header />
        <AsideMenu />
        <main
            class="pl-[282px] bg-white min-h-[calc(100vh_-_80px)] overflow-hidden"
        >
            <section class="max-w-[1139px] p-8 bg-white mx-auto">
                <div class="">
                    <h2 class="text-3xl">Deposit Payment</h2>
                </div>
            </section>
        </main>
    </Layout>
</template>
