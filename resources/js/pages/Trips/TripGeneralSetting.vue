<script setup lang="ts">
import {onMounted, ref, watch} from "vue";
import Input from '@/components/Input.vue';
import HelpToolSvg from "@/svgs/HelpToolSvg.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import UploadSvg from "@/svgs/UploadSvg.vue";
import EditSvg from "@/svgs/EditSvg.vue";
import SelectField from '@/components/SelectField.vue';
import MultiSelectField from '@/components/MultiSelectField.vue';
import Button from "@/components/Button.vue";
import axios, {AxiosError, AxiosResponse} from "axios";
import {createToaster} from "@/toast";
import ValidationError from "@/components/ValidationError.vue";
import {debounce} from 'lodash';
import "vue-select/dist/vue-select.css";
import vSelect from 'vue-select'

const activitiesData = ref([]);

const toast = createToaster();
const duration = ref([]);

const activities = ref([]);
activities.value = [
    {
        title: 'Days',
        slug: '2 Days',
    },
    {
        title: 'Hours',
        slug: '2 Days',
    },
    {
        title: 'Month',
        slug: '2 Days',
    },
    {
        title: '5 Days',
        slug: '2 Days',
    }
];

onMounted(() => {
    getDurations();
    getActivities()
});

interface activityInterface {
    id: string | number;
    label: string;
}

interface ImageData {
    url: string;
}

interface formDataInterface {
    name: string;
    slug: string;
    duration_type: string;
    duration_value_day: string | number;
    duration_value_night: string | number;
    starting_date_time: string;
    age_range: string;
    has_cut_off: boolean;
    cut_off_date_time: string;
    description: string;
    video_url: string;
    activities: Array<activityInterface>;
    is_active: boolean;
    images: Array<ImageData>;
}

interface validationErrorsInterface {
    name: Array<string>;
    slug: Array<string>;
    duration_type: Array<string>;
    duration_value_day: Array<string>;
    duration_value_night: Array<string>;
    starting_date_time: Array<string>;
    age_range: Array<string>;
    has_cut_off: Array<string>;
    cut_off_date_time: Array<string>;
    description: Array<string>;
    activities: Array<string>;
    video_url: Array<string>;
    images: Array<string>;
}

const formData = ref<formDataInterface>({
    name: '',
    slug: '',
    duration_type: 'Day',
    duration_value_day: null,
    duration_value_night: null,
    starting_date_time: '',
    age_range: '',
    has_cut_off: false,
    cut_off_date_time: '',
    description: '',
    video_url: '',
    activities: [],
    is_active: true,
    images: [],
});

const validationErrors = ref<validationErrorsInterface>({
    name: [],
    slug: [],
    duration_type: [],
    duration_value_day: [],
    duration_value_night: [],
    starting_date_time: [],
    age_range: [],
    has_cut_off: [],
    cut_off_date_time: [],
    description: [],
    activities: [],
    video_url: [],
    images: [],
});

const getDurations = () => {
    axios
        .get('/api/v1/get-durations')
        .then((response: AxiosResponse) => {
            duration.value = response.data.data.durations
            console.log(duration.value)
        })
        .catch((error: AxiosError) => {
            // @ts-expect-error
            console.log(error)
            toast.error("Unable to fetch durations")
        })
}

const getActivities = () => {
    axios
        .get('/api/v1/get-trip-activities')
        .then((response: AxiosResponse) => {
            activitiesData.value = response.data.data.activities
            //console.log(JSON.stringify(activitiesData.value,null,2))
        })
        .catch((error: AxiosError) => {
            // @ts-expect-error
            console.log(error)
            toast.error("Unable to fetch activities")
        })
}

