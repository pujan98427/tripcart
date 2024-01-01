<script setup lang="ts">
import Button from '@/components/Button.vue';
import Editor from '@/components/Editor.vue';
import Header from '@/components/Header.vue';
import Input from '@/components/Input.vue';
import SwitchToggle from '@/components/SwitchToggle.vue';
import ValidationError from '@/components/ValidationError.vue';
import Layout from '@/layouts/Layout.vue';
import AsideMenu from '@/layouts/aside/AsideMenu.vue';
import DeleteSvg from '@/svgs/DeleteSvg.vue';
import HelpToolSvg from '@/svgs/HelpToolSvg.vue';
import { createToaster } from '@/toast';
import axios, { AxiosError, AxiosResponse } from 'axios';
import { debounce } from 'lodash';
import { onMounted, ref, watch } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import vSelect from 'vue-select';
import 'vue-select/dist/vue-select.css';

const toast = createToaster();
const route = useRoute();
const router = useRouter();
const routeSlug = ref(null);
const parentDestinations = ref<Array<any>>([]);
const seoData = ref<Array<any>>([]);
const loaded = ref(false);
const isDestinationDraft = ref(false);
interface FormDataInterface {
    name: string;
    slug: string;
    is_active: boolean;
    parent_id?: string | number | null;
    description: object;
    image: string;
}

interface ValidationErrorsInterface {
    name: Array<string>;
    is_active: Array<string>;
    slug: Array<string>;
    description: Array<string>;
    image: Array<string>;
}

const formData = ref<FormDataInterface>({
    name: '',
    slug: '',
    is_active: true,
    parent_id: null,
    description: null,
    image: null,
});

const validationErrors = ref<ValidationErrorsInterface>({
    name: [],
    is_active: [],
    slug: [],
    description: [],
    image: [],
});

onMounted(() => {
    routeSlug.value = route.params.slug;
    fetchParentDestinations();
    fetchSingleDestination();
    fetchSeo();
});

const generateSlug = (name): string => {
    return name
        .trim()
        .toLowerCase()
        .replace(/\s+/g, '-')
        .replace(/[^a-z0-9-]/g, '');
};

watch(
    () => formData.value.name,
    debounce((newName) => {
        formData.value.slug = generateSlug(newName);
    }, 600),
);

const fetchParentDestinations = (): void => {
    axios
        .get('/api/v1/trip/get-parent-destinations')
        .then((response: AxiosResponse) => {
            parentDestinations.value = response.data.data.destinations.map(
                (_destination) => _destination.name,
            );
        })
        .catch((error: AxiosError) => {
            // @ts-expect-error
            toast.error(error.response.data.message);
        });
};

const fetchSingleDestination = (): void => {
    loaded.value = false;
    axios
        .get(`/api/v1/trip/destinations/${routeSlug.value}`)
        .then((response: AxiosResponse) => {
            loaded.value = true;
            formData.value = response.data.data.destination;
            if (formData.value.media && formData.value.media.length > 0) {
                formData.value.image = formData.value.media[0].original_url;
            }
        })
        .catch((error: AxiosError) => {
            // @ts-expect-error
            toast.error('Unable to fetch data');
        });
};
const updateDestination = (): void => {
    const form = new FormData();
    form.append('_method', 'PUT');
    form.append('name', formData.value.name);
    form.append('slug', formData.value.slug);
    form.append('description', JSON.stringify(formData.value.description));
    form.append('is_active', isDestinationDraft.value ? '0' : '1');
    form.append('parent_id', formData.value.parent_id);
    if (formData.value.image) {
        form.append('image', formData.value.image);
    }

    axios({
        method: 'POST',
        url: `/api/v1/trip/destinations/${routeSlug.value}`,
        data: form,
        headers: { 'Content-Type': 'multipart/form-data' },
    })
        .then((response: AxiosResponse) => {
            toast.success('Destination updated successfully');
            // router.push({ name: 'destination' });
        })
        .catch((error: AxiosError) => {
            // @ts-expect-error
            validationErrors.value = error.response.data.errors;
        });
};

const fetchSeo = (): void => {
    axios
        .get('/api/v1/get-seo')
        .then((response) => {
            seoData.value = response.data.data;
        })
        .catch((error) => {
            console.log(error.data);
        });
};

