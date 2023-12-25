<script setup lang="ts">
import { onMounted, ref } from "vue";
import ValidationError from "@/components/ValidationError.vue";
import axios, { AxiosError, AxiosResponse } from "axios";
import { createToaster } from "@/toast";
import HelpToolSvg from "@/svgs/HelpToolSvg.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import { useRoute, useRouter } from "vue-router";
import Button from "@/components/Button.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import Layout from "@/layouts/Layout.vue";
import Header from "@/components/Header.vue";
import Input from '@/components/Input.vue';
import { Switch } from "@headlessui/vue";
import "vue-select/dist/vue-select.css";
import EditSvg from "@/svgs/EditSvg.vue";
import vSelect from 'vue-select'
import SelectField from "@/components/SelectField.vue";
import Editor from "@/components/Editor.vue";

const toast = createToaster();
const route = useRoute();
const router = useRouter();
const parentDestinations = ref<Array<any>>([]);
const parentDestinationsList = ref<Array<any>>([]);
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
            router.push({ name: 'destination' });
        })
        .catch((error: AxiosError) => {
            // @ts-expect-error
            validationErrors.value = error.response.data.errors
        });
}
</script>

<template>
    <Layout>
        <Header />
        <main class="flex h-full relative">
            <AsideMenu />

            <section class="pl-8 flex-1 h-full relative p-8 overflow-hidden">
                <div class="max-w-[1200px] ml-auto mr-auto">
                    <div class="text-left shadow-3 bg-white p-8 rounded-2xl">
                        <form @submit.prevent="createDestination">
                            <div>
                                <input type="text" class="text-4xl text-base-100 font-medium p-1  w-full"
                                    placeholder="Trip Name" contenteditable="" v-model="formData.name">
                                <ValidationError :errors="validationErrors.name" />
                            </div>
                            <div class="border-b border-base-20 pt-4"></div>

                            <div class="flex gap-8  mt-6">
                                <div class="space-y-6 flex-1">
                                    <div class="flex flex-col  tablet-md:flex-row gap-4 w-full">
                                        <div class="basis-[165px] inline-flex items-center gap-1.5 ">
                                            <label for="email_address"
                                                class="text-sm font-semibold text-base-500">URL</label>
                                            <span class="inline-block text-base-50">
                                                <HelpToolSvg />
                                            </span>
                                        </div>
                                        <div class="flex items-center flex-1">
                                            <Input type="url" class=" text-base-40 flex-1 rounded-tr-[0] rounded-br-[0]"
                                                value="https://travelsaas.com" readonly />
                                            <Input type="text" class="rounded-tl-[0]  flex-1 rounded-bl-[0]" />
                                            <span class="inline-block text-base-50 ml-1.5">
                                                <EditSvg />
                                            </span>
                                        </div>
                                    </div>
                                    <div class="flex flex-col tablet-md:flex-row gap-4 ">
                                        <div class="basis-[165px] inline-flex items-center gap-1.5 ">
                                            <label for="email_address" class="text-sm font-semibold text-base-500"> Select
                                                Parent
                                            </label>
                                            <span class="inline-block text-base-50">
                                                <HelpToolSvg />
                                            </span>
                                        </div>
                                        <div class="flex items-center gap-1.5 flex-1">
                                            <select name="name" id="name" v-model="formData.parent_id"
                                                class="w-1/2 border border-gray-200 p-3 rounded">
                                                <option disabled>__Select Parent Destination__</option>
                                                <option :value="destination.id"
                                                    v-for="(destination, index) in parentDestinations" :key="index"
                                                    class="py-2">{{ destination.name }}</option>
                                            </select>
                                            <SelectField :lists="parentDestinationsList" valueKey="slug" nameKey="title"
                                                class="w-full max-w-[290px] " />
                                        </div>
                                    </div>
                                    <div class="">
                                        <div class="basis-[165px] inline-flex items-center gap-1.5 ">
                                            <label for="email_address" class="text-sm font-semibold text-base-500"> Description
                                            </label>
                                            <span class="inline-block text-base-50">
                                                <HelpToolSvg />
                                            </span>
                                        </div>
                                        <div class="border-t border-base-20 mt-4 pt-6">
                                            <Editor class=""/>
                                        </div>
                                    </div>

                                    <div class="">
                                        <Switch v-model="formData.is_active"
                                            :class="[formData.is_active ? 'bg-indigo-600' : 'bg-gray-200', 'relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2']">
                                            <span class="sr-only">Use setting</span>
                                            <span aria-hidden="true"
                                                :class="[formData.is_active ? 'translate-x-5' : 'translate-x-0', 'pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out']" />
                                        </Switch>

                                        <ValidationError :errors="validationErrors.is_active" />
                                    </div>

                                </div>
                                <div class="max-w-[352px]">
                                    <!-- field  -->
                                    <div class="">
                                        <div class="basis-[165px] inline-flex items-center gap-1.5 ">
                                            <label for="email_address" class="text-sm font-semibold text-base-500"> Featured Image</label>
                                            <span class="inline-block text-base-50">
                                                <HelpToolSvg />
                                            </span>
                                        </div>
                                        <div class="mt-4">
                                            <input class="hidden" type="file" name="gallery-upload" ref="imageElement"
                                                id="gallery-upload" multiple accept="image/*"  />
                                            <label for="gallery-upload">
                                                <div
                                                    class="rounded-lg p-4 cursor-pointer text-center border border-dark w-full">
                                                    <span class="inline-block text-center text-primary-100">
                                                        <UploadSvg />
                                                    </span>
                                                    <p class="text-sm mt-3">
                                                        <span class="font-semibold text-primary-100">Click to upload</span>
                                                        or drag and drop
                                                    </p>
                                                    <p class="text-xs mt-1">PNG, JPG, Max upload size 2MB.</p>
                                                </div>
                                            </label>
                                        </div>
                                        <div class="grid tablet-md:grid-cols-4 mt-4 gap-2">
                                            <div 
                                                class="w-[82px] h-[82px]  mx-auto relative w-full">
                                                <img class="rounded-full w-full h-full object-cover" src="https://placehold.co/400"
                                                     />
                                                <button type="button"
                                                    class="bg-white absolute top-2/4 left-2/4 -translate-x-2/4 -translate-y-2/4 w-8 h-8 rounded-full flex items-center justify-center text-base-50 hover:text-alert-red">
                                                    <DeleteSvg />
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="border-b border-base-20 my-8"></div>

                            <Button type="submit" classes="py-[7px] px-6 ">
                                Save
                            </Button>
                        </form>
                    </div>
                </div>
            </section>

        </main>
    </Layout>
</template>

