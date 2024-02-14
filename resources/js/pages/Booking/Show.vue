<script setup lang="ts">
import Header from "@/components/Header.vue";
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import ArrowLeftSvg from "@/svgs/ArrowLeftSvg.vue";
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
                    <h2 class="text-3xl">
                        <button class="group hover:text-primary-100"><span class="inline-block text-base-50 group-hover:text-primary-100 mr-2"><ArrowLeftSvg /></span> Booking #{{ location.params.slug }}</button> 
                    </h2>
                    <div class="border-t border-base-30 mt-4 "></div>
                    <div class="flex flex-col lg:flex-row ">
                        <div class="space-y-6  lg:border-r border-base-20 py-4 lg:py-8 lg:pr-8 flex-1">
                            <h3>Trip Details:</h3>
                            <div class="flex gap-4">
                                <label class="text-base-70  basis-[128px]" for="">Name:</label>
                                <strong class="font-semibold flex-1">Everest Base Camp Trek: See the majestic Mt.Everest</strong>
                            </div>
                            <div class="flex gap-4">
                                <label class="text-base-70  basis-[128px]" for="">Duration:</label>
                                <strong class="font-semibold flex-1">14 Days</strong>
                            </div>
                            <div class="flex gap-4">
                                <label class="text-base-70  basis-[128px]" for="">Starts on:</label>
                                <strong class="font-semibold flex-1">Kathmandu, Nepal 13 Apr, 2024</strong>
                            </div>
                            <div class="flex gap-4">
                                <label class="text-base-70  basis-[128px]" for="">Ends on:</label>
                                <strong class="font-semibold flex-1">Kathmandu, Nepal 27 Apr, 2024</strong>
                            </div>
                            <div class="flex gap-4">
                                <label class="text-base-70  basis-[128px]" for="">No. of Travellers:</label>
                                <strong class="font-semibold flex-1">2</strong>
                            </div>
                        </div>
                        <div class="space-y-6 lg:border-r border-base-20 shrink py-4 lg:py-8 lg:px-8 basis-[337px]">
                            <h3>Payment Details:</h3>
                            <div class="flex gap-4">
                                <label class="text-base-70  basis-[128px]" for="">Payment ID:</label>
                                <strong class="font-semibold text-primary-100 flex-1">#67895</strong>
                            </div>
                            <div class="flex gap-4">
                                <label class="text-base-70  basis-[128px]" for="">Status:</label>
                                <strong class="font-semibold flex-1">Pending</strong>
                            </div>
                            <div class="flex gap-4">
                                <label class="text-base-70  basis-[128px]" for="">Gateway:</label>
                                <strong class="font-semibold flex-1">Booking only</strong>
                            </div>
                            <div class="flex gap-4">
                                <label class="text-base-70  basis-[128px]" for="">Total Cost:</label>
                                <strong class="font-semibold flex-1">$6000</strong>
                            </div>
                            <div class="flex gap-4">
                                <label class="text-base-70  basis-[128px]" for="">Paid:</label>
                                <strong class="font-semibold flex-1">$1200</strong>
                            </div>
                            <div class="flex gap-4">
                                <label class="text-base-70  basis-[128px]" for="">Due Amount:</label>
                                <strong class="font-semibold flex-1">$4800</strong>
                            </div>
                            <div class="flex gap-4">
                                <label class="text-base-70  basis-[128px]" for="">Last Updated:</label>
                                <strong class="font-semibold flex-1">3 Jan, 2024</strong>
                            </div>
                        </div>
                        <div class="space-y-6  py-4 lg:py-8 lg:pl-8 flex-1">
                            <h3>Billing Details:</h3>
                            <div class="flex gap-4">
                                <label class="text-base-70  basis-[128px]" for="">Full Name:</label>
                                <strong class="font-semibold  flex-1">Dominic Reynolds</strong>
                            </div>
                            <div class="flex gap-4">
                                <label class="text-base-70  basis-[128px]" for="">Email:</label>
                                <strong class="font-semibold flex-1">reydominic@gmail.com</strong>
                            </div>
                            <div class="flex gap-4">
                                <label class="text-base-70  basis-[128px]" for="">Phone:</label>
                                <strong class="font-semibold flex-1">1234-567-890</strong>
                            </div>
                            <div class="flex gap-4">
                                <label class="text-base-70  basis-[128px]" for="">Address:</label>
                                <strong class="font-semibold flex-1">Docklands 3008</strong>
                            </div>
                            <div class="flex gap-4">
                                <label class="text-base-70  basis-[128px]" for="">City:</label>
                                <strong class="font-semibold flex-1">Melbourne</strong>
                            </div>
                            <div class="flex gap-4">
                                <label class="text-base-70  basis-[128px]" for="">Country:</label>
                                <strong class="font-semibold flex-1">Australia</strong>
                            </div>
                            <div class="flex gap-4">
                                <label class="text-base-70  basis-[128px]" for="">Last Updated:</label>
                                <strong class="font-semibold flex-1">3 Jan, 2024</strong>
                            </div>
                        </div>
                    </div>
                    <div class="border-t border-base-30  "></div>
                </div>
            </section>
        </main>
    </Layout>
</template>