/**
 * Destination image handling
 */
const handleImageUpload = (event: Event) => {
    const input = event.target as HTMLInputElement;
    const file = input.files[0];

    if (file) {
        const reader = new FileReader();
        reader.onloadend = () => {
            formData.value.image = reader.result as string;
        };
        reader.readAsDataURL(file);
    }
};

const removeImage = (): void => {
    if (isBase64(formData.value.image)) {
        formData.value.image = '';
    } else {
        axios
            .delete(`/api/v1/trip/delete-destination-image/${routeSlug.value}`)
            .then((response: AxiosResponse) => {
                formData.value.image = '';
                toast.success('Image deleted successfully');
            })
            .catch((error: AxiosError) => {
                // @ts-expect-error
                toast.error('Unable to delete image');
            });
    }

    validationErrors.value.image = [];
};

const isBase64 = (str): boolean => {
    const dataUriScheme = /^data:\w+\/[\w+\-]+;base64,/;
    const base64Pattern =
        /^(?:[A-Za-z0-9+/]{4})*(?:[A-Za-z0-9+/]{2}==|[A-Za-z0-9+/]{3}=)?$/;
    return dataUriScheme.test(str) && base64Pattern.test(str.split(',')[1]);
};
const saveNote = (note) => {
    formData.value.description = note;
};
</script>

