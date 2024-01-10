<script setup lang="ts">
import Button from '@/components/Button.vue';
import Heading from '@/components/Header.vue';
import SwitchToggle from '@/components/SwitchToggle.vue';
import Layout from '@/layouts/Layout.vue';
import AsideMenu from '@/layouts/aside/AsideMenu.vue';
import AddSvg from '@/svgs/AddSvg.vue';
import ArrowDownSvg from '@/svgs/ArrowDownSvg.vue';
import DeleteSvg from '@/svgs/DeleteSvg.vue';
import Subdued from '@/components/Subdued.vue';
</script>

<template>
    <layout>
        <heading />
        <main>
            <aside-menu />
            <section class="pl-[298px]">
                <div class="max-w-[1139px] p-8 bg-white ml-auto 2xl:mx-auto">
                   
                    <input type="text" class="text-4xl openInput text-base-100 font-medium p-1 w-full"
                        placeholder="Untitled" autofocus />
                        <subdued>
                        Organize and categorize your listings based on pricing
                        tiers.
                    </subdued>
                    

                    
                    <div class="border-t border-base-20 mb-6 mt-3"></div>
                    <div
                        class="text-left bg-white mt-8 border border-base-20 rounded-lg small-v-scroll max-[1200px]:overflow-x-auto max-[1200px]:overflow-y-hidden">
                        <table class="w-full  rounded-lg">
                            <thead class="w-full">
                                <tr class="rounded-t-2xl bg-base-10">
                                    <th
                                        class="px-6 py-3 border-b border-base-20 text-base-70 text-left font-medium text-xs">


                                        <span class="align-middle inline-flex items-center gap-1">Title
                                            <span class="inline-block">
                                                <ArrowDownSvg />
                                            </span>
                                        </span>
                                    </th>
                                    <th
                                        class="px-6 py-3 border-b max-w-[461px] text-left border-base-20 text-base-70 font-medium text-xs">
                                        Price
                                    </th>

                                    <th
                                        class="px-6 py-3 border-b max-w-[461px] text-left border-gray-200 text-base-70 font-medium text-xs">
                                        Description
                                    </th>


                                    <th class="px-6 py-3 border-b border-gray-200 text-base-70 font-medium text-xs">
                                        Actions
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="w-full">

                                <tr class="odd:bg-base-150 rounded-2xl border-b border-light last:border-b-0">
                                    <td
                                        class="px-6 py-4 tablet-md:min-w-[300px] whitespace-nowrap relative font-medium text-sm text-base-500 text-left align-middle">
                                        <input type="text" class="XtraTitle openInput  text-sm font-medium "
                                            placeholder="Title here" />
                                    </td>

                                    <td class="px-6 py-4 text-sm">
                                        <input type="text" class=" openInput  text-sm font-medium "
                                            placeholder="Cost here" />
                                    </td>

                                    <td class="px-6 py-4 text-sm">
                                        <input type="text" class=" openInput  text-sm font-medium "
                                            placeholder="Description here" />
                                    </td>
                                    <td class="px-6 py-4">
                                        <span
                                            class="inline-block relative hoverElement text-alert-red hover:text-alert-red/90 cursor-pointer">
                                            <DeleteSvg />
                                            <span
                                                class="invisible absolute left-1/2 -translate-x-1/2 py-2 px-3 hoveringElement bg-base-50 text-white text-xs top-[calc(100%_+_20px)] rounded-lg transition-all duration-300">
                                                <span
                                                    class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-50"></span>
                                                Delete
                                            </span>
                                        </span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                </div>
            </section>
        </main>
    </layout>
</template>
