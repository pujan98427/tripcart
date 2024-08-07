<script lang="ts" setup>
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import Header from "@/components/Header.vue";
import ArrowDownSvg from "@/svgs/ArrowDownSvg.vue";
import AddSvg from "@/svgs/AddSvg.vue";
import { onMounted, ref } from "vue";
import { createToaster } from "@/toast";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import {getMenu, deleteMenu} from "@/services/navigation";
import { Navigation } from "@/services/navigation/types.ts";
import EditSvg from "@/svgs/EditSvg.vue";

const navigations = ref<Array<Navigation>>([]);
const toast = createToaster();

onMounted(fetchMenu);

async function fetchMenu() {
    try{
        const response = await getMenu();
        navigations.value = response.data.data;
    }catch (e){
        toast.error("Unable to fetch the navigation menu");
    }
}

async function deleteNavigation(slug){
    try{
        const response = await deleteMenu(slug);
        if (response){
            toast.success("Navigation menu deleted successfully");
            await fetchMenu();
        }
    }catch (e){
        toast.error("Unable to delete navigation menu.");
    }
}

</script>

<template>
    <Layout>
        <Header />
            <AsideMenu />
            <main class="pl-[282px] bg-white min-h-full overflow-hidden">
            <section class="max-w-[1139px] p-8 bg-white mx-auto">
              
                    <h2 class="text-3xl">Navigation</h2>
                    <div class="border-t border-base-30 my-6 mx-[calc(50%_-_50vw)] w-screen "></div>
                    <div class="flex gap-8">
                        <div class="basis-[325px]">
                            <h3 class="text-lg">Menus</h3>
                            <p class="mt-2 text-sm">
                                Menus, or link lists, help your customers
                                navigate around your travel website.The navigation menu supports up to 3 menu items.
                            </p>
                        </div>
                        <div class="flex-1">
                            <div class="border border-base-20 rounded-lg">
                                <table class="w-full rounded-lg shadow-1">
                                    <thead class="w-full">
                                        <tr class="rounded-t-2xl bg-base-10">
                                            <th
                                                class="px-6 py-3 border-b border-base-20 text-base-70 text-left font-medium text-sm"
                                            >
                                                <span
                                                    class="align-middle "
                                                    >Title
                                                  
                                                </span>
                                            </th>
                                         
                                            <th
                                                class="px-6 py-3 border-b max-w-[461px] text-center border-base-20 text-base-70 font-medium text-sm"
                                            >
                                                Action
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody class="w-full">
                                        <transition-group
                                            name="slide-up"
                                            appear
                                        >
                                            <tr
                                                v-if="navigations.length"
                                                class="odd:bg-base-150 rounded-2xl border-b border-base-20 last:border-b-0"
                                                v-for="(
                                                    navigation, index
                                                ) in navigations"
                                                :key="index"
                                            >
                                                <td
                                                    class="px-6 py-4 tablet-md:min-w-[300px] whitespace-nowrap relative   text-base-100 text-left align-middle"
                                                >
                                                    <router-link
                                                        :to="{
                                                            name: 'navigation-update',
                                                            params: {
                                                                slug: navigation.slug,
                                                            },
                                                        }"
                                                        class="underline-offset-4  font-medium hover:underline-offset-[6px] underline text-primary-100 hover:text-primary-100/90"
                                                    >
                                                        {{ navigation.name }}
                                                    </router-link>
                                                </td>

                                            
                                                <td
                                                    class="px-6 py-4 text-sm  space-x-4 w-[120px] text-center"
                                                >
                                                <router-link
                                                        :to="{
                                                            name: 'navigation-update',
                                                            params: {
                                                                slug: navigation.slug,
                                                            },
                                                        }"
                                                        class="inline-block relative group text-base-50 hover:text-primary-100 cursor-pointer"
                                                     
                                                    >
                                                        <EditSvg />
                                                        <span
                                                            class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block transition-[all_.2s_cubic-bezier(0.5,0,0,1.25),opacity_.15s_ease-out]"
                                                        >
                                                            <span
                                                                class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"
                                                            ></span>
                                                            Edit
                                                        </span>
                                                    </router-link>
                                                    <span
                                                        class="inline-block relative group text-alert-red hover:text-alert-red/90 cursor-pointer"
                                                        @click="
                                                            deleteNavigation(
                                                                navigation.slug,
                                                            )
                                                        "
                                                    >
                                                        <DeleteSvg />
                                                        <span
                                                            class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block transition-[all_.2s_cubic-bezier(0.5,0,0,1.25),opacity_.15s_ease-out]"
                                                        >
                                                            <span
                                                                class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"
                                                            ></span>
                                                            Delete
                                                        </span>
                                                    </span>
                                                  
                                                </td>
                                            </tr>

                                            <tr
                                                v-else
                                                class="bg-base-150 rounded-2xl border-base-20 border-b-0"
                                            >
                                                <td
                                                    class="px-6 py-4 text-sm text-center"
                                                    colspan="3"
                                                >
                                                    Add menus to view them.
                                                </td>
                                            </tr>
                                        </transition-group>
                                    </tbody>
                                </table>
                            </div>
                            <router-link
                                :to="{ name: 'navigation-create' }"
                                class="py-[7px] px-6 mt-4 group relative overflow-hidden inline-flex shadow-1 items-center gap-2 rounded border text-base-70 border-base-30 font-medium transition-all hover:bg-primary-100 hover:text-white hover:border-primary-100"
                            >
                                <AddSvg />
                                Add Menu
                            </router-link>
                        </div>
                    </div>
               
            </section>
        </main>
    </Layout>
</template>
