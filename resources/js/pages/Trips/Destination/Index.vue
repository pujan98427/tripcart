<script setup lang="ts">
import { onMounted, ref } from "vue";
import axios, { AxiosError, AxiosResponse } from "axios";
import { createToaster } from "@/toast";
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import Header from "@/components/Header.vue";

const toast = createToaster();
const destinations = ref<Array<any>>([]);

onMounted(() => {
    fetchDestinations();
});

const fetchDestinations = (): void => {
    axios
        .get("/api/v1/trip/destinations")
        .then((response: AxiosResponse) => {
            destinations.value = response.data.data.destinations;
        })
        .catch((error: AxiosError) => {
            // @ts-expect-error
            toast.error(error.response.data.message);
            console.log(error);
        });
};

const deleteDestination = (slug: string): void => {
    axios
        .delete(`/api/v1/trip/destinations/${slug}`)
        .then((response: AxiosResponse) => {
            toast.success("Destination deleted successfully");
            fetchDestinations();
        })
        .catch((error: AxiosError) => {
            // @ts-expect-error
            toast.error(error.response.data.message);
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
                        <h1>Destinations</h1>
                        <div class="py-8">
                            <router-link :to="{ name: 'create-destination' }">Add Destination</router-link>

                            <table class="w-full rounded text-sm text-left text-gray-500 border border-dark">
                                <thead class="w-full">
                                <tr class="text-xs text-gray-700 uppercase bg-gray-50">
                                    <th class="px-6 py-3 text-sm text-center border-b border-gray-200 font-medium">Name
                                    </th> <th class="px-6 py-3 text-sm text-center border-b border-gray-200 font-medium">Parent
                                    </th>
                                    <th class="px-6 py-3 text-sm text-center border-b border-gray-200 font-medium">Edit
                                    </th>
                                    <th class="px-6 py-3 text-sm text-center border-b border-gray-200 font-medium">Delete
                                    </th>
                                </tr>
                                </thead>
                                <tbody class="w-full">
                                <template v-for="(destination, index) in destinations" :key="index">
                                    <!-- Parent Destination -->
                                    <tr class="odd:bg-base-150 border-b border-gray-200 odd:rounded-lg last:border-b-0">
                                        <td class="px-6 py-3 text-center">{{ destination.name }}</td>
                                        <td class="px-6 py-3 text-center">None</td>
                                        <td class="px-6 py-3 text-center">
                                            <router-link
                                                :to="{ name: 'update-destination', params: { slug: destination.slug } }">
                                                Edit
                                            </router-link>
                                        </td>
                                        <td class="px-6 py-3 text-center">
                                            <button @click="deleteDestination(destination.slug)">Delete</button>
                                        </td>
                                    </tr>

                                    <!-- Child Destinations -->
                                    <template
                                        v-if="destination.child_destinations && destination.child_destinations.length">
                                        <tr v-for="(child, childIndex) in destination.child_destinations"
                                            :key="childIndex">
                                            <td class="px-6 py-3 text-center">{{ child.name }}</td>
                                            <td class="px-6 py-3 text-center">{{ destination.name }}</td>
                                            <td class="px-6 py-26 text-center">
                                                <router-link
                                                    :to="{ name: 'update-destination', params: { slug: child.slug } }">
                                                    Edit
                                                </router-link>
                                            </td>
                                            <td class="px-6 py-26 text-center">
                                                <button @click="deleteDestination(child.slug)">Delete</button>
                                            </td>
                                        </tr>
                                    </template>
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


