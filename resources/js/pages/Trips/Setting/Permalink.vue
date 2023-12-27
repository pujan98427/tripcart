<script setup lang="ts">

import { computed, onMounted, ref } from "vue";
import axios, { AxiosError, AxiosResponse } from "axios";
import { createToaster } from "@/toast";
import Layout from "@/layouts/Layout.vue";
import Header from "@/components/Header.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import Input from "@/components/Input.vue";
import Button from "@/components/Button.vue";
import HelpToolSvg from '@/svgs/HelpToolSvg.vue';
import ValidationError from "@/components/ValidationError.vue";

const toast = createToaster();
interface permalinkDataInterface {
    trip: string
    destination: string
    activity: string
}

interface validationErrorInterface {
    trip: Array<string>,
    destination: Array<string>,
    activity: Array<string>,
}

const permalinkData = ref<permalinkDataInterface>({
    trip: '',
    destination: '',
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

const fetchPermalink = (): void => {
    axios.get('/api/v1/get-permalinks')
        .then((response) => {
            permalinkData.value = response.data.data;
        })
        .catch((error) => {
            console.log(error.data);
        })
}

const updatePermalink = (): void => {
    axios
        .put('/api/v1/permalinks', permalinkData.value)
        .then((response: AxiosResponse) => {
            toast.success("Permalink updated successfully");
        })
        .catch((error: AxiosError) => {
            validationErrors.value = error.response.data.errors;
            toast.error("Error while updating permalink");
        })
}

</script>
<template>
    <Layout>
        <main class="flex h-full relative">
            <AsideMenu />
            <div class="flex-1 h-full">
                <Header class="border-l border-[#f4f4f4] justify-end" />
                <section class="p-8 max-w-[1200px] mx-auto">
                    <div class="text-left bg-white p-6    rounded-lg ">
                        <h1 class="inline-flex items-center gap-2">Permalink
                                </h1>
                        <form @submit.prevent="updatePermalink" class="space-y-6 mt-8 ">

                            <!-- field  -->
                            <div class="flex flex-col tablet-md:flex-row gap-4">
                                <div class="basis-[165px] inline-flex items-center gap-1.5">
                                    <label for="email_address" class="text-sm font-semibold text-base-500">
                                        Trip</label>
                                    <span class="inline-block text-base-50">
                                        <HelpToolSvg />
                                    </span>
                                </div>
                                <div class="flex-1">
                                    <Input type="url" placeholder="Paste your link here..." v-model="permalinkData.trip"
                                        class="w-full" />
                                    <ValidationError :errors="validationErrors.trip" />
                                </div>
                            </div>
                            <!-- field  -->
                            <div class="flex flex-col tablet-md:flex-row gap-4">
                                <div class="basis-[165px] inline-flex items-center gap-1.5">
                                    <label for="email_address" class="text-sm font-semibold text-base-500">
                                        Destination</label>
                                    <span class="inline-block text-base-50">
                                        <HelpToolSvg />
                                    </span>
                                </div>
                                <div class="flex-1">
                                    <Input type="url" placeholder="Paste your link here..."
                                        v-model="permalinkData.destination" class="w-full" />
                                    <ValidationError :errors="validationErrors.destination" />
                                </div>
                            </div>
                            <!-- field  -->
                            <div class="flex flex-col tablet-md:flex-row gap-4">
                                <div class="basis-[165px] inline-flex items-center gap-1.5">
                                    <label for="email_address" class="text-sm font-semibold text-base-500">
                                        Activity</label>
                                    <span class="inline-block text-base-50">
                                        <HelpToolSvg />
                                    </span>
                                </div>
                                <div class="flex-1">
                                    <Input type="url" placeholder="Paste your link here..." v-model="permalinkData.activity"
                                        class="w-full" />
                                    <ValidationError :errors="validationErrors.activity" />
                                </div>
                            </div>


                            <div class="">

                                <Button type="submit" classes="py-[11px] px-6 ">
                                    Update Permalink
                                </Button>
                            </div>
                        </form>
                    </div>

                </section>
            </div>

        </main>
    </Layout>
</template>