const createTrip = () => {
    const form = new FormData();
    form.append('name', formData.value.name);
    form.append('slug', formData.value.slug);
    form.append('duration_type', formData.value.duration_type);
    form.append('duration_value_day', formData.value.duration_value_day);
    form.append('duration_value_night', formData.value.duration_value_night);
    form.append('starting_date_time', formData.value.starting_date_time);
    form.append('age_range', formData.value.age_range);
    form.append('has_cut_off', formData.value.has_cut_off ? '1' : '0');
    form.append('cut_off_date_time', formData.value.cut_off_date_time);
    form.append('description', formData.value.description);
    form.append('video_url', formData.value.video_url);
    form.append('activities', JSON.stringify(formData.value.activities));
    form.append('is_active', formData.value.is_active ? '1' : '0');
    form.append('images', JSON.stringify(formData.value.images));
    axios
        .post('/api/v1/trips', form)
        .then((response: AxiosResponse) => {
            toast.success("Trip created successfully");
        })
        .catch((error: AxiosError) => {
            // @ts-expect-error
            validationErrors.value = error.response.data.errors;
            toast.error("Unable to create trip");
        });
}

const generateSlug = (name) => {
    return name.trim().toLowerCase().replace(/\s+/g, '-').replace(/[^a-z0-9-]/g, '');
}

const handleImageUpload = (event: Event) => {
    const input = event.target as HTMLInputElement;
    const files = input.files;

    if (files && files.length > 0) {
        Array.from(files).forEach((file) => {
            const reader = new FileReader();
            reader.onloadend = () => {
                formData.value.images.push({ url: reader.result as string });
            };
            reader.readAsDataURL(file);
        });
    }
};


const removeImage = (index) => {
    formData.value.images.splice(index, 1);
};

watch(() => formData.value.name, debounce((newName) => {
    formData.value.slug = generateSlug(newName);
}, 600));

