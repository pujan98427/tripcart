<script setup lang="ts">
import Header from "@/components/Header.vue";
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
</script>

<template>
    <Layout>
        <Header />
        <main>
            <AsideMenu />
            <section class=" pl-[282px] overflow-x-hidden">
                <div class="max-w-[1200px] pt-6 px-8 bg-white mx-auto">
                    <div class="flex items-center justify-between gap-4">
                        <div class="flex items-center">
                            Custom Payment
                        </div>
                    </div>
                </div>
            </section>            
        </main>
    </Layout>
</template>