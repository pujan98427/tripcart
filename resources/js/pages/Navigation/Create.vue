<script lang="ts" setup>
import { ref } from "vue";
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import Header from '@/components/Header.vue';
import ArrowDownSvg from "@/svgs/ArrowDownSvg.vue";
import ButtonOutline from "@/components/ButtonOutline.vue";
import AddSvg from "@/svgs/AddSvg.vue";
import ArrowLeftSvg from "@/svgs/ArrowLeftSvg.vue";
import Input from "@/components/Input.vue";
import Button from "@/components/Button.vue";
import DragSvg from "@/svgs/DragSvg.vue";
import EditSvg from "@/svgs/EditSvg.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import DestinationSvg from "@/svgs/DestinationSvg.vue";
import ActivitiesSvg from "@/svgs/ActivitiesSvg.vue";
import TripSvg from "@/svgs/TripSvg.vue";
import CrossSvg from "@/svgs/CrossSvg.vue";
import vSelect from 'vue-select';
import 'vue-select/dist/vue-select.css';


const MenuItem = ref([]);
const toggleMenuEntry = ref(false);
MenuItem.value = [
    {
        label: 'Destinations',
        icon: DestinationSvg,
    },
    {
        label: 'Activities',
        icon: ActivitiesSvg,
    },
    {
        label: 'Trips',
        icon: TripSvg,
    },
  
];
function toggleMenu() {
    toggleMenuEntry.value = !toggleMenuEntry.value;
}
</script>