</script>
<template>
    <form @submit.prevent="createTrip" enctype="multipart/form-data">
        <div class="bg-white rounded-tl-2xl  rounded-bl-2xl border-b border-base-20 p-8">
            <input type="text" class="text-4xl text-base-40 font-medium pb-4 border-b border-base-20" contenteditable="" v-model="formData.name">
            <ValidationError :errors="validationErrors.name"/>

            <div class="flex gap-8  mt-6">
                <div class="space-y-6 flex-1">
                    <!-- field  -->
                    <div class="flex flex-col  tablet-md:flex-row gap-4 w-full">
                        <div class="basis-[165px] inline-flex items-center gap-1.5 ">
                            <label for="email_address" class="text-sm font-semibold text-base-500">URL</label>
                            <span class="inline-block text-base-50">
                            <HelpToolSvg/>
                        </span>
                        </div>
                        <div class="flex items-center flex-1">
                            <Input type="url" class=" text-base-40 flex-1 rounded-tr-[0] rounded-br-[0]"
                                   value="https://travelsaas.com" readonly/>
                            <Input type="text" class="rounded-tl-[0]  flex-1 rounded-bl-[0]" :value="formData.slug"/>
                            <span class="inline-block text-base-50 ml-1.5">
                            <EditSvg/>
                        </span>
                            <ValidationError :errors="validationErrors.slug"/>
                        </div>
                    </div>
                    <!-- field  -->
                    <div class="flex flex-col  tablet-md:flex-row gap-4">
                        <div class="basis-[165px] inline-flex items-center gap-1.5 ">
                            <label for="email_address" class="text-sm font-semibold text-base-500">Duration</label>
                            <span class="inline-block text-base-50">
                            <HelpToolSvg/>
                        </span>
                        </div>
                        <div class="flex items-center gap-1.5">

                            <Input type="text" class="max-w-[100px] " v-model="formData.duration_value_day"/>
                            <ValidationError :errors="validationErrors.duration_value_day"/>

                            <SelectField :lists="duration" valueKey="slug" nameKey="title" v-model="formData.duration_type" class="min-w-[100px] w-full"/>
                        </div>
                        <ValidationError :errors="validationErrors.duration_type"/>

                    </div>
                    <!-- field  -->
                    <div class="flex flex-col  tablet-md:flex-row gap-4">
                        <div class="basis-[165px] inline-flex items-center gap-1.5 ">
                            <label for="email_address" class="text-sm font-semibold text-base-500">Destination</label>
                            <span class="inline-block text-base-50">
                            <HelpToolSvg/>
                        </span>
                        </div>
                        <div class="flex-1">
                            <MultiSelectField :lists="activities" valueKey="slug" nameKey="title" class=" w-full"/>
                        </div>
                        <!--                        <ValidationError :errors="validationErrors.destination"/>-->

                    </div>
                    <!-- field  -->
                    <div class="flex flex-col  tablet-md:flex-row gap-4">
                        <div class="basis-[165px] inline-flex items-center gap-1.5 ">
                            <label for="email_address" class="text-sm font-semibold text-base-500">Activities</label>
                            <span class="inline-block text-base-50">
                            <HelpToolSvg/>
                        </span>
                        </div>
                        <div class="flex items-center flex-1 gap-1.5">
                            <v-select class="w-full" v-model="formData.activities" :options="activitiesData" clearable selectOnTab multiple
                                      placeholder="select trip activities"></v-select>
                            <ValidationError :errors="validationErrors.activities"/>
                        </div>
                    </div>
                    <!-- field  -->
                    <div class="flex flex-col  tablet-md:flex-row gap-4">
                        <div class="basis-[165px] inline-flex items-center gap-1.5 ">
                            <label for="email_address" class="text-sm font-semibold text-base-500"> Video
                                URL</label>
                            <span class="inline-block text-base-50">
                            <HelpToolSvg/>
                        </span>
                        </div>
                        <div class="flex items-center gap-1.5 flex-1">
                            <Input type="url" placeholder="Paste your link here..." v-model="formData.video_url" class="w-full"/>
                        </div>
                        <ValidationError :errors="validationErrors.video_url"/>
                    </div>
                </div>

                <div class="max-w-[352px]">
                    <!-- field  -->
                    <div class="">
                        <div class="basis-[165px] inline-flex items-center gap-1.5 ">
                            <label for="email_address" class="text-sm font-semibold text-base-500"> Add
                                Gallery</label>
                            <span class="inline-block text-base-50">
                            <HelpToolSvg/>
                        </span>
                        </div>
                        <div class="mt-4">
                            <input class="hidden" type="file" name="gallery-upload" ref="imageElement" id="gallery-upload" multiple accept="image/*" @change="handleImageUpload"/>
                            <label for="gallery-upload">
                                <div class="rounded-lg p-4 cursor-pointer text-center border border-dark w-full">
                                <span class="inline-block text-center text-primary-100">
                                    <UploadSvg/>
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
                            <div v-for="(image, index) in formData.images" :key="index" class="w-[82px] h-[82px]  mx-auto relative w-full">
                                <img
                                    class="rounded-full w-full h-full object-cover"
                                    :src="image.url"
                                    :alt="index"
                                />
                                <button
                                    @click="removeImage(index)"
                                    type="button"
                                    class="bg-white absolute top-2/4 left-2/4 -translate-x-2/4 -translate-y-2/4 w-8 h-8 rounded-full flex items-center justify-center text-base-50 hover:text-alert-red">
                                    <DeleteSvg/>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-tl-2xl mt-2 rounded-bl-2xl border-b border-base-20 p-8">
            <div class="basis-[165px] inline-flex items-center gap-1.5 ">
                <label for="email_address" class="text-sm font-semibold text-base-500"> Description</label>
                <span class="inline-block text-base-50">
                <HelpToolSvg/>
            </span>
            </div>

            <div class=" mt-4 mb-6 border-t border-base-20 "></div>
            <Input type="text" class="w-full min-h-[253px]" v-model="formData.description"/>
            <ValidationError :errors="validationErrors.description"/>

            <Button classes="py-[11px] px-6 mt-8" type="submit">
                Save & Continue
            </Button>
        </div>
    </form>

</template>
