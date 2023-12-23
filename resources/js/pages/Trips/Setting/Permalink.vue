<script setup lang="ts">

import { computed, onMounted, ref } from "vue";
import axios, {AxiosError, AxiosResponse} from "axios";
import {createToaster} from "@/toast";
import Layout from "@/layouts/Layout.vue";
import Header from "@/components/Header.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import Input from "@/components/Input.vue";
import Button from "@/components/Button.vue";
import ValidationError from "@/components/ValidationError.vue";

const toast = createToaster();
interface permalinkDataInterface{
    trip: string
    destination: string
    activity: string
}

interface validationErrorInterface{
    trip: Array<string>,
    destination: Array<string>,
    activity: Array<string>,
}

const permalinkData = ref<permalinkDataInterface>({
    trip: '',
    destination:'',
    activity: '',
})

const validationErrors = ref<validationErrorInterface>({
    trip: [],
    destination: [],
    activity: [],
})

onMounted(() => {
    fetchPermalink();
})

const fetchPermalink = ():void => {
    axios.get('/api/v1/get-permalinks')
        .then((response) => {
            permalinkData.value = response.data.data;
        })
        .catch((error) => {
            console.log(error.data);
        })
}

const updatePermalink = ():void => {
    axios
        .put('/api/v1/permalinks', permalinkData.value)
        .then((response: AxiosResponse) => {
            console.log("success");
            permalinkData.value = response.data.data;
            toast.success('Permalink updated successfully'); // toast not showing
        })
        .catch((error: AxiosError) => {
            validationErrors.value = error.response.data.errors;
            toast.error("Error in updating permalink");
        })
}

</script>
<template>
    <Layout>
        <Header />
        <main class="flex h-full relative">
            <AsideMenu />
            <section class="pl-8 flex-1 h-full relative p-8 overflow-hidden">
                <form @submit.prevent="updatePermalink">
                    <div class="max-w-[500px] d-flex flex-column">
                        <label for="trip" class="mt-2">Trip</label>
                        <Input type="text" class="w-full border border-dark mt-2" id="trip" v-model="permalinkData.trip"/>
                        <ValidationError :errors="validationErrors.trip" />
                        <label for="destination" class="mt-2">Destination</label>
                        <Input type="text" class="w-full border border-dark mt-2" id="destination" v-model="permalinkData.destination"/>
                        <ValidationError :errors="validationErrors.destination" />
                        <label for="activity" class="mt-2">Activity</label>
                        <Input type="text" class="w-full border border-dark mt-2" id="activity" v-model="permalinkData.activity"/>
                        <ValidationError :errors="validationErrors.activity" />
                        <Button type="submit" classes="py-[11px] px-6 mt-8">
                           Update Permalink
                        </Button>
                    </div>
                </form>
            </section>
        </main>
    </Layout>
</template>