<template>
    <Layout>
        <Header />
        <main class="">
            <AsideMenu />
            <section class="pl-[298px]">
                <div class="max-w-[1139px] p-8 bg-white ml-auto 2xl:mx-auto">
                    <h2 class="text-3xl">
                        <route-link :to="{ name: 'navigation' }" class="inline-flex items-center gap-4">
                            <ArrowLeftSvg />
                            Main Menu
                        </route-link>
                    </h2>
                    <div class="border-b border-base-20 my-6"></div>
                    <div class="flex flex-col tablet-md:flex-row gap-4">
                        <div class="basis-[200px] inline-flex items-center gap-1.5"><label for="email_address"
                                class="text-sm font-semibold text-base-100">Title</label>
                        </div>
                        <div class="flex-1">
                            <Input type="string" placeholder="Main Menu" class="w-full" />
                        </div>
                    </div>
                    <div class="border-b border-base-20 my-6"></div>
                    <div class="max-w-[860px] ml-auto">
                        <div class="border border-base-20 rounded-lg ">
                            <table class="w-full rounded-lg shadow-1 ">
                                <thead class="w-full">
                                    <tr class="rounded-t-2xl bg-base-10">
                                        <th
                                            class="px-6 py-3 border-b border-base-20 text-base-70 text-left font-medium text-xs">
                                            <span class="align-middle inline-flex items-center gap-1">

                                                Menu Items
                                                <span class="inline-block">
                                                    <ArrowDownSvg />
                                                </span>
                                            </span>
                                        </th>
                                        <th
                                            class="px-6 py-3 border-b max-w-[461px] text-right border-base-20 text-base-70 font-medium text-xs">
                                            Actions
                                        </th>


                                    </tr>
                                </thead>
                                <tbody class="w-full">

                                    <tr class="odd:bg-base-150 rounded-2xl border-b border-light last:border-b-0"
                                        v-for="item in 3">
                                        <td
                                            class="px-6 py-4 whitespace-nowrap relative font-medium text-sm text-base-100 text-left align-middle">
                                            <span class="inline-flex items-center gap-4"><span
                                                    class="inline-block text-base-50 hover:text-primary-100 cursor-pointer">
                                                    <DragSvg />
                                                </span> Home</span>
                                        </td>

                                        <td class="px-6 py-4 whitespace-nowrap text-right">
                                            <span class="space-x-6">
                                                <router-link
                                                    class="inline-block relative group text-base-50 hover:text-primary-100 cursor-pointer"
                                                    to="#">
                                                    <EditSvg />
                                                    <span
                                                        class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block transition-[all_.2s_cubic-bezier(0.5,0,0,1.25),opacity_.15s_ease-out]">
                                                        <span
                                                            class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"></span>
                                                        Edit
                                                    </span>
                                                </router-link>

                                                <span
                                                    class="inline-block relative group text-base-50 hover:text-alert-red cursor-pointer">
                                                    <DeleteSvg />
                                                    <span
                                                        class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block transition-[all_.2s_cubic-bezier(0.5,0,0,1.25),opacity_.15s_ease-out]">
                                                        <span
                                                            class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"></span>
                                                        Delete
                                                    </span>
                                                </span>
                                            </span>
                                        </td>

                                    </tr>

                                </tbody>
                            </table>
                        </div>
                        <ButtonOutline class="py-[7px] px-6 mt-6" @click="toggleMenu">
                            <AddSvg />
                            Add Menu Item
                        </ButtonOutline>

                    </div>
                    <div class="border-b border-base-20 mt-6 mb-8"></div>
                    <Button type="submit" class="px-6 py-2"> Save</Button>
                </div>
                <!-- translate-x-full -->
                <transition name="slide">
                    <div
                        class="pointer-events-none  fixed  inset-y-0 right-0 flex max-w-full z-[99999] transition-all ease-in-out duration-300 translate-x-0 " v-if="toggleMenuEntry">
                        <div class="max-w-[384px] w-screen pointer-events-auto small-scroll mt-[82px] shadow-14 overflow-y-auto">
                            <div class="bg-white pb-9  h-full ">
                                <div
                                    class="flex items-center p-4 justify-between bg-white sticky top-0 border-b border-base-30">
                                    <h3 class=" font-semibold">Edit menu item</h3>
                                    <button class="text-alert-red  hover:text-alert-red/90"
                                        @click="toggleMenuEntry = false">
                                    
                                        <CrossSvg />
                                    </button>
                                </div>
                                <div class="px-4 mt-4">
                                    <label class="font-medium text-sm" for="">Name</label>
                                    <Input class="mt-1.5" type="text" placeholder="Enter Name" />

                                </div>
                                <div class="px-4 mt-6">
                                    <label class="font-medium text-sm" for="">Link</label>
                                    <v-select class="w-full" :options="MenuItem" clearable selectOnTab 
                                        placeholder="Search or paste a link">
                                        <template v-slot:no-options>
                                            <span>{{ option.icon }}</span>
                                        </template>
                                        <template #list-header>
                                            <div
                                                class=" p-3  border-b border-base-20 bg-white sticky top-0 left-0 w-full">
                                                <div class="flex items-center justify-between">
                                                    <button 
                                                    class="text-base-100 group text-sm inline-flex items-center gap-2 font-medium  hover:text-primary-100 ">
                                                    <span class="text-base-50 group-hover:text-primary-100"><ArrowLeftSvg /></span>Back
                                                </button>
                                                <p class="text-base-50 text-sm font-medium">4 results</p>
                                                </div>
                                                
                                            </div>
                                        </template>
                                    </v-select>
                                </div>
                                <div class="fixed bottom-0 w-full">
                                    <div class="border-b border-base-30 mb-4"></div>
                                    <div class="px-4 flex items-center justify-between mb-4">
                                        <Button  class="px-6 py-2"> Save</Button>
                                        <ButtonOutline class="px-6 py-2">Cancel</ButtonOutline>
                                    </div>

                                </div>

                            </div>
                        </div>

                    </div>
                </transition>
            </section>

        </main>
    </Layout>
</template>
<style>
.slide-enter-active,
.slide-leave-active {
  transition: transform 0.3s ease;
}

.slide-enter-from,
.slide-leave-to {
  transform: translateX(100%);
}

.slide-enter-to,
.slide-leave-from {
  transform: translateX(0);
}
</style>