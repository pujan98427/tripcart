<script setup lang="ts">
import HelpToolSvg from "@/svgs/HelpToolSvg.vue";
import UploadSvg from "@/svgs/UploadSvg.vue";
import Input from '@/components/Input.vue';
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import Button from "@/components/Button.vue";
import {storeToRefs} from 'pinia';
import {useTripStore} from '@/store/useTripStore';
import ValidationError from "@/components/ValidationError.vue";
import {createToaster} from "@/toast";
import axios, {AxiosError, AxiosResponse} from "axios";
import {onMounted, ref} from "vue";

const toast = createToaster();

const tripStore = useTripStore();
const {map} = storeToRefs(tripStore);
const tripSlug = tripStore.getGeneralTripSlug;

interface validationErrorInterface {
    title: Array<string>;
    iframe: Array<string>;
    image: Array<string>;
}

const validationError = ref<validationErrorInterface>({
    title: [],
    iframe: [],
    image: [],
});

const emits = defineEmits<{
    (event: 'saved', menu: string);
}>();

onMounted(() => {
    fetchTripMap();
});

const createMapSetting = (): void => {
    if (["", null, undefined].includes(tripSlug)) return toast.error("Please save trip first before saving map");

    const form = new FormData();
    form.append('_method', 'PUT');
    form.append('title', map.value.title);
    form.append('iframe', map.value.iframe);
    form.append('is_image', map.value.is_image);
    form.append('image', map.value.image);

    axios({
        method: 'POST',
        url: `/api/v1/trip/${tripSlug}/update-trip-map`,
        data: form,
        headers: {'Content-Type': 'multipart/form-data'},
    })
        .then((response: AxiosResponse) => {
            toast.success("Map saved successfully");
            emits('saved', 'TripFaqSetting');
        })
        .catch((error: AxiosError) => {
            // @ts-expect-error
            validationError.value = error.response.data.errors;
        });
}

const fetchTripMap = (): void => {
    axios
        .get(`/api/v1/trip/${tripSlug}/get-trip-map`)
        .then((response: AxiosResponse) => {
            const res = response.data.data.map;
            if (res !== null) {
                map.value = response.data.data.map
            }
        })
        .catch((error: AxiosError) => {
            // @ts-expect-error
            console.log(error)
        });
}

const toggleCheckbox = (): void => {
    map.value.is_image = !map.value.is_image
}

const handleImageUpload = (event: Event) => {
    const input = event.target as HTMLInputElement;
    const file = input.files[0];

    if (file) {
        const reader = new FileReader();
        reader.onloadend = () => {
            map.value.image = reader.result as string;
        };
        reader.readAsDataURL(file);
    }
};

const removeImage = () => {
    map.value.image = '';
    validationError.value.image = [];
};

