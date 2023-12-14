<script setup lang="ts">
import {onMounted, ref} from "vue";
import axios, {AxiosError, AxiosResponse} from "axios";

const activities = ref([]);

onMounted(() => {
    fetchActivities()
});

const fetchActivities = (): void => {
    axios
        .get('/api/v1/trip/activities')
        .then((response: AxiosResponse) => {
            console.log(response)
            activities.value = response.data.data.activities
        })
        .catch((error: AxiosError) => {
            console.log(error)
        });
}

</script>

<template>
    <div>
        <h1>Activities</h1>
        <div class="grid gap-6 md:grid-cols-3 py-8">

            {{activities}}
            <ul>
                <li  v-for="(activity, index) in activities" :key="index">{{activity.name}}</li>
            </ul>
        </div>
    </div>
</template>

