<script setup>
import Header from "@/components/Header.vue";
import Stepper from "@/components/Stepper.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import Layout from "@/layouts/Layout.vue";
</script>

<template>
    <Layout>
        <Header />
        <main class="flex h-full relative">
            <AsideMenu />
            <section class="pl-8 flex-1 h-full relative p-8 overflow-hidden">
                <div class="max-w-[1200px] ml-auto mr-auto">
                    <div class="text-left shadow-3 bg-white p-8 rounded-2xl">
                       <h1>Dashboard</h1>
                       <Stepper />
                    </div>
                </div>
            </section>
        </main>
    </Layout>
</template>

