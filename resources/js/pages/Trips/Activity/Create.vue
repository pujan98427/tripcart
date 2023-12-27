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
import { computed, onMounted, ref, watch } from 'vue';
import { useRoute, useRouter } from 'vue-router';

const toast = createToaster();
const route = useRoute();
const router = useRouter();
const slug = ref(null);
const btnText = ref('Create');
const permalinkData = ref<Array<any>>([]);
const loaded = ref(false);

interface FormDataInterface {
    name: string;
    slug: string;
    is_active: boolean;
    description: object;
}

interface ValidationErrorsInterface {
    name: Array<string>;
    slug: Array<string>;
    is_active: Array<string>;
    description: Array<string>;
}

const formData = ref<FormDataInterface>({
    name: '',
    slug: '',
    is_active: true,
    description: '',
});

const validationErrors = ref<ValidationErrorsInterface>({
    name: [],
    slug: [],
    is_active: [],
    description: [],
});

onMounted(() => {
    slug.value = route.params.slug;
    fetchPermalink();
    if (typeof slug.value != 'undefined') {
        btnText.value = 'Update';
        fetchActivity(slug.value);
    }
});

const generateSlug = (name) => {
    return name
        .trim()
        .toLowerCase()
        .replace(/\s+/g, '-')
        .replace(/[^a-z0-9-]/g, '');
};

if (loaded.value == true) {
    watch(
        () => formData.value.name,
        debounce((newName) => {
            formData.value.slug = generateSlug(newName);
        }, 600),
    );
}

const clickHandler = computed(() => {
    return btnText.value == 'Update' ? updateActivity : createActivity;
});

const fetchActivity = (slug: string): void => {
    loaded.value = false;
    axios
        .get(`/api/v1/trip/activities/${slug}`)
        .then((response: AxiosResponse) => {
            console.log(response.data);
            formData.value = response.data.data.activity;
            loaded.value = true;
        })
        .catch((error: AxiosError) => {
            // @ts-expect-error
            toast.error('Unable to fetch data');
            console.log(error);
        });
};

const createActivity = (): void => {
    axios
        .post('/api/v1/trip/activities', formData.value)
        .then((response: AxiosResponse) => {
            toast.success('Activity created successfully');
            router.push({ name: 'activity' });
        })
        .catch((error: AxiosError) => {
            if (error.response?.status === 422) {
                // @ts-expect-error
                validationErrors.value = error.response.data.errors;
            }
        });
};

const updateActivity = (): void => {
    axios
        .put(`/api/v1/trip/activities/${slug.value}`, formData.value)
        .then((response: AxiosResponse) => {
            toast.success('Activity updated successfully');
            router.push({ name: 'activity' });
        })
        .catch((error: AxiosError) => {
            // @ts-expect-error
            validationErrors.value = error.response.data.errors;
        });
};

const fetchPermalink = (): void => {
    axios
        .get('/api/v1/get-permalinks')
        .then((response) => {
            permalinkData.value = response.data.data;
        })
        .catch((error) => {
            console.log(error.data);
        });
};
const saveNote = (note) => {
    formData.value.description = note;
};
</script>

<template>
    <Layout>
        <main class="flex h-full relative">
            <AsideMenu />
            <div class="flex-1 h-full">
                <Header class="border-l border-[#f4f4f4] justify-end" />
                <section class="pl-8 relative p-8 overflow-hidden">
                    <div class="max-w-[1200px] ml-auto mr-auto">
                        <div
                            class="text-left shadow-3 bg-white p-8 rounded-2xl"
                        >
                            <form
                                @submit.prevent="createActivity"
                                v-if="loaded"
                            >
                                <div>
                                    <input
                                        type="text"
                                        class="text-4xl text-base-100 font-medium p-1 w-full"
                                        placeholder="Activity Name"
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
                                                            permalinkData.activity ??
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
                                                <ValidationError
                                                    :errors="
                                                        validationErrors.slug
                                                    "
                                                />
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
                                                <!--                                            <Editor class=""/>-->

                                                <Editor
                                                    :note="formData.description"
                                                    class=""
                                                    @save-note="saveNote"
                                                />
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
                                                    multiple
                                                    accept="image/*"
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
                                                    class="w-[82px] h-[82px] mx-auto relative w-full"
                                                >
                                                    <img
                                                        class="rounded-full w-full h-full object-cover"
                                                        src="https://placehold.co/400"
                                                    />
                                                    <button
                                                        type="button"
                                                        class="bg-white absolute top-2/4 left-2/4 -translate-x-2/4 -translate-y-2/4 w-8 h-8 rounded-full flex items-center justify-center text-base-50 hover:text-alert-red"
                                                    >
                                                        <DeleteSvg />
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="border-b border-base-20 my-8"></div>

                                <Button
                                    @click.prevent="clickHandler"
                                    classes="py-[11px] px-6 mt-8"
                                >
                                    {{ btnText }} Activity
                                </Button>
                            </form>
                        </div>
                    </div>
                </section>
            </div>
        </main>
    </Layout>
</template>
