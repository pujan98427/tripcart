<script setup lang="ts">
import Header from '@/components/Header.vue';
import Layout from '@/layouts/Layout.vue';
import AsideMenu from '@/layouts/aside/AsideMenu.vue';
import { createToaster } from '@/toast';
import axios, { AxiosError, AxiosResponse } from 'axios';
import { onMounted, ref } from 'vue';
import Input from '@/components/Input.vue';
import EditSvg from '@/svgs/EditSvg.vue';
import DeleteSvg from '@/svgs/DeleteSvg.vue';
import IconList from "@/components/IconList.vue";

const toast = createToaster();
const tripinfos = ref<Array<any>>([]);

onMounted(() => {
    fetchTripInfos();
});

const fetchTripInfos = (): void => {
    axios
        .get('/api/v1/trip/trip-infos')
        .then((response: AxiosResponse) => {
            tripinfos.value = response.data.data.tripinfos;
        })
        .catch((error: AxiosError) => {
            toast.error(error.response.data.message);
            console.log(error.response);
        });
};

const deleteActivity = (slug: string): void => {
    axios
        .delete(`/api/v1/trip/trip-infos/${slug}`)
        .then((response: AxiosResponse) => {
            toast.success('Trip Info deleted successfully');
            fetchTripInfos();
        })
        .catch((error: AxiosError) => {
            toast.error(error.response.data.message);
            console.log(error);
        });
};
</script>

<template>
    <Layout>
        <Header />
        <main class="flex h-full relative">
            <AsideMenu />
            <section class="pl-8 flex-1 h-full relative p-8 overflow-hidden">
                <div class="max-w-[1200px] ml-auto mr-auto">
                    <div>
                        <h1>Trip Info</h1>
                        <div class="py-8">
                            <table class="w-full rounded text-sm text-left text-gray-500 border border-dark">
                                <thead class="w-full">
                                    <tr class="text-xs text-gray-700 uppercase bg-gray-50">
                                        <th class="px-6 py-3 text-sm text-center border-b border-gray-200 font-medium">
                                            FIELD NAME

                                        </th>
                                        <th class="px-6 py-3 text-sm text-center border-b border-gray-200 font-medium">
                                            FIELD ICON

                                        </th>
                                        <th class="px-6 py-3 text-sm text-center border-b border-gray-200 font-medium">
                                            FIELD TYPE

                                        </th>
                                        <th class="px-6 py-3 text-sm text-center border-b border-gray-200 font-medium">
                                            FIELD PLACEHOLDER


                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="w-full">
                                    <tr v-for="(activity, index) in activities" :key="index"
                                        class="odd:bg-base-150 border-b border-gray-200 odd:rounded-lg last:border-b-0">
                                        <td class="px-6 py-3 text-center">
                                            {{ activity.name }}
                                        </td>
                                        <td class="px-6 py-3 text-center">
                                            <router-link :to="{
                                                name: 'update-activity',
                                                params: {
                                                    slug: activity.slug,
                                                },
                                            }">
                                                Edit
                                            </router-link>
                                        </td>
                                        <td class="px-6 py-3 text-center">
                                            <button @click="
                                                deleteActivity(
                                                    activity.slug,
                                                )
                                                ">
                                                Delete
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                            <div
                                class="text-left bg-white mt-8 rounded-lg small-v-scroll max-[1200px]:overflow-x-auto max-[1200px]:overflow-y-hidden">

                                <table class="w-full rounded-lg">
                                    <thead class="w-full">
                                        <tr class="rounded-t-2xl bg-gray-25">
                                            
                                            <th
                                                class="px-6 py-3 rounded-t-2xl border-b  text-left border-gray-200 text-base-70 font-normal text-xs ">
                                                Title
                                            </th>
                                            <th
                                                class="px-6 py-3 rounded-t-2xl border-b  text-left border-gray-200 text-base-70 font-normal text-xs ">
                                                Icon
                                            </th>

                                            <th
                                                class="px-6 py-3 border-b rounded-t-2xl border-gray-200 text-base-70 font-normal text-xs text-center">
                                                Action
                                            </th>
                                            
                                        </tr>
                                    </thead>
                                    <tbody class="w-full">
                                        <template v-for="items in 10">
                                            <tr class="odd:bg-base-150 rounded-2xl border-b border-light last:border-b-0">
                                                <td
                                                    class="px-6 py-4  relative font-medium text-sm text-base-500 text-left align-middle">
                                                        Trip Info title
                                                    
                                                </td>

                                                <td class="px-6 py-4 text-sm   ">
                                                   <IconList />
                                                </td>

                                             
                                                <td class="px-6 py-4 text-center whitespace-nowrap">
                                                    <span class="space-x-6">
                                                        <router-link
                                                            class="inline-block relative hoverElement text-base-50 hover:text-primary-100 cursor-pointer"
                                                            :to="{ name: 'dashboard' }"
                                                            >
                                                            <EditSvg />
                                                            <span
                                                                class="invisible absolute left-1/2 -translate-x-1/2 py-2 px-3 hoveringElement bg-base-50 text-white text-xs top-[calc(100%_+_20px)] rounded-lg transition-all duration-300">
                                                                <span
                                                                    class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-50"></span>
                                                                Edit
                                                            </span>
                                                        </router-link>

                                                        <span
                                                            class="inline-block relative hoverElement text-base-50 hover:text-primary-100 cursor-pointer"
                                                           >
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
                                     
                                        </template>

                                    </tbody>
                                </table>
                            </div>


                        </div>
                    </div>
                </div>
            </section>
        </main>
    </Layout>
</template>
