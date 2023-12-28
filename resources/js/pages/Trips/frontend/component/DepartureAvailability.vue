  
<script setup>
import Button from '@/components/Button.vue';
import ArrowCircleRightSvg from '@/svgs/ArrowCircleRightSvg.vue';
import { Disclosure, DisclosureButton, DisclosurePanel, Menu, MenuButton, MenuItem, MenuItems } from '@headlessui/vue';



const navigation = [
    { name: 'Jan 2024', href: '#jan2024', current: false },
    { name: 'Feb 2024', href: '#feb2024', current: false },
    { name: 'Mar 2024', href: '#', current: false },
    { name: 'Apr 2024', href: '#', current: false },
    { name: 'Jan 2024', href: '#', current: false },
    { name: 'Feb 2024', href: '#', current: false },
    { name: 'Mar 2024', href: '#', current: false },
    { name: 'Apr 2024', href: '#', current: false },
    { name: 'Jan 2024', href: '#', current: false },
    { name: 'Feb 2024', href: '#', current: false },
    { name: 'Mar 2024', href: '#', current: false },
    { name: 'Apr 2024', href: '#', current: false },
    { name: 'Apr 2024', href: '#', current: false },
    { name: 'Jan 2024', href: '#', current: false },
    { name: 'Feb 2024', href: '#', current: false },
    { name: 'Mar 2024', href: '#', current: false },
    { name: 'Apr 2024', href: '#', current: false },
    { name: 'Apr 2024', href: '#', current: false },
    { name: 'Jan 2024', href: '#', current: false },
    { name: 'Feb 2024', href: '#', current: false },
    { name: 'Mar 2024', href: '#', current: false },
    { name: 'Apr 2024', href: '#', current: false },
]

</script>
<template>
    <div class="">
        <h2 class="text-4xl ">Departures & Availability</h2>

        <div class="">
            <Disclosure as="nav" class="mt-8" v-slot="{ open }">
                <div class="flex items-center flex-wrap gap-4">
                    <a v-for="item in navigation" :key="item.name" :href="item.href"
                        :class="[item.current ? 'bg-primary-100 text-white' : ' border-base-30 hover:bg-primary-100 hover:text-white text-base-50', 'inline-flex items-center border rounded-lg px-5 py-3 text-sm font-medium']"
                        :aria-current="item.current ? 'page' : undefined">{{ item.name }}</a>
                </div>
            </Disclosure>

            <div class="mt-14 space-y-10" id="jan2024" >
                            <div class="shadow-4 relative px-6 pt-10 pb-6 rounded-2xl" v-for="items in 4">
                    <span
                        class="absolute  -top-2.5 inline-block text-xs font-medium px-3 py-0.5 text-primary-100 rounded-2xl capitalize bg-primary-10">Get
                        Instant Confirmation</span>
                    <span
                        class="absolute  -top-2.5 right-6 inline-block text-sm font-bold  px-3 py-0.5 text-white rounded-2xl capitalize bg-[#FF754C]">$436
                        off</span>
                    <div class="flex md:gap-12 items-center">
                        <div class="flex gap-8">
                            <div class=" pr-14 relative">
                                <div class="space-y-1 ">
                                    <span class="text-base-70 block font-semibold ">Wednesday</span>
                                    <strong class="text-2xl block  ">20 Dec 2023</strong>
                                </div>
                                <span class="text-base-40 absolute top-2/4 -translate-y-2/4 right-0">
                                    <ArrowCircleRightSvg />
                                </span>
                            </div>
                            <div class="  relative">
                                <div class="space-y-1 ">
                                    <span class="text-base-70 block font-semibold ">Tuesday</span>
                                    <strong class="text-2xl block  ">20 Dec 2023</strong>
                                </div>

                            </div>
                        </div>
                        <div class="space-y-1 text-center">
                            <strong class="text-3xl block  ">USD $1459</strong>
                            <span class=" inline-block text-lg  font-semibold relative before:content-[''] before:w-[calc(100%_+_20px)] before:absolute before:h-0.5 before:bg-[#F54D4D] before:left-2/4 before:top-2/4 before:-translate-y-2/4 before:-translate-x-2/4">USD $1895</span>
                        </div>
                        <div class="space-y-1 text-center">
                            <span class="text-base-70 block  font-semibold ">10</span>
                            <span class="block  ">Available</span>
                        </div>
                        <div class="">
                            <Button class="px-6 py-2.5">Book Now</Button>

                        </div>


                    </div>
                </div>
            </div>
            <div class="mt-14 space-y-10" id="feb2024">
                <div class="shadow-4 relative px-6 pt-10 pb-6 rounded-2xl" v-for="items in 4">
                    <span
                        class="absolute  -top-2.5 inline-block text-xs font-medium px-3 py-0.5 text-primary-100 rounded-2xl capitalize bg-primary-10">Get
                        Instant Confirmation</span>
                    <span
                        class="absolute  -top-2.5 right-6 inline-block text-sm font-bold  px-3 py-0.5 text-white rounded-2xl capitalize bg-[#FF754C]">$436
                        off</span>
                    <div class="flex md:gap-12 items-center">
                        <div class="flex gap-8">
                            <div class=" pr-14 relative">
                                <div class="space-y-1 ">
                                    <span class="text-base-70 block font-semibold ">Wednesday</span>
                                    <strong class="text-2xl block  ">20 Dec 2023</strong>
                                </div>
                                <span class="text-base-40 absolute top-2/4 -translate-y-2/4 right-0">
                                    <ArrowCircleRightSvg />
                                </span>
                            </div>
                            <div class="  relative">
                                <div class="space-y-1 ">
                                    <span class="text-base-70 block font-semibold ">Tuesday</span>
                                    <strong class="text-2xl block  ">20 Dec 2023</strong>
                                </div>

                            </div>
                        </div>
                        <div class="space-y-1 text-center">
                            <strong class="text-3xl block  ">USD $1459</strong>
                            <span class=" block text-lg  font-semibold ">USD $1895</span>
                        </div>
                        <div class="space-y-1 text-center">
                            <span class="text-base-70 block  font-semibold ">10</span>
                            <span class="block  ">Available</span>
                        </div>
                        <div class="">
                            <Button class="px-6 py-2.5">Book Now</Button>

                        </div>


                    </div>
                </div>
            </div>
        </div>
        <div class="text-center">
            <Button class="mt-8 py-4  px-10">Show More Upcoming Dates</Button>
            </div>

    </div>
</template>
