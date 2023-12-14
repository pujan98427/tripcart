<script setup lang="ts">
import {onMounted, ref} from "vue";
import axios, {AxiosError, AxiosResponse} from "axios";
import { createToaster } from "@/toast";

const toast = createToaster();
const activities = ref<Array<any>>([]);

onMounted(() => {
    fetchActivities()
});

const fetchActivities = (): void => {
    axios
        .get('/api/v1/trip/activities')
        .then((response: AxiosResponse) => {
            activities.value = response.data.data.activities
        })
        .catch((error: AxiosError) => {
            toast.error(error.response.data.message)
            console.log(error)
        });
}

const deleteActivity = (slug: string): void => {
    axios
        .delete(`/api/v1/trip/activities/${slug}`)
        .then((response: AxiosResponse) => {
            toast.success('Activity deleted successfully')
            fetchActivities()
        })
        .catch((error: AxiosError) => {
            toast.error(error.response.data.message)
            console.log(error)
        });
}

</script>

<template>
    <div>
        <h1>Activities</h1>
        <div class="grid gap-6 md:grid-cols-3 py-8">

            <router-link
                :to="{ name: 'create-activity' }"
            >
                Add Activity
            </router-link>

            <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                <thead>
                <tr class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                    <th>Name</th>
                    <th>Edit</th>
                    <th>delete</th>
                </tr>
                </thead>
                <tbody>
                <tr v-for="(activity, index) in activities" :key="index">
                    <td>{{ activity.name }}</td>
                    <td>
                        <router-link
                            :to="{ name: 'update-activity', params:{ slug: activity.slug} }"
                        >
                            Edit
                        </router-link>
                    </td>
                    <td>
                        <button @click="deleteActivity(activity.slug)">Delete</button>
                    </td>
                </tr>
                </tbody>
            </table>

        </div>
    </div>
</template>

