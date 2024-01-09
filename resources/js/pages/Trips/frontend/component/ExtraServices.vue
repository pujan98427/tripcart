<script setup >
import { ref } from 'vue';
import ArrowDownSvg from '@/svgs/ArrowDownSvg.vue'
import DeleteSvg from '@/svgs/DeleteSvg.vue'
import EditSvg from '@/svgs/EditSvg.vue'
import vSelect from 'vue-select';
import 'vue-select/dist/vue-select.css';
import Button from '@/components/Button.vue'
import ChevronDownSvg from '@/svgs/ChevronDownSvg.vue';

const chooseXtraServices = ref([
    {
        label: 'Service Name 1',
    },
    {
        label: 'Service Name 2',
    },
    {
        label: 'Service Name 3',
    },
]);
</script>
<template>
    <div class=" ">
        <h2 class="text-xl text-base-90 mb-4">Extra Services</h2>
        <div class="border-b border-base-20 mb-6"></div>

        <v-select class="w-full max-w-[448px]" :options="chooseXtraServices" clearable selectOnTab
            placeholder="Choose Services">
        </v-select>
        <div
            class="text-left mt-8 border border-base-20 rounded-lg small-v-scroll max-[1200px]:overflow-x-auto max-[1200px]:overflow-y-hidden">
            <table class="w-full rounded-lg">
                <thead class="w-full">
                    <tr class="rounded-t-2xl bg-base-10">
                        <th class="px-6 py-3 border-b border-base-20 text-left text-base-70 font-medium text-xs">
                            <span class="align-middle inline-flex items-center gap-1 cursor-pointer">Name
                                <span class="inline-block transition-all rotate-0">
                                    <ArrowDownSvg />
                                </span>
                            </span>
                        </th>

                        <th class="px-6 py-3 border-b border-base-20 w-24 text-base-70 font-medium text-xs text-right">
                            Action
                        </th>
                    </tr>
                </thead>
                <tbody class="w-full">
                    <tr class="border-b border-light last:border-b-0">
                        <td class="px-6 py-4 font-medium text-sm text-base-500 text-left align-middle xl:w-[50%]">
                            <p> Airport Pickup
                                <span
                                    class="ml-4 inline-block text-base-50 group-hover:text-primary-100">
                                    <ChevronDownSvg />
                                </span>
                            </p>
                            <p class="mt-3 space-y-3 ml-3">
                                <span class="block text-base-70">Airport Pickup in Taxi ― $50.00</span>
                                <span class="block text-base-70">Airport Pickup in Private Car ― $100.00</span>
                            </p>
                        </td>

                        <td class="px-6 py-4 whitespace-nowrap text-right">
                            <span class="space-x-6">
                                <router-link to="#"
                                    class="inline-block relative hoverElement text-base-50 hover:text-primary-100 cursor-pointer">
                                    <EditSvg />
                                    <span
                                        class="invisible absolute left-1/2 -translate-x-1/2 py-2 px-3 hoveringElement bg-base-50 text-white text-xs top-[calc(100%_+_20px)] rounded-lg transition-all duration-300">
                                        <span
                                            class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-50"></span>
                                        Edit
                                    </span>
                                </router-link>

                                <span
                                    class="inline-block relative hoverElement text-base-50 hover:text-primary-100 cursor-pointer">
                                    <DeleteSvg />
                                    <span
                                        class="invisible absolute left-1/2 -translate-x-1/2 py-2 px-3 hoveringElement bg-base-50 text-white text-xs top-[calc(100%_+_20px)] rounded-lg transition-all duration-300">
                                        <span
                                            class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-50"></span>
                                        Delete
                                    </span>
                                </span>
                            </span>
                        </td>
                    </tr>

                </tbody>
            </table>
        </div>
        <div class="border-t border-base-20 my-6"></div>
        <Button classes="py-[7px] px-6">Save</Button>

    </div>
</template>

