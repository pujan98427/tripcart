<script setup lang="ts">
import {onMounted, ref} from "vue";
import axios, {AxiosError, AxiosResponse} from "axios";
import {createToaster} from "@/toast";
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import Header from "@/components/Header.vue";

const toast = createToaster();
const trips = ref<Array<any>>([]);

onMounted(() => {
    fetchTripList();
});

const fetchTripList = (): void => {
    axios
        .get("/api/v1/trips")
        .then((response: AxiosResponse) => {
            console.log(response.data)
            trips.value = response.data.data.trips;
        })
        .catch((error: AxiosError) => {
            // @ts-expect-error
            toast.error(error.response.data.message);
        });
};

</script>

<template>
    <Layout>
        <Header/>
        <main class="flex h-full relative">
            <AsideMenu/>
            <section class="pl-8 flex-1 h-full relative p-8 overflow-hidden">
                <div class="max-w-[1200px] ml-auto mr-auto">
                    <div>
                        <h1>Destinations</h1>
                        <div class="py-8">

                            <table class="w-full rounded text-sm text-left text-gray-500 border border-dark">
                                <thead class="w-full">
                                <tr class="text-xs text-gray-700 uppercase bg-gray-50">
                                    <th class="px-6 py-3 text-sm text-center border-b border-gray-200 font-medium">Name
                                    </th>
                                    <th class="px-6 py-3 text-sm text-center border-b border-gray-200 font-medium">Edit
                                    </th>
                                    <th class="px-6 py-3 text-sm text-center border-b border-gray-200 font-medium">Delete
                                    </th>
                                </tr>
                                </thead>
                                <tbody class="w-full">
                                <template v-for="(trip, index) in trips" :key="index">
                                    <tr class="odd:bg-base-150 border-b border-gray-200 odd:rounded-lg last:border-b-0">
                                        <td class="px-6 py-3 text-center">{{ trip.name }}</td>
                                        <td class="px-6 py-3 text-center">
                                            <router-link :to="{name: 'trips-edit', params: {slug: trip.slug}}">Edit</router-link>
                                        </td>
                                        <td class="px-6 py-3 text-center">
                                            <button>Delete</button>
                                        </td>
                                    </tr>

                                </template>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </Layout>
</template>