<template>
    <Layout>
        <Header />
        <main class="flex h-full relative">
            <AsideMenu />

            <section class="pl-8 flex-1 h-full relative p-8 overflow-hidden">
                <div class="max-w-[1200px] ml-auto mr-auto">
                    <div class="text-left shadow-3 bg-white p-8 rounded-2xl">
                        <form @submit.prevent="updateDestination" v-if="loaded">
                            <div>
                                <input
                                    type="text"
                                    class="text-4xl text-base-100 font-medium p-1 w-full"
                                    placeholder="Destination Name"
                                    contenteditable=""
                                    v-model="formData.name"
                                />
                                <ValidationError
                                    :errors="validationErrors.name"
                                />
                            </div>
                            <div class="border-b border-base-20 pt-4"></div>

                            <div class="flex gap-8 mt-6">
                                <div class="space-y-6 flex-1">
                                    <div
                                        class="flex flex-col tablet-md:flex-row gap-4 w-full"
                                    >
                                        <div
                                            class="basis-[165px] inline-flex items-center gap-1.5"
                                        >
                                            <label
                                                for="email_address"
                                                class="text-sm font-semibold text-base-500"
                                                >URL</label
                                            >
                                            <span
                                                class="inline-block text-base-50"
                                            >
                                                <HelpToolSvg />
                                            </span>
                                        </div>
                                        <div class="flex-1">
                                            <div class="flex items-center">
                                                <Input
                                                    type="url"
                                                    class="text-base-40 flex-1 rounded-tr-[0] rounded-br-[0]"
                                                    :value="`https://travelsaas.com/${
                                                        seoData.destination ??
                                                        ''
                                                    }`"
                                                    readonly
                                                />

                                                <Input
                                                    type="text"
                                                    class="rounded-tl-[0] flex-1 rounded-bl-[0]"
                                                    v-model="formData.slug"
                                                />
                                            </div>
                                            <div>
                                                <ValidationError
                                                    :errors="
                                                        validationErrors.slug
                                                    "
                                                />
                                            </div>
                                        </div>
                                    </div>
                                    <div
                                        class="flex flex-col tablet-md:flex-row gap-4"
                                        v-if="formData.parent_id"
                                    >
                                        <div
                                            class="basis-[165px] inline-flex items-center gap-1.5"
                                        >
                                            <label
                                                for="email_address"
                                                class="text-sm font-semibold text-base-500"
                                            >
                                                Select Parent
                                            </label>
                                            <span
                                                class="inline-block text-base-50"
                                            >
                                                <HelpToolSvg />
                                            </span>
                                        </div>
                                        <div
                                            class="flex items-center gap-1.5 flex-1"
                                        >
                                            <v-select
                                                class="w-full"
                                                v-model="formData.parent_id"
                                                :options="parentDestinations"
                                                clearable
                                                selectOnTab
                                                placeholder="Select Parent Destination"
                                            >
                                            </v-select>
                                        </div>
                                    </div>

                                    <div
                                        class="flex flex-col tablet-md:flex-row gap-4"
                                    >
                                        <div
                                            class="basis-[165px] inline-flex items-center gap-1.5"
                                        >
                                            <label
                                                for="email_address"
                                                class="text-sm font-semibold text-base-500"
                                            >
                                                Status
                                            </label>
                                            <span
                                                class="inline-block text-base-50"
                                            >
                                                <HelpToolSvg />
                                            </span>
                                        </div>

                                        <SwitchToggle
                                            v-model="formData.is_active"
                                        />

                                        <ValidationError
                                            :errors="validationErrors.is_active"
                                        />
                                    </div>
                                    <div class="">
                                        <div
                                            class="basis-[165px] inline-flex items-center gap-1.5"
                                        >
                                            <label
                                                for="email_address"
                                                class="text-sm font-semibold text-base-500"
                                            >
                                                Description
                                            </label>
                                            <span
                                                class="inline-block text-base-50"
                                            >
                                                <HelpToolSvg />
                                            </span>
                                        </div>
                                        <div
                                            class="border-t border-base-20 mt-4 pt-6"
                                        >
                                            <!--                                            <Editor class="" />-->
                                            <Editor
                                                :note="formData.description"
                                                @save-note="saveNote"
                                            />
                                            <!--                                             // TODO: to be updated-->
                                        </div>
                                    </div>
                                </div>
                                <div class="max-w-[352px]">
                                    <!-- field  -->
                                    <div class="">
                                        <div
                                            class="basis-[165px] inline-flex items-center gap-1.5"
                                        >
                                            <label
                                                for="email_address"
                                                class="text-sm font-semibold text-base-500"
                                            >
                                                Featured Image</label
                                            >
                                            <span
                                                class="inline-block text-base-50"
                                            >
                                                <HelpToolSvg />
                                            </span>
                                        </div>
                                        <div class="mt-4">
                                            <input
                                                class="hidden"
                                                type="file"
                                                name="gallery-upload"
                                                ref="imageElement"
                                                id="gallery-upload"
                                                accept="image/*"
                                                @change="handleImageUpload"
                                            />
                                            <label for="gallery-upload">
                                                <div
                                                    class="rounded-lg p-4 cursor-pointer text-center border border-dark w-full"
                                                >
                                                    <span
                                                        class="inline-block text-center text-primary-100"
                                                    >
                                                        <UploadSvg />
                                                    </span>
                                                    <p class="text-sm mt-3">
                                                        <span
                                                            class="font-semibold text-primary-100"
                                                            >Click to
                                                            upload</span
                                                        >
                                                        or drag and drop
                                                    </p>
                                                    <p class="text-xs mt-1">
                                                        PNG, JPG, Max upload
                                                        size 2MB.
                                                    </p>
                                                </div>
                                            </label>
                                        </div>
                                        <div
                                            class="grid tablet-md:grid-cols-4 mt-4 gap-2"
                                        >
                                            <div
                                                v-if="formData.image"
                                                class="w-[82px] h-[82px] mx-auto relative w-full"
                                            >
                                                <img
                                                    class="rounded-full w-full h-full object-cover"
                                                    :src="formData.image"
                                                />
                                                <button
                                                    type="button"
                                                    @click="removeImage"
                                                    class="bg-white absolute top-2/4 left-2/4 -translate-x-2/4 -translate-y-2/4 w-8 h-8 rounded-full flex items-center justify-center text-base-50 hover:text-alert-red"
                                                >
                                                    <DeleteSvg />
                                                </button>
                                            </div>
                                            <ValidationError
                                                :errors="validationErrors.image"
                                            />
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="border-b border-base-20 my-8"></div>

                            <div class="flex gap-4">
                                <button
                                    type="submit"
                                    @click="isDestinationDraft = true"
                                    class="px-4 py-2 border border-primary-100 rounded-2xl flex items-center justify-center text-primary-100 active:bg-blue-100 active:text-white"
                                >
                                    Draft
                                </button>

                                <button
                                    type="submit"
                                    @click="isDestinationDraft = false"
                                    class="px-4 py-2 bg-primary-100 rounded-2xl flex items-center justify-center text-white"
                                >
                                    Publish
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </section>
        </main>
    </Layout>
</template>
