
<script setup lang="ts">
import Header from "@/components/Header.vue";
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";


console.log("Default SEO");

</script>

<template>
    <Layout>
        <Header />
        <main>
            <AsideMenu />
            <section class="pl-[282px]">
                <div class="max-w-[1139px] p-8 bg-white mx-auto">
                    <div class="flex justify-between mb-6">
                        <div class="inline-flex items-center gap-3">
                            <h1 class="text-3xl">Default SEO</h1>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </Layout>
</template>


