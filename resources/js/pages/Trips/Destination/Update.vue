<script setup lang="ts">
import {onMounted, ref} from "vue";
import ValidationError from "@/components/ValidationError.vue";
import axios, {AxiosError, AxiosResponse} from "axios";
import {createToaster} from "@/toast";
import {useRoute, useRouter} from "vue-router";
import HelpToolSvg from "@/svgs/HelpToolSvg.vue";
import {Switch} from "@headlessui/vue";
import Button from "@/components/Button.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import Layout from "@/layouts/Layout.vue";
import Header from "@/components/Header.vue";
import Input from '@/components/Input.vue';
import "vue-select/dist/vue-select.css";
import vSelect from 'vue-select'

const toast = createToaster();
const route = useRoute();
const router = useRouter();
const routeSlug = ref(null);
const parentDestinations = ref<Array<any>>([]);
const permalinkData = ref<Array<any>>([]);

interface FormDataInterface {
    name: string
    slug: string
    is_active: boolean | number
    parent_id: string | null
    description: string
}

interface ValidationErrorsInterface {
    name: Array<string>,
    is_active: Array<string>,
    slug: Array<string>,
    description: Array<string>,
}

const formData = ref<FormDataInterface>({
    name: '',
    slug: '',
    is_active: 0,
    parent_id: null,
    description: '',
});

const validationErrors = ref<ValidationErrorsInterface>({
    name: [],
    is_active: [],
    slug: [],
    description: [],
});

onMounted(() => {
    routeSlug.value = route.params.slug
    fetchParentDestinations();
    fetchSingleDestination();
    fetchPermalink();
});

const fetchParentDestinations = () => {
    axios
        .get('/api/v1/trip/get-parent-destinations')
        .then((response: AxiosResponse) => {
            parentDestinations.value = response.data.data.destinations.map((_destination) => _destination.name)
        })
        .catch((error: AxiosError) => {
            // @ts-expect-error
            toast.error(error.response.data.message)
        });
}

const fetchSingleDestination = () => {
    axios
        .get(`/api/v1/trip/destinations/${routeSlug.value}`)
        .then((response: AxiosResponse) => {
            formData.value = response.data.data.destination
        })
        .catch((error: AxiosError) => {
            // @ts-expect-error
            toast.error("Unable to fetch data")
        });
}
const updateDestination = (): void => {
    axios
        .put(`/api/v1/trip/destinations/${routeSlug.value}`, formData.value)
        .then((response: AxiosResponse) => {
            toast.success("Destination updated successfully");
            router.push({name: 'destination'});
        })
        .catch((error: AxiosError) => {
            // @ts-expect-error
            validationErrors.value = error.response.data.errors
        });
}

const fetchPermalink = ():void => {
    axios.get('/api/v1/get-permalinks')
        .then((response) => {
            permalinkData.value = response.data.data;
        })
        .catch((error) => {
            console.log(error.data);
        })
}
</script>

<template>
    <Layout>
        <Header/>
        <main class="flex h-full relative">
            <AsideMenu/>

            <section class="pl-8 flex-1 h-full relative p-8 overflow-hidden">
                <div class="max-w-[1200px] ml-auto mr-auto">
                    <div class="text-left shadow-3 bg-white p-8 rounded-2xl">
                        <form @submit.prevent="updateDestination">
                            <div class="flex flex-col tablet-md:flex-row gap-4 mb-3">
                                <div class="basis-[165px] inline-flex items-center gap-1.5 ">
                                    <label for="email_address" class="text-sm font-semibold text-base-500"> Select Parent </label>
                                    <span class="inline-block text-base-50">
                                        <HelpToolSvg/>
                                    </span>
                                </div>
                                <div class="flex items-center gap-1.5 flex-1">
                                    <v-select class="w-full" v-model="formData.parent_id" :options="parentDestinations" clearable selectOnTab
                                              placeholder="Select Parent Destination">
                                    </v-select>
                                </div>
                            </div>

                            <div class="flex flex-col tablet-md:flex-row gap-4">
                                <div class="basis-[165px] inline-flex items-center gap-1.5 ">
                                    <label for="destination" class="text-sm font-semibold text-base-500"> Destination Name</label>
                                    <span class="inline-block text-base-50">
                                        <HelpToolSvg/>
                                    </span>
                                </div>
                                <div class="flex items-center gap-1.5 flex-1">
                                    <Input type="text" v-model="formData.name" class="w-full"/>
                                </div>
                                <ValidationError :errors="validationErrors.name"/>
                            </div>

                            <div class="flex flex-col tablet-md:flex-row gap-4 mt-4">
                                <div class="basis-[165px] inline-flex items-center gap-1.5 ">
                                    <label for="url" class="text-sm font-semibold text-base-500">URL</label>
                                    <span class="inline-block text-base-50">
                                        <HelpToolSvg/>
                                    </span>
                                </div>
                                <Input type="url" class=" text-base-40 flex-1 rounded-tr-[0] rounded-br-[0]"
                                       :value="`https://travelsaas.com/${permalinkData.destination ?? ''}`" readonly />
                                <Input type="text" class="rounded-tl-[0]  flex-1 rounded-bl-[0]" v-model="formData.slug"/>
                                <ValidationError :errors="validationErrors.slug" />
                            </div>

                            <div class="flex flex-col tablet-md:flex-row gap-4 mt-3">
                                <div class="basis-[165px] inline-flex items-center gap-1.5 ">
                                    <label for="email_address" class="text-sm font-semibold text-base-500">Status</label>
                                    <span class="inline-block text-base-50">
                                        <HelpToolSvg/>
                                    </span>
                                </div>
                                <div class="flex items-center gap-1.5 flex-1">
                                    <Switch v-model="formData.is_active"
                                            :class="[formData.is_active ? 'bg-indigo-600' : 'bg-gray-200', 'relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2']">
                                        <span class="sr-only">Use setting</span>
                                        <span aria-hidden="true"
                                              :class="[formData.is_active ? 'translate-x-5' : 'translate-x-0', 'pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out']"/>
                                    </Switch>
                                </div>
                                <ValidationError :errors="validationErrors.is_active"/>
                            </div>

                            <div class="flex flex-col tablet-md:flex-row gap-4 mt-3">
                                <div class="basis-[165px] inline-flex items-center gap-1.5 ">
                                    <label for="email_address" class="text-sm font-semibold text-base-500">Description</label>
                                    <span class="inline-block text-base-50">
                                        <HelpToolSvg/>
                                    </span>
                                </div>
                                <div class="flex items-center gap-1.5 flex-1">
                                    <Input type="text" class="rounded-tl-[0]  flex-1 rounded-bl-[0]" v-model="formData.description"/>
                                </div>
                                <ValidationError :errors="validationErrors.description"/>
                            </div>

                            <Button type="submit" classes="py-[11px] px-6 mt-8">
                                Update Destination
                            </Button>
                        </form>
                    </div>
                </div>
            </section>

        </main>
    </Layout>
</template>


