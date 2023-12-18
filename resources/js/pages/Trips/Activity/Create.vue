<script setup lang="ts">
import {computed, onMounted, ref} from "vue";
import ValidationError from "@/components/ValidationError.vue";
import axios, {AxiosError, AxiosResponse} from "axios";
import {createToaster} from "@/toast";
import {useRoute, useRouter} from "vue-router";
import HelpToolSvg from "@/svgs/HelpToolSvg.vue";
import AddSvg from "@/svgs/AddSvg.vue";
import Input from '@/components/Input.vue';
import Button from "@/components/Button.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import Layout from "@/layouts/Layout.vue";
import Header from "@/components/Header.vue";
import { Switch } from '@headlessui/vue'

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
            toast.error("Unable to fetch data")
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
    <Layout>
        <Header/>
        <main class="flex h-full relative">
            <AsideMenu/>

            <section class="pl-8 flex-1 h-full relative p-8 overflow-hidden">
                <div class="max-w-[1200px] ml-auto mr-auto">
                    <div class="text-left shadow-3 bg-white p-8 rounded-2xl">
                        <form @submit.prevent="createActivity">
                            <div class="flex flex-col  tablet-md:flex-row gap-4">
                                <div class="basis-[165px] inline-flex items-center gap-1.5 ">
                                    <label for="email_address" class="text-sm font-semibold text-base-500"> Activity Title</label>
                                    <span class="inline-block text-base-50">
                                        <HelpToolSvg/>
                                    </span>
                                </div>
                                <div class="flex items-center gap-1.5 flex-1">
                                    <Input type="text" placeholder="activity name" v-model="formData.name" class="w-full"/>
                                </div>
                                <ValidationError :errors="validationErrors.name"/>
                            </div>
                            <Switch v-model="formData.is_active" :class="[formData.is_active ? 'bg-indigo-600' : 'bg-gray-200', 'relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2']">
                                <span class="sr-only">Use setting</span>
                                <span aria-hidden="true" :class="[formData.is_active ? 'translate-x-5' : 'translate-x-0', 'pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out']" />
                            </Switch>

                            <ValidationError :errors="validationErrors.is_active"/>

                            <Button @click.prevent="clickHandler" classes="py-[11px] px-6 mt-8">
                                {{ btnText }} Activity
                            </Button>
                        </form>
                    </div>
                </div>
            </section>

        </main>
    </Layout>
</template>
