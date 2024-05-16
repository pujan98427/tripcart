<script lang="ts" setup>
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import Header from "@/components/Header.vue";
import ArrowDownSvg from "@/svgs/ArrowDownSvg.vue";
import AddSvg from "@/svgs/AddSvg.vue";
import { onMounted, ref } from "vue";
import axios, { AxiosError, AxiosResponse } from "axios";
import { createToaster } from "@/toast";
import EditSvg from "@/svgs/EditSvg.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";

interface NavigationInterface {
    slug: string;
    name: string;
    links: string;
}

const navigations = ref<Array<NavigationInterface>>([]);
const toast = createToaster();

function fetchMenu(): void {
    axios
        .get("/api/v1/navigations")
        .then((response: AxiosResponse) => {
            navigations.value = response.data.data;
        })
        .catch((error: AxiosError) => {
            toast.error("Unable to fetch the navigation menu");
        });
}

onMounted(fetchMenu);

function deleteNavigation(slug: string | number): void {
    axios
        .delete(`/api/v1/navigations/${slug}`)
        .then(() => {
            toast.success("Navigation menu deleted successfully");
            fetchMenu();
        })
        .catch(() => {
            toast.error("Unable to delete navigation menu.");
        });
}
</script>

<template>
    <Layout>
        <Header />
        <main class="">
            <AsideMenu />
            <section class="pl-[298px]">
                <div class="max-w-[1139px] p-8 bg-white ml-auto 2xl:mx-auto">
                    <h2 class="text-3xl">Navigation</h2>
                    <div class="border-b border-base-20 my-6"></div>
                    <div class="flex gap-8">
                        <div class="basis-[325px]">
                            <h3 class="text-lg">Menus</h3>
                            <p class="mt-2">
                                Menus, or link lists, help your customers
                                navigate around your travel website.
                            </p>
                        </div>
                        <div class="flex-1">
                            <div class="border border-base-20 rounded-lg">
                                <table class="w-full rounded-lg shadow-1">
                                    <thead class="w-full">
                                        <tr class="rounded-t-2xl bg-base-10">
                                            <th
                                                class="px-6 py-3 border-b border-base-20 text-base-70 text-left font-medium text-xs"
                                            >
                                                <span
                                                    class="align-middle inline-flex items-center gap-1"
                                                    >Title
                                                    <span class="inline-block">
                                                        <ArrowDownSvg />
                                                    </span>
                                                </span>
                                            </th>
                                            <th
                                                class="px-6 py-3 border-b max-w-[461px] text-left border-base-20 text-base-70 font-medium text-xs"
                                            >
                                                Menu items
                                            </th>
                                            <th
                                                class="px-6 py-3 border-b max-w-[461px] text-right border-base-20 text-base-70 font-medium text-xs"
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
                                                class="odd:bg-base-150 rounded-2xl border-b border-light last:border-b-0"
                                                v-for="(
                                                    navigation, index
                                                ) in navigations"
                                                :key="index"
                                            >
                                                <td
                                                    class="px-6 py-4 tablet-md:min-w-[300px] whitespace-nowrap relative font-medium text-sm text-base-100 text-left align-middle"
                                                >
                                                    <router-link
                                                        :to="{
                                                            name: 'navigation-update',
                                                            params: {
                                                                slug: navigation.slug,
                                                            },
                                                        }"
                                                        class="underline-offset-4 text-sm font-normal hover:underline-offset-[6px] underline text-primary-100 hover:text-primary-100/90"
                                                    >
                                                        {{ navigation.name }}
                                                    </router-link>
                                                </td>

                                                <td class="px-6 py-4 text-sm">
                                                    <span>{{
                                                        navigation.links
                                                    }}</span>
                                                </td>
                                                <td
                                                    class="px-6 py-4 text-sm text-right"
                                                >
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
                                                class="bg-base-150 rounded-2xl border-light border-b-0"
                                            >
                                                <td
                                                    class="px-6 py-4 text-sm text-center"
                                                    colspan="2"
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
                </div>
            </section>
        </main>
    </Layout>
</template>
