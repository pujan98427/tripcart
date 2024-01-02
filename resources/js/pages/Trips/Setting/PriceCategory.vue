<script setup lang="ts">
import Layout from '@/layouts/Layout.vue';
import Heading from '@/components/Header.vue';
import AsideMenu from '@/layouts/aside/AsideMenu.vue';
import Subdued from '@/components/Subdued.vue';
import ButtonOutline from '@/components/ButtonOutline.vue';
import Button from '@/components/Button.vue';
import DeleteSvg from '@/svgs/DeleteSvg.vue';
import ArrowDownSvg from '@/svgs/ArrowDownSvg.vue';
import SwitchToggle from '@/components/SwitchToggle.vue';
import StarSvg from '@/svgs/StarSvg.vue';
import FilledStar from '@/components/FilledStar.vue';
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
                    <h2 class="text-2xl text-base-90">Price Category</h2>
                    <subdued>
                        Organize and categorize your listings based on pricing
                        tiers.
                    </subdued>
                    <div class="border-t border-base-20 my-6"></div>
                    <div
                        class="text-left mt-8 border border-gray-200 rounded-lg small-v-scroll max-[1200px]:overflow-x-auto max-[1200px]:overflow-y-hidden"
                    >
                        <table
                            class="w-full rounded-lg border-collapse table-fixed"
                        >
                            <thead class="w-full">
                                <tr class="rounded-t-2xl bg-gray-25">
                                    <th
                                        class="px-6 py-3 rounded-t-2xl border-b text-left border-gray-200 text-base-70 font-medium text-xs"
                                    >
                                        <span
                                            class="align-middle inline-flex items-center gap-1"
                                            >Destinations
                                            <span class="inline-block">
                                                <ArrowDownSvg />
                                            </span>
                                        </span>
                                    </th>
                                    <th
                                        class="px-6 py-3 border-b rounded-t-2xl border-gray-200 w-24 text-base-70 font-medium text-xs text-center"
                                    >
                                        Action
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="w-full">
                                <tr
                                    class="odd:bg-base-150 rounded-2xl border-b border-light last:border-b-0"
                                >
                                    <td
                                        class="px-6 py-4 max-w-[208px] font-medium text-sm text-base-500 text-left align-middle"
                                    >
                                        <span class="flex items-center"
                                            >Adult -
                                            <star-svg />
                                            <filled-star />
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-center w-16">
                                        <switch-toggle />
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <button-outline
                        classes="py-[11px] gap-2 inline-flex  px-6  mt-6 text-sm"
                    >
                        + Add Price Category
                    </button-outline>
                    <div class="border-t border-base-20 my-6"></div>
                    <Button classes="py-[7px] px-6">Save</Button>
                </div>
            </section>
        </main>
    </layout>
</template>