</script>
<template>
    <div class="">
        <form @submit.prevent="createMapSetting">
            <div class="bg-white rounded-tl-2xl rounded-bl-2xl mt-2  p-8">

                <div class=" ">
                    <h2 class="text-xl text-base-90   mb-4">Map</h2>
                    <div class="border-b border-base-20 mb-4"></div>
                </div>
                <div class="space-y-6">
                    <div class="flex flex-col  tablet-md:flex-row gap-4">
                        <div class="basis-[165px] inline-flex items-center gap-1.5 ">
                            <label for="email_address" class="text-sm font-semibold text-base-500"> Section Title</label>
                            <span class="inline-block text-base-50">
                            <HelpToolSvg/>
                        </span>
                        </div>
                        <div class=" flex-1">
                            <Input type="text" class="w-full" v-model="map.title"/>
                            <p class="text-base-50 text-xs mt-1">Enter the section title for the the Map section. The section title will be displayed in the Map Tab.</p>
                            <ValidationError :errors="validationError.title"/>
                        </div>
                    </div>

                    <div class="flex items-center my-4">
							<span class="inline-flex">
								<span class="inline-flex items-center">
									<input
                                        class="hidden simple-checkbox1"
                                        id="is_image_id"
                                        type="checkbox"
                                        label="Is Image?"
                                        :checked="map.is_image"
                                        @click="toggleCheckbox"
                                    />
									<label
                                        for="is_image_id"
                                        class="rounded-[3px] border border-dark w-4 h-4 cursor-pointer"
                                    ></label>
								</span>
								<label
                                    for="is_image_id"
                                    class="text-base-600 ml-2 text-sm cursor-pointer"
                                >Is Image?
								</label></span
                            >
                    </div>

                    <!--                    <div class="flex flex-col items-start tablet-md:flex-row gap-4" v-if="map.is_image">
                                            <div class="basis-[165px] inline-flex items-center gap-1.5 ">
                                                <label for="email_address" class="text-sm font-semibold text-base-500"> Map Image</label>
                                                <span class="inline-block text-base-50">
                                                <HelpToolSvg/>
                                            </span>
                                            </div>
                                            <div class="flex-1">
                                                <input class="hidden" type="file" name="gallery-upload" ref="imageElement" id="gallery-upload" accept="image/*" @change="handleImageUpload"/>
                                                <label for="gallery-upload " class="w-full">
                                                    <div class="rounded-lg p-7 cursor-pointer text-center border border-dark w-full">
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
                                                <div v-if="map.image"
                                                     class="w-[82px] h-[82px]  mx-auto relative w-full">
                                                    <img class="rounded-full w-full h-full object-cover" :src="map.image"/>
                                                    <button type="button"
                                                            @click="removeImage"
                                                            class="bg-white absolute top-2/4 left-2/4 -translate-x-2/4 -translate-y-2/4 w-8 h-8 rounded-full flex items-center justify-center text-base-50 hover:text-alert-red">
                                                        <DeleteSvg/>
                                                    </button>
                                                </div>
                                                <ValidationError :errors="validationError.image"/>

                                            </div>
                                        </div>-->

                    <div class="flex flex-col items-start tablet-md:flex-row gap-4" v-if="map.is_image">
                        <div class="basis-[165px] inline-flex items-center gap-1.5 ">
                            <label for="email_address" class="text-sm font-semibold text-base-500"> Map Image</label>
                            <span class="inline-block text-base-50">
                            <HelpToolSvg/>
                        </span>
                        </div>

                        <div class="flex-1">
                            <input class="hidden" type="file" name="gallery-upload" ref="imageElement"
                                   id="gallery-upload" accept="image/*" @change="handleImageUpload"/>
                            <label for="gallery-upload">
                                <div
                                    class="rounded-lg p-4 cursor-pointer text-center border border-dark w-full">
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
                        <div class="">
                            <div v-if="map.image"
                                 class="w-[82px] h-[82px]  mx-auto relative w-full">
                                <img class="rounded-full w-full h-full object-cover" :src="map.image"/>
                                <button type="button"
                                        @click="removeImage"
                                        class="bg-white absolute top-2/4 left-2/4 -translate-x-2/4 -translate-y-2/4 w-8 h-8 rounded-full flex items-center justify-center text-base-50 hover:text-alert-red">
                                    <DeleteSvg/>
                                </button>
                            </div>
                            <ValidationError :errors="validationError.image"/>
                        </div>
                    </div>

                    <!-- field -->
                    <div class="flex flex-col items-start tablet-md:flex-row gap-4" v-else>
                        <div class="basis-[165px] inline-flex items-center gap-1.5 ">
                            <label for="email_address" class="text-sm font-semibold text-base-500"> Map Iframe</label>
                            <span class="inline-block text-base-50">
                            <HelpToolSvg/>
                        </span>
                        </div>
                        <div class="flex-1">
                        <textarea
                            class="min-h-[100px]  small-scroll text-sm rounded-lg py-3 border text-base-100 border-dark w-full px-3.5 inline-block"
                            v-model="map.iframe"
                        />
                        </div>
                    </div>
                    <ValidationError :errors="validationError.iframe"/>
                </div>
                <div class="border-b border-base-20 mt-6"></div>
                <Button classes="py-[7px] px-6 px-6 mt-8" type="submit">
                    Save & Continue
                </Button>
            </div>
        </form>
    </div>
</template>
