<script setup>
import GoBackButton from "@/pages/Trips/nav/GoBackButton.vue";
import Layout from "@/layouts/Layout.vue";
import Header from "@/components/Header.vue";
import { useRouter } from "vue-router";
import AsideMenu from "./Components/AcountAside/AsideMenu.vue";
const router = useRouter();
</script>

<template>
    <div>
        <div class="bg-white min-h-full">
            <Header />
            <main class="">
                <div
                    class="aside-overlay w-[265px] bg-base-10 h-screen fixed top-0 z-[1] left-0 bottom-0"
                ></div>
                <AsideMenu />
                <section
                    class="pl-[298px] flex-1 h-full relative overflow-hidden"
                >
                    <div
                        class="max-w-[1139px] p-8 bg-white ml-auto 2xl:mx-auto"
                    >
                        <router-view />
                    </div>
                </section>
            </main>
        </div>
    </div>
</template>

<style scoped></style>
