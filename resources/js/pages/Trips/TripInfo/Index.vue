<script setup lang="ts">
import Header from '@/components/Header.vue';
import Layout from '@/layouts/Layout.vue';
import AsideMenu from '@/layouts/aside/AsideMenu.vue';
import { createToaster } from '@/toast';
import axios, { AxiosError, AxiosResponse } from 'axios';
import { onMounted, ref } from 'vue';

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
                            <table
                                class="w-full rounded text-sm text-left text-gray-500 border border-dark"
                            >
                                <thead class="w-full">
                                    <tr
                                        class="text-xs text-gray-700 uppercase bg-gray-50"
                                    >
                                        <th
                                            class="px-6 py-3 text-sm text-center border-b border-gray-200 font-medium"
                                        >
                                            Name
                                        </th>
                                        <th
                                            class="px-6 py-3 text-sm text-center border-b border-gray-200 font-medium"
                                        >
                                            Edit
                                        </th>
                                        <th
                                            class="px-6 py-3 text-sm text-center border-b border-gray-200 font-medium"
                                        >
                                            delete
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="w-full">
                                    <tr
                                        v-for="(activity, index) in activities"
                                        :key="index"
                                        class="odd:bg-base-150 border-b border-gray-200 odd:rounded-lg last:border-b-0"
                                    >
                                        <td class="px-6 py-3 text-center">
                                            {{ activity.name }}
                                        </td>
                                        <td class="px-6 py-3 text-center">
                                            <router-link
                                                :to="{
                                                    name: 'update-activity',
                                                    params: {
                                                        slug: activity.slug,
                                                    },
                                                }"
                                            >
                                                Edit
                                            </router-link>
                                        </td>
                                        <td class="px-6 py-3 text-center">
                                            <button
                                                @click="
                                                    deleteActivity(
                                                        activity.slug,
                                                    )
                                                "
                                            >
                                                Delete
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </Layout>
</template>
