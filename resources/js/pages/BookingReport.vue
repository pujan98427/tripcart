<script setup>
import Editor from '@/components/Editor.vue';
import Header from '@/components/Header.vue';
import ArrowDownSvg from '@/svgs/ArrowDownSvg.vue';
import SearchField from '@/components/SearchField.vue';
import Layout from '@/layouts/Layout.vue';
import AsideMenu from '@/layouts/aside/AsideMenu.vue';
import { ref } from 'vue';
const is_active = ref(true);
</script>

<template>
    <Layout>
        <Header />
        <main class="flex h-full relative">
            <AsideMenu />
            <section class="pl-[298px] flex-1 h-full  relative overflow-hidden">
                <div class="max-w-[1139px] p-8 bg-white ml-auto 2xl:mx-auto">
                    <div class="flex justify-between items-center  mb-6">
                        <h1 class="text-3xl">Booking Reports</h1>
                        <SearchField class="max-w-[320px]" />
                    </div>
                    <div class="mt-8 border border-base-20 rounded-lg small-v-scroll max-[1200px]:overflow-x-auto max-[1200px]:overflow-y-hidden">
                        <table class="w-full rounded-lg  ">
                            <thead class="w-full">
                                <tr class="rounded-t-2xl bg-base-10 border-b border-base-20">
                                    <th
                                        class="px-6 py-3 w-[140px] flex items-center gap-3  text-base-70 text-left font-medium text-xs">
    
                                        <span class="align-middle inline-flex items-center gap-1">Booking ID
    
                                            <span class="inline-block transition-all">
                                                <ArrowDownSvg />
                                            </span>
                                        </span>
                                    </th>
                                    <th
                                        class="px-6 py-3 border-b  whitespace-nowrap text-left  text-base-70 font-medium text-xs">
                                        Lead Traveller Name
                                    </th>
    
                                    <th
                                        class="px-6 py-3 border-b  whitespace-nowrap text-left  text-base-70 font-medium text-xs">
                                        Trip Name
                                    </th>
    
                                    <th class="px-6 py-3   text-base-70 font-medium text-xs text-center">
                                        Travellers
                                    </th>
                                    <th class="px-6 py-3  text-base-70 font-medium text-xs">
                                        Amount
                                    </th>
                                    <th class="px-6 py-3  text-base-70 font-medium text-xs">
                                        Remaining
                                    </th>
                                    <th class="px-6 py-3  text-base-70 font-medium text-xs">
                                        Date
                                    </th>
                                    <th class="px-6 py-3  text-base-70 font-medium text-xs">
                                        Status
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="w-full">
                                <template v-for="items in 4">
                                    <tr class="odd:bg-base-150 rounded-2xl border-b border-light last:border-b-0">
                                        <td
                                            class="px-6 py-4   relative font-medium text-sm text-base-100 text-left align-middle">
                                            <span class="align-middle text-primary-100 inline-block overflow-hidden">
                                                #12345
                                            </span>
                                        </td>
    
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                                            Dominic Reynolds
                                        </td>
    
                                        <td class="px-6 py-4 text-sm">
                                            <span class="line-clamp-1">
                                                Everest Base Camp...
                                            </span>
                                        </td>
    
    
                                        <td class="px-6 py-4 text-sm text-center tablet-md:min-w-[200px]">
                                            08
                                        </td>
                                        <td class="px-6 py-4 text-center whitespace-nowrap">
                                            $500
                                        </td>
                                        <td class="px-6 py-4 text-center whitespace-nowrap">
                                            $200
                                        </td>
                                        <td class="px-6 py-4 text-sm  whitespace-nowrap">
                                            
                                                27 Mar 2024
                                            
                                        </td>
                                        <td class="px-6 py-4 text-center text-sm">
                                            <span class="inline-block text-xs font-medium px-3 py-0.5 rounded-2xl capitalize"
                                                :class="is_active == true
                                                        ? 'text-alert-green bg-[#E6F5EE]'
                                                        : 'text-[#F79009] bg-[#FFF6EB]'
                                                    ">
                                                {{
                                                    is_active == true
                                                    ? 'Booked '
                                                    : 'Pending '
                                                }}
                                            </span>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>

                    </div>
                </div>
            </section>

        </main>
    </Layout>
</template>
