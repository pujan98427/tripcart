<script setup>
import Header from "@/components/Header.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import Layout from "@/layouts/Layout.vue";
</script>

<template>
    <Layout>
        <!-- <Header /> -->
        <main class="flex h-full relative">
            <AsideMenu />
            <section class="pl-8 flex-1 h-full relative p-8 overflow-hidden">
                <div class="max-w-[1200px] ml-auto mr-auto">
                    <div class="text-left shadow-3 bg-white p-8 rounded-2xl">
                       <h1 class="text-48">Dashboard</h1>
                       <h1 class="text-6xl">Dashboard</h1>
                       <h2 class="text-5xl">Dashboard</h2>
                       <h3 class="text-4xl">Dashboard</h3>
                       <h4 class="text-3xl">Dashboard</h4>
                       <h5 class="text-2xl">Dashboard</h5>
                       <h6 class="text-xl">Dashboard</h6>
                    </div>
                </div>
            </section>
        </main>
    </Layout>
</template>
