<script setup >
import { ref } from 'vue'
import { Dialog, DialogPanel } from '@headlessui/vue'
import { XMarkIcon } from '@heroicons/vue/24/outline'
import SiteBranding from '@/components/SiteBranding.vue';
import ArrowLongRightSvg from '@/svgs/ArrowLongRightSvg.vue';
import Bars3IconSvg from '@/svgs/Bars3IconSvg.vue';

const navigation = [
    { name: 'Home', href: '#' },
    { name: 'Destination', href: '#' },
    { name: 'Activities', href: '#' },
    { name: 'Trips Types', href: '#' },
    { name: 'Contact', href: '#' },
];

const mobileMenuOpen = ref(false)

</script>
<template>
    <header class="container-1320 mx-auto">
        <nav class="flex items-center justify-between px-6 py-4 lg:px-8" aria-label="Global">
            <div class="flex lg:flex-1">
                <SiteBranding class="max-h-14" main />
            </div>
            <div class="flex lg:hidden">
                <button type="button" class="-m-2.5 inline-flex items-center justify-center rounded-md p-2.5 text-base-100"
                    @click="mobileMenuOpen = true">
                    <span class="sr-only">Open main menu</span>
                    <Bars3IconSvg class="h-6 w-6" />
                </button>
            </div>
            <div class="hidden lg:flex lg:items-center lg:gap-x-8">
                <div class=" lg:flex  lg:gap-x-8">
                    <a v-for="item in navigation" :key="item.name" :href="item.href" class=" leading-7 text-base-90">{{
                        item.name }}</a>
                </div>
                <div class=" ">
                    <router-link :to="{ name: 'dashboard' }"
                        class="group relative  overflow-hidden text-sm inline-block rounded-full border-2 text-white px-5 py-3 border-primary-100 bg-primary-100  font-medium transition-all  hover:bg-white hover:text-primary-100">
                        <span
                            class="absolute inset-0 rounded-full border-0 border-white transition-all duration-100 ease-linear group-hover:border-[25px] group-hover:z-[1]"></span>
                        <span class="relative z-[1] inline-flex items-center gap-2">
                            Customized Tours <ArrowLongRightSvg />
                        </span>
                    </router-link>
                </div>
            </div>

        </nav>
        <Dialog as="div" class="lg:hidden" @close="mobileMenuOpen = false" :open="mobileMenuOpen">
            <div class="fixed inset-0 z-50" />
            <DialogPanel
                class="fixed inset-y-0 right-0 z-50 w-full overflow-y-auto bg-white px-6 py-6 sm:max-w-sm sm:ring-1 sm:ring-gray-900/10">
                <div class="flex items-center justify-between">
                    <a href="#" class="-m-1.5 p-1.5">
                        <span class="sr-only">Your Company</span>
                        <SiteBranding class="max-h-14" />
                    </a>
                    <button type="button" class="-m-2.5 rounded-md p-2.5 text-base-100" @click="mobileMenuOpen = false">
                        <span class="sr-only">Close menu</span>
                        <XMarkIcon class="h-6 w-6" aria-hidden="true" />
                    </button>
                </div>
                <div class="mt-6 flow-root">
                    <div class="-my-6 divide-y divide-gray-500/10">
                        <div class="space-y-2 py-6">
                            <a v-for="item in navigation" :key="item.name" :href="item.href"
                                class="-mx-3 block rounded-lg px-3 py-2 text-base leading-7 text-base-90 hover:bg-gray-50">{{
                                    item.name }}</a>
                        </div>
                        <div class="py-6">
                            <router-link :to="{ name: 'dashboard' }"
                        class="group relative  overflow-hidden text-sm inline-block rounded-full border-2 text-white px-5 py-3 border-primary-100 bg-primary-100  font-medium transition-all  hover:bg-white hover:text-primary-100">
                        <span
                            class="absolute inset-0 rounded-full border-0 border-white transition-all duration-100 ease-linear group-hover:border-[25px] group-hover:z-[1]"></span>
                        <span class="relative z-[1] inline-flex items-center gap-2">
                            Customized Tours <ArrowLongRightSvg />
                        </span>
                    </router-link>
                        </div>
                    </div>
                </div>
            </DialogPanel>
        </Dialog>
    </header>
</template>
<style ></style>
