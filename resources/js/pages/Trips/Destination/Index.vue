<script setup lang="ts">
import {onMounted, ref} from "vue";
import axios, {AxiosError, AxiosResponse} from "axios";
import {createToaster} from "@/toast";

const toast = createToaster();
const destinations = ref<Array<any>>([]);

onMounted(() => {
    fetchDestinations()
});

const fetchDestinations = (): void => {
    axios
        .get('/api/v1/trip/destinations')
        .then((response: AxiosResponse) => {
            console.log(response.data)
            destinations.value = response.data.data.destinations
        })
        .catch((error: AxiosError) => {
            // @ts-expect-error
            toast.error(error.response.data.message)
            console.log(error)
        });
}

const deleteDestination = (slug: string): void => {
    axios
        .delete(`/api/v1/trip/destinations/${slug}`)
        .then((response: AxiosResponse) => {
            toast.success('Destination deleted successfully')
            fetchDestinations()
        })
        .catch((error: AxiosError) => {
            // @ts-expect-error
            toast.error(error.response.data.message)
        });
}
</script>

<template>
    <div>
        <h1>Destinations</h1>
        <div class="grid gap-6 md:grid-cols-3 py-8">
            <router-link :to="{ name: 'create-destination' }">Add Destination</router-link>

            <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                <thead>
                <tr class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                    <th>Name</th>
                    <th>Edit</th>
                    <th>Delete</th>
                </tr>
                </thead>
                <tbody>
                <template v-for="(destination, index) in destinations" :key="index">
                    <!-- Parent Destination -->
                    <tr>
                        <td>{{ destination.name }}</td>
                        <td>
                            <router-link :to="{ name: 'update-destination', params: { slug: destination.slug } }">
                                Edit
                            </router-link>
                        </td>
                        <td>
                            <button @click="deleteDestination(destination.slug)">Delete</button>
                        </td>
                    </tr>

                    <!-- Child Destinations -->
                    <template v-if="destination.child_destinations && destination.child_destinations.length">
                        <tr v-for="(child, childIndex) in destination.child_destinations" :key="childIndex">
                            <td class="pl-8">{{ child.name }}</td>
                            <td>
                                <router-link :to="{ name: 'update-destination', params: { slug: child.slug } }">
                                    Edit
                                </router-link>
                            </td>
                            <td>
                                <button @click="deleteDestination(child.slug)">Delete</button>
                            </td>
                        </tr>
                    </template>
                </template>
                </tbody>
            </table>
        </div>
    </div>
</template>


