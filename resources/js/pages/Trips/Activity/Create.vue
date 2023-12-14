<script setup lang="ts">
import {computed, onMounted, ref} from "vue";
import ValidationError from "@/components/ValidationError.vue";
import axios, {AxiosError, AxiosResponse} from "axios";
import {createToaster} from "@/toast";
import {useRoute, useRouter} from "vue-router";

const toast = createToaster();
const route = useRoute();
const router = useRouter();
const slug = ref(null);
const btnText = ref('Create');

interface formDataInterface {
    name: string
    is_active: boolean
}

interface validationErrorsInterface {
    name: Array<string>,
    is_active: Array<string>
}

const formData = ref<formDataInterface>({
    name: '',
    is_active: true
});

const validationErrors = ref<validationErrorsInterface>({
    name: [],
    is_active: []
});

onMounted(() => {
    slug.value = route.params.slug;
    if (typeof slug.value != 'undefined') {
        btnText.value = 'Update';
        fetchActivity(slug.value);
    }
});

const clickHandler = computed(() => {
    return btnText.value == 'Update' ? updateActivity : createActivity;
});

const fetchActivity = (slug: string): void => {
    axios
        .get(`/api/v1/trip/activities/${slug}`)
        .then((response: AxiosResponse) => {
            console.log(response.data)
            formData.value = response.data.data.activity
        })
        .catch((error: AxiosError) => {
            // @ts-expect-error
            toast.error(error.response.data.message)
            console.log(error)
        });
}

const createActivity = (): void => {
    axios
        .post('/api/v1/trip/activities', formData.value)
        .then((response: AxiosResponse) => {
            toast.success('Activity created successfully');
            router.push({name: 'activity'});
        })
        .catch((error: AxiosError) => {
            if (error.response?.status === 422) {
                // @ts-expect-error
                validationErrors.value = error.response.data.errors;
            }
        });
}

const updateActivity = (): void => {
    axios
        .put(`/api/v1/trip/activities/${slug.value}`, formData.value)
        .then((response: AxiosResponse) => {
            toast.success("Activity updated successfully");
            router.push({name: 'activity'});
        })
        .catch((error: AxiosError) => {
            // @ts-expect-error
            validationErrors.value = error.response.data.errors;
        });
}
</script>

<template>
    <div>
        <h1>Create Activity</h1>
        <form @submit.prevent="createActivity">
            <input type="text" name="name" placeholder="activity name" v-model="formData.name">
            <ValidationError :errors="validationErrors.name"/>
            <br><br>
            <input type="checkbox" name="is_active" value="1" v-model="formData.is_active">
            <ValidationError :errors="validationErrors.is_active"/>
            <br><br>
            <button @click.prevent="clickHandler">{{ btnText }} Activity</button>
        </form>
    </div>
</template>
