<script setup lang="ts">
import Layout from '@/layouts/Layout.vue';
import Heading from '@/components/Header.vue';
import AsideMenu from '@/layouts/aside/AsideMenu.vue';
</script>

<template>
    <layout>
        <heading />
        <main>
            <aside-menu />
            <section class="pl-[298px]">
                <div
                    class="max-w-[1139px] p-8 bg-white ml-auto laptop-xl:mx-auto"
                >
                    <h2 class="text-2xl text-base-90">Pricing Category</h2>
                    <div class="border-t border-base-20 my-6"></div>
                </div>
            </section>
        </main>
    </layout>
</template>
