<script setup lang="ts">
import {onMounted, ref} from "vue";
import ValidationError from "@/components/ValidationError.vue";
import axios, {AxiosError, AxiosResponse} from "axios";
import {createToaster} from "@/toast";
import HelpToolSvg from "@/svgs/HelpToolSvg.vue";
import {useRoute, useRouter} from "vue-router";
import Button from "@/components/Button.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import Layout from "@/layouts/Layout.vue";
import Header from "@/components/Header.vue";
import Input from '@/components/Input.vue';
import {Switch} from "@headlessui/vue";
import "vue-select/dist/vue-select.css";
import vSelect from 'vue-select'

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
    <Layout>
        <Header/>
        <main class="flex h-full relative">
            <AsideMenu/>

            <section class="pl-8 flex-1 h-full relative p-8 overflow-hidden">
                <div class="max-w-[1200px] ml-auto mr-auto">
                    <div class="text-left shadow-3 bg-white p-8 rounded-2xl">
                        <form @submit.prevent="createDestination">
                            <div class="flex flex-col tablet-md:flex-row gap-4 mb-3">
                                <div class="basis-[165px] inline-flex items-center gap-1.5 ">
                                    <label for="email_address" class="text-sm font-semibold text-base-500"> Select Parent </label>
                                    <span class="inline-block text-base-50">
                                        <HelpToolSvg/>
                                    </span>
                                </div>
                                <div class="flex items-center gap-1.5 flex-1">
                                    <select name="name" id="name" v-model="formData.parent_id" class="w-1/2 border border-gray-200 p-3 rounded">
                                        <option disabled>__Select Parent Destination__</option>
                                        <option :value="destination.id" v-for="(destination,index) in parentDestinations" :key="index" class="py-2">{{destination.name}}</option>
                                    </select>
                                </div>
                            </div>

                            <div class="flex flex-col tablet-md:flex-row gap-4">
                                <div class="basis-[165px] inline-flex items-center gap-1.5 ">
                                    <label for="email_address" class="text-sm font-semibold text-base-500"> Destination Name</label>
                                    <span class="inline-block text-base-50">
                                        <HelpToolSvg/>
                                    </span>
                                </div>
                                <div class="flex items-center gap-1.5 flex-1">
                                    <Input type="text" v-model="formData.name" class="w-full"/>
                                </div>
                                <ValidationError :errors="validationErrors.name"/>
                            </div>

                            <Switch v-model="formData.is_active" :class="[formData.is_active ? 'bg-indigo-600' : 'bg-gray-200', 'relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2']">
                                <span class="sr-only">Use setting</span>
                                <span aria-hidden="true" :class="[formData.is_active ? 'translate-x-5' : 'translate-x-0', 'pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out']" />
                            </Switch>

                            <ValidationError :errors="validationErrors.is_active"/>

                            <Button type="submit" classes="py-[11px] px-6 mt-8">
                                Create Destination
                            </Button>
                        </form>
                    </div>
                </div>
            </section>

        </main>
    </Layout>
</template>

