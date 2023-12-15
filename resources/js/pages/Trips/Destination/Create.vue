<script setup lang="ts">
import {onMounted, ref} from "vue";
import ValidationError from "@/components/ValidationError.vue";
import axios, {AxiosError, AxiosResponse} from "axios";
import {createToaster} from "@/toast";
import {useRoute, useRouter} from "vue-router";

const toast = createToaster();
const route = useRoute();
const router = useRouter();
const parentDestinations = ref<Array<any>>([]);

interface formDataInterface {
    name: string
    is_active: boolean
    parent_id: number | null
}

interface validationErrorsInterface {
    name: Array<string>,
    is_active: Array<string>
}

const formData = ref<formDataInterface>({
    name: '',
    is_active: true,
    parent_id: null
});

const validationErrors = ref<validationErrorsInterface>({
    name: [],
    is_active: []
});

onMounted(() => {
    fetchParentDestinations();
});

const fetchParentDestinations = () => {
    axios
        .get('/api/v1/trip/get-parent-destinations')
        .then((response: AxiosResponse) => {
            parentDestinations.value = response.data.data.destinations
        })
        .catch((error: AxiosError) => {
            // @ts-expect-error
            toast.error(error.response.data.message)
        });
}
const createDestination = (): void => {
    axios
        .post('/api/v1/trip/destinations', formData.value)
        .then((response: AxiosResponse) => {
            toast.success("Destination created successfully");
            router.push({name: 'destination'});
        })
        .catch((error: AxiosError) => {
            // @ts-expect-error
            validationErrors.value = error.response.data.errors
        });
}
</script>

<template>
    // :selected="filters.wheel_slug === wheel.slug"
    <div>
        <h1>Create Destination</h1>
        <form @submit.prevent="createDestination">
            <select name="name" id="name" v-model="formData.parent_id">
                <option value="" disabled>__Select Parent Destination__</option>
                <option :value="destination.id" v-for="(destination,index) in parentDestinations" :key="index">{{destination.name}}</option>
            </select>

            <input type="text" name="name" placeholder="activity name" v-model="formData.name">
            <ValidationError :errors="validationErrors.name"/>
            <br><br>
            <input type="checkbox" name="is_active" value="1" v-model="formData.is_active">
            <ValidationError :errors="validationErrors.is_active"/>
            <br><br>
            <button type="submit">Create Activity</button>
        </form>
    </div>
</template>

